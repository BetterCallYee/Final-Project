<?php require_once __DIR__.'/../inc/util.php'; include '_header.php'; require __DIR__.'/../inc/db.php';
$ticket_id=(int)($_GET['ticket_id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check();
  $ticket_id=(int)($_POST['ticket_id']??0);
  $amount=(float)($_POST['amount']??0);
  if(isset($_FILES['slip']) && $_FILES['slip']['error']===UPLOAD_ERR_OK){
    $fn = 'slip_'.time().'_'.basename($_FILES['slip']['name']);
    $dest = __DIR__.'/uploads/'.$fn;
    if(move_uploaded_file($_FILES['slip']['tmp_name'], $dest)){
      $st=$pdo->prepare("INSERT INTO payment (ticket_id, method, amount, status, reference) VALUES (?, 'transfer', ?, 'pending', ?)");
      $st->execute([$ticket_id, $amount, $fn]);
      echo '<script>toast("อัปโหลดสลิปแล้ว รอตรวจสอบ");</script>';
    }
  }
}
?>
<div class="card" style="max-width:560px">
  <h2>ชำระเงิน/อัปโหลดสลิป</h2>
  <form method="post" enctype="multipart/form-data">
    <?php csrf_field(); ?>
    <input type="hidden" name="ticket_id" value="<?=h($ticket_id)?>">
    <label><span>จำนวนเงิน (THB)</span><input name="amount" type="number" step="0.01" required></label>
    <label><span>อัปโหลดสลิป</span><input name="slip" type="file" accept="image/*,application/pdf" required></label>
    <button class="btn" type="submit">ส่งสลิป</button>
  </form>
</div>
<?php include '_footer.php'; ?>
