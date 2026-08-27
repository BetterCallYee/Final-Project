<?php require_once __DIR__.'/../inc/util.php'; include '_header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); require __DIR__.'/../inc/db.php';
  $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
  if(!$name||!$email||!$pass) $err='กรอกข้อมูลให้ครบ';
  else{
    $st=$pdo->prepare("INSERT INTO user(name,email,password_hash) VALUES(?,?,?)");
    try{
      $st->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);
      $_SESSION['user']=['user_id'=>$pdo->lastInsertId(),'name'=>$name,'email'=>$email,'role'=>'user'];
      header("Location: index.php"); exit;
    }catch(Exception $e){ $err='อีเมลนี้ถูกใช้แล้ว'; }
  }
}
?>
<div class="card" style="max-width:520px;margin:auto">
  <h2>สมัครสมาชิก</h2>
  <?php if(!empty($err)) echo '<div class="badge" style="background:#3a1117">'.h($err).'</div>'; ?>
  <form method="post"><?php csrf_field(); ?>
    <label><span>ชื่อ</span><input name="name" required></label>
    <label><span>Email</span><input name="email" type="email" required></label>
    <label><span>รหัสผ่าน</span><input name="password" type="password" required minlength="6"></label>
    <button class="btn" type="submit">สมัคร</button>
  </form>
</div>
<?php include '_footer.php'; ?>
