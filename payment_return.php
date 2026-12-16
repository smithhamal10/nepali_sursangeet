<?php
require_once __DIR__.'/includes/bootstrap.php';require_login();
function activate_paid_plan(array $pay,string $ref):void{
 $days=['monthly'=>30,'six_months'=>180,'yearly'=>365][$pay['plan_code']];$pdo=db();$pdo->beginTransaction();
 try{$q=$pdo->prepare('SELECT status FROM payments WHERE id=? FOR UPDATE');$q->execute([$pay['id']]);if($q->fetchColumn()!=='completed'){$pdo->prepare("UPDATE payments SET status='completed',provider_ref=?,verified_at=NOW() WHERE id=?")->execute([$ref,$pay['id']]);$pdo->prepare('UPDATE users SET premium_until=DATE_ADD(GREATEST(COALESCE(premium_until,NOW()),NOW()),INTERVAL ? DAY) WHERE id=?')->execute([$days,$pay['user_id']]);}$pdo->commit();}catch(Throwable $e){$pdo->rollBack();throw $e;}
}
$provider=$_GET['provider']??'';
if($provider==='khalti'&&!empty($_GET['pidx'])&&KHALTI_SECRET_KEY){
 $q=db()->prepare("SELECT * FROM payments WHERE provider_ref=? AND user_id=? AND method='khalti'");$q->execute([$_GET['pidx'],user()['id']]);$pay=$q->fetch();
 if($pay){$d=post_lookup_khalti($_GET['pidx']);if(($d['status']??'')==='Completed'&&(int)($d['total_amount']??0)===(int)$pay['amount_npr']*100&&empty($d['refunded']))activate_paid_plan($pay,$d['transaction_id']??$_GET['pidx']);}
}
function post_lookup_khalti(string $pidx):array{$ch=curl_init(rtrim(KHALTI_BASE_URL,'/').'/epayment/lookup/');curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>json_encode(['pidx'=>$pidx]),CURLOPT_HTTPHEADER=>['Authorization: Key '.KHALTI_SECRET_KEY,'Content-Type: application/json'],CURLOPT_TIMEOUT=>25]);$b=curl_exec($ch);$c=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);$d=json_decode((string)$b,true);return $c===200&&is_array($d)?$d:[];}
if($provider==='esewa'&&!empty($_GET['data'])&&ESEWA_PRODUCT_CODE&&ESEWA_SECRET_KEY){
 $d=json_decode(base64_decode($_GET['data']),true);
 if(is_array($d)&&!empty($d['transaction_uuid'])){$q=db()->prepare("SELECT * FROM payments WHERE transaction_uuid=? AND user_id=? AND method='esewa'");$q->execute([$d['transaction_uuid'],user()['id']]);$pay=$q->fetch();
 if($pay){$amount=(string)$pay['amount_npr'];$msg='total_amount='.$amount.',transaction_uuid='.$pay['transaction_uuid'].',product_code='.ESEWA_PRODUCT_CODE;$sig=base64_encode(hash_hmac('sha256',$msg,ESEWA_SECRET_KEY,true));$url=ESEWA_STATUS_URL.'?'.http_build_query(['product_code'=>ESEWA_PRODUCT_CODE,'total_amount'=>$amount,'transaction_uuid'=>$pay['transaction_uuid']]);$ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>25]);$b=curl_exec($ch);$c=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);$st=json_decode((string)$b,true);
 if(hash_equals($sig,(string)($d['signature']??''))&&$c===200&&($st['status']??'')==='COMPLETE'&&(string)($st['total_amount']??'')===$amount)activate_paid_plan($pay,$st['refId']??$pay['transaction_uuid']);}}
}
$q=db()->prepare('SELECT * FROM payments WHERE user_id=? ORDER BY id DESC LIMIT 1');$q->execute([user()['id']]);$last=$q->fetch();$pageTitle='Payment status';require __DIR__.'/includes/header.php';?>
<div class="panel"><span class="eyebrow">PAYMENT STATUS</span><h1><?=($last&&$last['status']==='completed')?'Premium activated!':'Payment received / pending verification'?></h1><p><?=($last&&$last['status']==='completed')?'Your subscription is active. Enjoy listening!':'Your payment has not yet been confirmed. If you completed payment, contact support with your transaction reference.'?></p><a class="btn btn-primary" href="<?=BASE_URL?>/index.php">Go to music</a></div><?php require __DIR__.'/includes/footer.php';?>
