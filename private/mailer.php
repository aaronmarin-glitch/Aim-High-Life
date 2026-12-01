<?php
require __DIR__.'/../vendor/autoload.php';
function deliver($config,$fields){
 $make=function()use($config){$m=new PHPMailer\PHPMailer\PHPMailer(true);$m->isSMTP();$m->Host=$config['smtp_host'];$m->SMTPAuth=true;$m->Username=$config['smtp_user'];$m->Password=$config['smtp_password'];$m->SMTPSecure=PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;$m->Port=587;$m->CharSet='UTF-8';$m->setFrom($config['from'],'Aim High Life');return $m;};
 $m=$make();$m->addAddress($config['recipient']);$m->addReplyTo($fields['email']);$m->Subject='Aim High Life partnership inquiry';$m->Body=implode("\n",array_map(fn($k,$v)=>$k.': '.$v,array_keys($fields),$fields));$m->send();
 try{$m=$make();$m->addAddress($fields['email']);$m->Subject='Thank You for Connecting With Aim High Life';$m->Body="Thank you for reaching out to Aim High Life and for your interest in creating meaningful humanitarian impact.\n\nWe are grateful for the opportunity to connect with individuals and organizations who share our commitment to improving lives and strengthening communities.\n\nOur team will review your message and contact you to explore potential opportunities for collaboration.\n\nWarm regards,\nBrooke Marin\nDirector | Aim High Life\nbrooke@aimhighlife.org\nwww.aimhighlife.org";$m->send();}catch(Throwable $ex){error_log('Aim High Life confirmation failed');}
}
