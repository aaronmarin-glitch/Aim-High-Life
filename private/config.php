<?php
return ['staging'=>true,'review_password'=>getenv('AHL_REVIEW_PASSWORD')?:'','mail_enabled'=>false,'smtp_host'=>getenv('AHL_SMTP_HOST')?:'','smtp_user'=>getenv('AHL_SMTP_USER')?:'','smtp_password'=>getenv('AHL_SMTP_PASSWORD')?:'','from'=>getenv('AHL_FROM')?:'','recipient'=>'brooke@aimhighlife.org'];
