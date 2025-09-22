<?php require_once __DIR__.'/../../inc/util.php'; require_once __DIR__.'/../../inc/auth.php'; require_admin(); include '../_header.php'; require __DIR__.'/../../inc/db.php';
$k = kpi_today($pdo);
?>
<div class="grid cols-3">
  <div class="card"><h3>รายได้วันนี้</h3><div style="font-size:28px"><?=number_format($k['revenue_today'],2)?></div></div>
  <div class="card"><h3>การใช้งาน (approx.)</h3><div style="font-size:28px"><?=number_format($k['occupancy'],1)?>%</div></div>
  <div class="card"><h3>จองที่ยังคงอยู่</h3><div style="font-size:28px"><?=$k['active_reservations']?></div></div>
</div>
<div class="card">
  <h3>เรทราคา (ต่อล็อต/ประเภทรถ)</h3>
  <table class="table">
    <tr><th>ล็อต</th><th>รถ</th><th>ชั่วโมง</th><th>เพดาน/วัน</th></tr>
    <?php
    $rows=$pdo->query("SELECT l.name lot, vehicle_type, hourly_rate, daily_max FROM rate_plan rp JOIN lot l ON l.lot_id=rp.lot_id ORDER BY l.lot_id, vehicle_type")->fetchAll();
    foreach($rows as $r) echo '<tr><td>'.h($r['lot']).'</td><td>'.h($r['vehicle_type']).'</td><td>'.h($r['hourly_rate']).'</td><td>'.h($r['daily_max']).'</td></tr>';
    ?>
  </table>
</div>
<?php include '../_footer.php'; ?>
