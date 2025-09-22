<?php require_once __DIR__.'/../inc/util.php'; include '_header.php'; require __DIR__.'/../inc/db.php';
$lots=$pdo->query("SELECT lot_id,name FROM lot WHERE active=1 ORDER BY lot_id")->fetchAll();
$lot_id = (int)($_GET['lot_id'] ?? ($lots[0]['lot_id'] ?? 0));
?>
<div class="card">
  <h2>แผนที่ที่จอด</h2>
  <form>
    <label><span>เลือกล็อต</span>
      <select name="lot_id" onchange="this.form.submit()" class="focus-ring">
        <?php foreach($lots as $l) echo '<option value="'.$l['lot_id'].'"'.($lot_id==$l['lot_id']?' selected':'').'>'.h($l['name']).'</option>'; ?>
      </select>
    </label>
  </form>
  <div style="margin-top:16px" class="legend">
    <span class="badge ok">ว่าง</span><span class="badge busy">ไม่ว่าง</span><span class="badge res">จอง</span><span class="badge maint">ปิดปรับปรุง</span>
  </div>
  <div class="grid cols-3" style="margin-top:16px">
    <?php
    $spots=$pdo->prepare("SELECT spot_id,label,status FROM spot WHERE lot_id=? ORDER BY label"); $spots->execute([$lot_id]);
    foreach($spots as $s){
      $bg = ['free'=>'#123b2a','occupied'=>'#3a1117','reserved'=>'#3a2a12','maintenance'=>'#2d2d2d'][$s['status']];
      echo '<div class="card" style="background:'.$bg.'"><strong>'.h($s['label']).'</strong><br><small>'.h($s['status']).'</small></div>';
    }
    ?>
  </div>
</div>
<?php include '_footer.php'; ?>
