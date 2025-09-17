<?php require 'config.php'; $pdo=getPDO(); $errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST'){ $email=trim($_POST['email']??''); $password=$_POST['password']??''; if(!$email||!$password) $errors[]='All fields required'; if(empty($errors)){ $st=$pdo->prepare('SELECT * FROM users WHERE email=?'); $st->execute([$email]); $u=$st->fetch(); if($u && password_verify($password,$u['password'])){ $_SESSION['user_id']=$u['id']; $next=$_GET['next']??'dashboard.php'; header('Location: '.$next); exit; } else $errors[]='Invalid login'; } }
include 'parts/nav.php'; ?>
<main class="container">
  <h1>Login</h1>
  <?php if($errors) echo '<div class="alert">'.implode('<br>',$errors).'</div>'; ?>
  <form method="post" class="form">
    <label>Email <input name="email" type="email" required></label>
    <label>Password <input name="password" type="password" required></label>
    <button class="btn">Login</button>
  </form>
</main>
<?php include 'parts/footer.php'; ?>