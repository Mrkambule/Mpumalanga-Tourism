<?php require 'config.php'; $pdo=getPDO(); $errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST'){ $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $password=$_POST['password']??''; if(!$name||!$email||!$password) $errors[]='All fields required'; if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Invalid email'; if(empty($errors)){ $st=$pdo->prepare('SELECT id FROM users WHERE email=?'); $st->execute([$email]); if($st->fetch()) $errors[]='Email taken'; else{ $hash=password_hash($password,PASSWORD_DEFAULT); $ins=$pdo->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)'); $ins->execute([$name,$email,$hash]); $_SESSION['user_id']=$pdo->lastInsertId(); header('Location: dashboard.php'); exit; } } }
include 'parts/nav.php'; ?>
<main class="container">
  <h1>Register</h1>
  <?php if($errors) echo '<div class="alert">'.implode('<br>',$errors).'</div>'; ?>
  <form method="post" class="form">
    <label>Name <input name="name" required></label>
    <label>Email <input name="email" type="email" required></label>
    <label>Password <input name="password" type="password" required></label>
    <button class="btn">Create account</button>
  </form>
</main>
<?php include 'parts/footer.php'; ?>