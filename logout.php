<?php

session_start();
	session_destroy();
	unset($_COOKIE['backurl']);
    setcookie('backurl', '', time() - 3600, '/'); 
	unset($_COOKIE['logback']);
    setcookie('logback', '', time() - 3600, '/'); 
	unset($_COOKIE['backurl_sub']);
    setcookie('backurl_sub', '', time() - 3600, '/');
	header("location:index.php");
?>