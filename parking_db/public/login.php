<?php require_once __DIR__.'/../inc/util.php'; include '_header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); require __DIR__.'/../inc/db.php';
  $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
  $st=$pdo->prepare("SELECT * FROM user WHERE email=?"); $st->execute([$email]); $u=$st->fetch();
  if($u && password_verify($pass, $u['password_hash'])){ $_SESSION['user']=$u; header("Location: index.php"); exit; }
  $err="อีเมลหรือรหัสผ่านไม่ถูกต้อง";
}
?>
<div class="card" style="max-width:480px;margin:auto">
  <h2>เข้าสู่ระบบ</h2>
  <?php if(!empty($err)) echo '<div class="badge" style="background:#3a1117">'.h($err).'</div>'; ?>
  <form method="post">
    <?php csrf_field(); ?>
    <label><span>Email</span><input name="email" type="email" required></label>
    <label><span>รหัสผ่าน</span><input name="password" type="password" required></label>
    <button class="btn" type="submit">เข้าสู่ระบบ</button>
    <p>ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a></p>
  </form>
</div>
<?php include '_footer.php'; ?>
