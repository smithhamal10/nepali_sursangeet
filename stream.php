<?php
require_once __DIR__.'/includes/bootstrap.php';
require_login();refresh_user();$u=user();if(!can_listen($u)){http_response_code(403);exit('Your trial has ended. Upgrade to Premium to listen.');}
$id=(int)($_GET['id']??0);$q=db()->prepare('SELECT audio_path FROM songs WHERE id=? AND is_published=1');$q->execute([$id]);$s=$q->fetch();if(!$s){http_response_code(404);exit('Song not found');}
$file=UPLOAD_DIR.basename($s['audio_path']);if(!is_file($file)){http_response_code(404);exit('Audio unavailable');}
$mime=(new finfo(FILEINFO_MIME_TYPE))->file($file)?:'application/octet-stream';header('Content-Type: '.$mime);header('Content-Length: '.filesize($file));header('Accept-Ranges: bytes');readfile($file);
