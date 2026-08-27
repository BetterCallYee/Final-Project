<?php require_once __DIR__.'/../inc/util.php'; require_once __DIR__.'/../inc/auth.php'; if(!current_user()){ header("Location: login.php"); exit; }
include '_header.php'; require __DIR__.'/../inc/db.php';
$lots = $pdo->query("SELECT lot_id, name FROM lot WHERE active=1 ORDER BY lot_id")->fetchAll();
?>
<div class="card">
  <h2>จองที่จอด</h2>
  <form method="post" action="confirm.php">
    <?php csrf_field(); ?>
    <div class="grid cols-2">
      <label><span>ล็อต</span>
        <select name="lot_id" id="lot" required>
          <?php foreach($lots as $l) echo '<option value="'.$l['lot_id'].'">'.h($l['name']).'</option>'; ?>
        </select>
      </label>
      <label><span>ประเภทรถ</span>
        <select name="vehicle_type" id="vehicle">
          <option value="car">รถยนต์</option>
          <option value="motorcycle">มอเตอร์ไซค์</option>
          <option value="van">รถตู้</option>
        </select>
      </label>
      <label><span>เวลาเข้า</span><input type="datetime-local" name="start_time" id="start" required></label>
      <label><span>เวลาออก</span><input type="datetime-local" name="end_time" id="end" required></label>
      <label><span>เลือกช่องจอด</span>
        <select name="spot_id" id="spot" required></select>
      </label>
    </div>
    <p>ราคาโดยประมาณ: <strong id="quote">—</strong></p>
    <button class="btn" type="submit">ยืนยันและสร้างตั๋ว</button>
  </form>
</div>
<script>
async function loadSpots(){
  const lot=document.getElementById('lot').value;
  const res=await fetch('api/spots.php?lot_id='+lot); const data=await res.json();
  const sel=document.getElementById('spot'); sel.innerHTML='';
  data.spots.forEach(s=>{ const o=document.createElement('option'); o.value=s.spot_id; o.textContent=`#${s.label} (${s.status})`; if(s.status!=='free') o.disabled=true; sel.appendChild(o); });
}
['lot'].forEach(id=>document.getElementById(id).addEventListener('change', loadSpots));
loadSpots();
</script>
<script src="assets/js/pricing.js"></script>
<?php include '_footer.php'; ?>
