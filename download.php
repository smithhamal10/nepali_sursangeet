<?php
require_once __DIR__.'/includes/bootstrap.php';require_login();refresh_user();$u=user();if(!premium_active($u)){http_response_code(403);exit('Offline downloads are available to Premium members only.');}
$id=(int)($_GET['id']??0);$q=db()->prepare('SELECT title,audio_path FROM songs WHERE id=? AND is_published=1');$q->execute([$id]);$s=$q->fetch();if(!$s){http_response_code(404);exit('Song not found');}$file=UPLOAD_DIR.basename($s['audio_path']);if(!is_file($file)){http_response_code(404);exit('Audio unavailable');}
header('Content-Type: application/octet-stream');header('Content-Length: '.filesize($file));header('Content-Disposition: attachment; filename="'.preg_replace('/[^a-zA-Z0-9._-]/','_', $s['title']).'.mp3"');readfile($file);
