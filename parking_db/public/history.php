<?php require_once __DIR__.'/../inc/util.php'; require_once __DIR__.'/../inc/auth.php'; require_login(); include '_header.php'; require __DIR__.'/../inc/db.php';
$uid = current_user()['user_id'];
$rows=$pdo->prepare("SELECT r.res_id, s.label, l.name lot, r.start_time, r.end_time, r.status,
  (SELECT amount FROM ticket t WHERE t.res_id=r.res_id) amount
  FROM reservation r
  JOIN spot s ON s.spot_id=r.spot_id
  JOIN lot l ON l.lot_id=s.lot_id
  WHERE r.user_id=? ORDER BY r.res_id DESC");
$rows->execute([$uid]);
?>
<div class="card">
  <h2>ประวัติการจอง</h2>
  <table class="table">
    <tr><th>ล็อต/ช่อง</th><th>เวลา</th><th>สถานะ</th><th>ยอด</th><th>ตั๋ว</th></tr>
    <?php foreach($rows as $r): ?>
    <tr>
      <td><?=h($r['lot'])?> #<?=h($r['label'])?></td>
      <td><?=h($r['start_time'])?> → <?=h($r['end_time'])?></td>
      <td><?=h($r['status'])?></td>
      <td><?=h($r['amount']??'-')?></td>
      <td><?php if($r['status']==='confirmed'): ?><a href="ticket.php?res_id=<?=h($r['res_id'])?>">เปิด</a><?php endif; ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include '_footer.php'; ?>
