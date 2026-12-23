<?php
require_once __DIR__.'/includes/bootstrap.php';
$pageTitle='Create account | DSport'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){$error='Your session expired. Please refresh and try again.';}
 elseif(!db()){$error='Database is not configured yet. Follow the setup guide in README.md.';}
 else{
  $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??'';
  if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<10){$error='Enter a valid name and email. Password must be at least 10 characters.';}
  else{try{$q=db()->prepare("INSERT INTO users(name,email,password_hash,role,created_at) VALUES(?,?,?,'member',NOW())");$q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);header('Location: login.php?registered=1');exit;}catch(PDOException $ex){$error='That email may already be registered. Please try logging in.';}}
 }
}
require __DIR__.'/includes/header.php';
?>
<main class="page-main container"><div class="content-panel form-wrap"><span class="eyebrow">JOIN THE ACTION</span><h1 class="page-title">Create account</h1><?php if($error):?><div class="notice"><?=e($error)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="form-field"><label>Full name</label><input name="name" required autocomplete="name"></div><div class="form-field"><label>Email address</label><input type="email" name="email" required autocomplete="email"></div><div class="form-field"><label>Password (10+ characters)</label><input type="password" name="password" minlength="10" required autocomplete="new-password"></div><button class="btn btn-primary" type="submit">Create my account</button></form><p class="muted">Already registered? <a class="text-link" href="login.php">Log in</a></p></div></main>
<?php require __DIR__.'/includes/footer.php'; ?>