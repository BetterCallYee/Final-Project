<?php require_once __DIR__.'/../inc/util.php'; include '_header.php'; ?>
<section class="hero card" aria-label="Intro & Quick Quote">
  <div>
    <h1 style="margin:0">จองที่จอดง่ายใน 3 นาที</h1>
    <p class="muted">เลือกล็อต เวลา ประเภทรถ แล้วดูราคาได้ทันที — กดจองเมื่อพร้อม</p>
    <div class="grid cols-2" style="margin-top:12px">
      <label><span>สถานที่/ล็อต</span>
        <select id="lot" class="focus-ring">
          <option value="">เลือก...</option>
          <?php
          require __DIR__.'/../inc/db.php';
          $lots = $pdo->query("SELECT lot_id, name FROM lot WHERE active=1 ORDER BY lot_id")->fetchAll();
          foreach($lots as $l) echo '<option value="'.$l['lot_id'].'">'.h($l['name']).'</option>';
          ?>
        </select>
      </label>
      <label><span>ประเภทรถ</span>
        <select id="vehicle" class="focus-ring">
          <option value="car">รถยนต์</option>
          <option value="motorcycle">มอเตอร์ไซค์</option>
          <option value="van">รถตู้</option>
        </select>
      </label>
      <label><span>เวลาเข้า</span><input id="start" type="datetime-local" class="focus-ring"></label>
      <label><span>เวลาออก</span><input id="end" type="datetime-local" class="focus-ring"></label>
    </div>
    <div style="margin-top:8px">ราคาโดยประมาณ: <strong id="quote">—</strong></div>
    <div style="margin-top:16px">
      <a class="btn" href="reserve.php">ไปหน้าจอง</a>
    </div>
  </div>
  <div class="card" style="background:#121623">
    <h3 style="margin-top:0">สถานะที่จอด (รวดเร็ว)</h3>
    <div class="legend" aria-label="Legend">
      <span class="badge ok">ว่าง</span>
      <span class="badge busy">ไม่ว่าง</span>
      <span class="badge res">จอง</span>
      <span class="badge maint">ปิดปรับปรุง</span>
    </div>
    <div style="margin-top:8px">
      <?php
        $rows = $pdo->query("SELECT l.name lot, SUM(s.status='free') free_cnt, COUNT(*) total
          FROM spot s JOIN lot l ON s.lot_id=l.lot_id GROUP BY l.lot_id")->fetchAll();
        echo '<table class="table"><tr><th>ล็อต</th><th>ว่าง</th><th>ทั้งหมด</th></tr>';
        foreach($rows as $r){
          echo '<tr><td>'.h($r['lot']).'</td><td>'.(int)$r['free_cnt'].'</td><td>'.(int)$r['total'].'</td></tr>';
        }
        echo '</table>';
      ?>
    </div>
  </div>

</section>
<?php include '_footer.php'; ?>
