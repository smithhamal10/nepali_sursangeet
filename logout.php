<?php
require_once __DIR__.'/includes/bootstrap.php';
if (!empty($_SESSION['user']['id']) && !empty($_SESSION['login_token'])) {
 db()->prepare('UPDATE users SET session_token=NULL WHERE id=? AND session_token=?')->execute([$_SESSION['user']['id'],$_SESSION['login_token']]);
}
$_SESSION=[];session_destroy();header('Location: '.BASE_URL.'/index.php');exit;
