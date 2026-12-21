# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

TweakStudy: a legacy, plain-PHP (no framework, no Composer) exam-paper / Q&A website for university students, plus an admin panel and a JSON webservice used by a mobile app. Runs on WAMP (Apache + MySQL). Not a git repo. There is no build, lint or test setup.

## Running it

- Serve from WAMP at `C:\wamp64\www\tweakstudy.com` (e.g. `http://localhost/tweakstudy.com/`). Start Apache + MySQL from WAMP.
- Database: MySQL `pragmanx_tweakstudy`. All connections read `DB_HOST/DB_NAME/DB_USER/DB_PASS` from [config.php](config.php) (local values: root, empty password). On the live server, edit `config.php` (copy `config.sample.php`, set `APP_ENV` to `live`). `config.php` is blocked from the web by `.htaccess` and must not be committed. Import a DB dump locally (none is in the repo).
- Manual testing only: open the page in a browser. PHP errors go to the `error_log` files (the root one is ~190 MB; don't read it whole, use tail/grep).

## Architecture

Three separate entry layers share one MySQL DB. Each has its own connection code.

1. **Public site (repo root).** Page-per-file PHP. Every page starts with `include("header.php")` (which includes `db_connect.php`, creates `$db = new DB_Connect()`, calls `session_start()`, sets timezone Asia/Kolkata) and normally ends with `footer.php`. Login state is `$_SESSION["userid"]`.
   - Browse flow: `index.php` (filters) > `subjectpaper.php` / `yearpaper.php` / `topicquestions.php` / `questions.php` > `answer.php`. Other pages: `register.php`, `login.php`, `forgot_pass.php`, `feedback.php`, `contactus.php`.
   - `left-sidebar.php` is a very large (140 KB) shared include.
   - `ajaxdata.php` / `ajaxdata1.php` return HTML fragments for the jQuery filters, switched on `$_GET['action']` (e.g. `get_filtered_data`). Pages call these via inline JS.
2. **`DB_Connect` class** ([db_connect.php](db_connect.php)). Thin wrapper over `mysqli` (`select`, `insert`, `update`, `delete`, connection in `$db->con1`). Queries are mostly built by string concatenation, and stored text uses `*` in place of `'` (pages do `str_replace('*',"'",...)` on output).
3. **Mobile-app API.** [webservice.php](webservice.php) at the root and `admin/webservice.php` dispatch on `$_REQUEST['action']` (`Login`, `signup`, ...) through `admin/webservice_connect.php` and return JSON. `admin/webservice/` holds another copy. All mail goes through PHPMailer 7 in `PHPMailer/`, loaded by `mail_lib.php` (use `new \PHPMailer\PHPMailer\PHPMailer()`). `notification_android.php` sends push notifications.
4. **Admin panel (`admin/`).** Separate pages (login via `process_login.php`, CRUD for university, college, branch, semester, subject, topic, type, ExamPaper, questions/answers). Uses `admin/conn.php` (mysqli, `$cn`) and `../db_connect.php` (`$db`), plus CKEditor in `admin/ckeditor`. `function.php` expects `xcrud/xcrud_config.php`, which is not in the repo.

## Gotchas

- `request_escape.php` escapes `$_GET/$_POST/$_REQUEST` once per request (replacing old PHP "magic quotes"), because most queries are built by string concatenation. Do not escape again, and use prepared statements for new code. `DB_Connect::select()` returns an empty result and logs the SQL error when a query fails (PHP 8 throws on `false`).
- Admin pages call `include "../db_connect.php"` via `admin/header.php`, which also sets `$cn` (mysqli link) and blocks logged-out visitors; admin AJAX endpoints (`load.php`, `action1.php`, `imgupload.php`) include `admin/auth_check.php`. The rich-text editor starts from `admin/ckeditor/init-editor.js`.
- Facebook login (the old PHP-SDK flow was removed): the button in `login.php` (JS SDK) posts only the access token to `ajaxdata1.php?action=login_with_facebook`, which verifies it with Facebook through `fb_verify.php` (needs `FB_APP_ID`, `FB_APP_SECRET`, `FB_GRAPH_VERSION` in `config.php`; reCAPTCHA keys are `RECAPTCHA_SITE_KEY` / `RECAPTCHA_SECRET_KEY` there too; the button is hidden when they are empty). Facebook user ids are per app, and the `reg.userid` of Facebook users holds that id. `CA_BUNDLE` in `config.php` points HTTPS calls to a certificate file on local WAMP.
- `notification_android.php` sends FCM v1 pushes and needs `PUSH_SECRET`, `FCM_PROJECT_ID` and `FCM_SERVICE_ACCOUNT_FILE` in `config.php`.

- The same code is duplicated in many places (`*_old.php`, `*_mobile.php`, `admin/*_old.php`, `admin/webservice/`, `admin/lib`, root `lib`). Check which copy is actually included before editing, and edit only the one the user means.
- Credentials live only in `config.php` (DB, mail, Facebook, push). Never copy them into chat, docs or commits.
- Code is vulnerable by default (unescaped `$_REQUEST` in SQL, MD5-style legacy patterns). Use `mysqli_real_escape_string($db->con1, ...)` or prepared statements for any new or touched query.
- All DB code now uses mysqli (the old `mysql_*` calls were converted). Target PHP is 8.4; local WAMP has up to 8.2.
- Uploaded files live in `uploads/` and `admin/upload/`; `images.zip` and `error_log` files are large and not source.
