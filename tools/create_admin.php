<?php
// CLI only: php tools/create_admin.php "Admin Name" admin@example.com "LongUniquePassword"
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once __DIR__.'/../includes/bootstrap.php';
if($argc!==4||strlen($argv[3])<14||!filter_var($argv[2],FILTER_VALIDATE_EMAIL)){fwrite(STDERR,"Usage: php tools/create_admin.php \"Admin Name\" admin@example.com \"PasswordAtLeast14Chars\"\n");exit(1);}
$pdo=db();if(!$pdo){fwrite(STDERR,"Database is not configured.\n");exit(1);}
$q=$pdo->prepare("INSERT INTO users(name,email,password_hash,role,created_at) VALUES(?,?,?,'admin',NOW()) ON DUPLICATE KEY UPDATE name=VALUES(name),password_hash=VALUES(password_hash),role='admin'");
$q->execute([$argv[1],strtolower($argv[2]),password_hash($argv[3],PASSWORD_DEFAULT)]);
fwrite(STDOUT,"Admin account created/updated. Delete this script from the server after use.\n");
