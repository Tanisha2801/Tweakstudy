<?php
/*
 * Shared upload checks. Include with:  require_once __DIR__ . '/upload_check.php';
 * Files are judged by their real content, never by the name or the type the browser sends.
 */

if (!defined('TS_MAX_IMAGE_BYTES')) { define('TS_MAX_IMAGE_BYTES', 2 * 1024 * 1024); }   // 2 MB
if (!defined('TS_MAX_PDF_BYTES'))   { define('TS_MAX_PDF_BYTES',   10 * 1024 * 1024); }  // 10 MB

/**
 * Checks an uploaded image. Returns 'jpg', 'png', 'gif' or 'webp' when the file is a
 * real image of an allowed size, otherwise false.
 */
function ts_upload_image($tmpPath, $maxBytes = TS_MAX_IMAGE_BYTES)
{
    if (!is_string($tmpPath) || $tmpPath === '' || !is_file($tmpPath)) {
        return false;
    }
    $size = filesize($tmpPath);
    if ($size === false || $size < 12 || $size > $maxBytes) {
        return false;
    }
    $info = @getimagesize($tmpPath);
    if ($info === false) {
        return false;
    }
    $map = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ];
    return isset($map[$info[2]]) ? $map[$info[2]] : false;
}

/** Checks an uploaded PDF (starts with %PDF-, allowed size). Returns true or false. */
function ts_upload_is_pdf($tmpPath, $maxBytes = TS_MAX_PDF_BYTES)
{
    if (!is_string($tmpPath) || $tmpPath === '' || !is_file($tmpPath)) {
        return false;
    }
    $size = filesize($tmpPath);
    if ($size === false || $size < 8 || $size > $maxBytes) {
        return false;
    }
    $fh = fopen($tmpPath, 'rb');
    if (!$fh) {
        return false;
    }
    $head = fread($fh, 5);
    fclose($fh);
    return $head === '%PDF-';
}

/** Keeps only letters, digits, dot-free safe characters so a name can never climb out of a folder. */
function ts_safe_name($name, $fallback = 'file')
{
    $name = preg_replace('/[^A-Za-z0-9_-]/', '', (string)$name);
    return $name === '' ? $fallback : substr($name, 0, 100);
}
