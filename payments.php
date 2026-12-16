<?php
require_once __DIR__.'/includes/bootstrap.php'; require_login();
$plans=['monthly'=>['amount'=>300,'days'=>30,'name'=>'Monthly'],'six_months'=>['amount'=>1700,'days'=>180,'name'=>'6 Months'],'yearly'=>['amount'=>3500,'days'=>365,'name'=>'1 Year']];
$plan=$_POST['plan']??''; $method=$_POST['method']??'';
if(!isset($plans[$plan])||!in_array($method,['khalti','esewa','bank'],true)){http_response_code(400);exit('Invalid plan or payment method.');}
check_csrf();$p=$plans[$plan];$uuid='NS'.bin2hex(random_bytes(10));
db()->prepare("INSERT INTO payments(user_id,plan_code,amount_npr,method,status,transaction_uuid) VALUES(?,?,?,?, 'initiated',?)")->execute([user()['id'],$plan,$p['amount'],$method,$uuid]);
$pid=(int)db()->lastInsertId();
function post_json(string $url,array $payload,array $headers=[]):array{
 $ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>json_encode($payload),CURLOPT_HTTPHEADER=>array_merge(['Content-Type: application/json'],$headers),CURLOPT_TIMEOUT=>25]);
 $body=curl_exec($ch);$code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);$err=curl_error($ch);curl_close($ch);
 $data=json_decode((string)$body,true);if($body===false||$code<200||$code>=300||!is_array($data))throw new RuntimeException('Payment provider request failed: '.$err);return $data;
}
try{
 if($method==='khalti'){
  if(!KHALTI_SECRET_KEY)throw new RuntimeException('Add your Khalti secret key in config/config.php first.');
  $d=post_json(rtrim(KHALTI_BASE_URL,'/').'/epayment/initiate/',['return_url'=>BASE_URL.'/payment_return.php?provider=khalti','website_url'=>BASE_URL,'amount'=>$p['amount']*100,'purchase_order_id'=>$uuid,'purchase_order_name'=>'Sursangeet '.$p['name'],'customer_info'=>['name'=>user()['name'],'email'=>user()['email']]],['Authorization: Key '.KHALTI_SECRET_KEY]);
  if(empty($d['pidx'])||empty($d['payment_url']))throw new RuntimeException('Khalti did not return a checkout URL.');
  db()->prepare("UPDATE payments SET provider_ref=?,status='pending' WHERE id=?")->execute([$d['pidx'],$pid]);header('Location: '.$d['payment_url']);exit;
 }
 if($method==='esewa'){
  if(!ESEWA_PRODUCT_CODE||!ESEWA_SECRET_KEY)throw new RuntimeException('Add your eSewa merchant credentials in config/config.php first.');
  $amount=(string)$p['amount'];$fields='total_amount,transaction_uuid,product_code';$msg='total_amount='.$amount.',transaction_uuid='.$uuid.',product_code='.ESEWA_PRODUCT_CODE;
  $sig=base64_encode(hash_hmac('sha256',$msg,ESEWA_SECRET_KEY,true));db()->prepare("UPDATE payments SET status='pending' WHERE id=?")->execute([$pid]);
  ?><!doctype html><html><body><p>Redirecting to eSewa…</p><form id="pay" method="post" action="<?=e(ESEWA_FORM_URL)?>">
  <?php foreach(['amount'=>$amount,'tax_amount'=>'0','total_amount'=>$amount,'transaction_uuid'=>$uuid,'product_code'=>ESEWA_PRODUCT_CODE,'product_service_charge'=>'0','product_delivery_charge'=>'0','success_url'=>BASE_URL.'/payment_return.php?provider=esewa','failure_url'=>BASE_URL.'/payment_return.php?provider=esewa&failed=1','signed_field_names'=>$fields,'signature'=>$sig] as $k=>$v):?><input type="hidden" name="<?=e($k)?>" value="<?=e($v)?>"><?php endforeach;?></form><script>document.getElementById('pay').submit()</script></body></html><?php exit;
 }
 if($method==='bank'){header('Location: '.BASE_URL.'/bank_transfer.php?id='.$pid);exit;}
}catch(Throwable $e){db()->prepare("UPDATE payments SET status='failed' WHERE id=?")->execute([$pid]);$error=$e->getMessage();}
$pageTitle='Payment error';require __DIR__.'/includes/header.php';?><div class="panel"><h1>Payment could not start</h1><p><?=e($error??'Please try again.')?></p><a class="btn btn-primary" href="<?=BASE_URL?>/premium.php">Back to plans</a></div><?php require __DIR__.'/includes/footer.php';?>
