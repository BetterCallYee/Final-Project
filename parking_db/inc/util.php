<?php
require_once __DIR__.'/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function csrf_token() {
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
  return $_SESSION['csrf'];
}
function csrf_field() { echo '<input type="hidden" name="csrf" value="'.h(csrf_token()).'">'; }
function csrf_check() {
  if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? '')) { http_response_code(403); die('CSRF'); }
}

function calculate_price($vehicle_type, $start, $end, $rate) {
  $start_ts = strtotime($start);
  $end_ts = strtotime($end);
  if ($end_ts <= $start_ts) return 0;
  $hours = ceil(($end_ts - $start_ts) / 3600);
  $hourly = (float)$rate['hourly_rate'];
  $daily_max = (float)$rate['daily_max'];
  $total = 0;
  $remaining = $hours;
  while ($remaining > 0) {
    $chunk = min(24, $remaining);
    $cost = min($chunk * $hourly, $daily_max);
    $total += $cost;
    $remaining -= $chunk;
  }
  return round($total,2);
}
function get_rate($pdo, $lot_id, $vehicle_type) {
  $st = $pdo->prepare("SELECT hourly_rate, daily_max FROM rate_plan WHERE lot_id=? AND vehicle_type=? AND active=1");
  $st->execute([$lot_id, $vehicle_type]);
  return $st->fetch();
}
function kpi_today($pdo){
  $k = [];
  $k['revenue_today'] = (float)($pdo->query("SELECT IFNULL(SUM(amount),0) FROM ticket WHERE DATE(created_at)=CURDATE()")->fetchColumn());
  $k['occupancy'] = (float)$pdo->query("SELECT AVG(CASE WHEN status='occupied' THEN 1 ELSE 0 END)*100 FROM spot")->fetchColumn();
  $k['active_reservations'] = (int)$pdo->query("SELECT COUNT(*) FROM reservation WHERE status IN ('hold','confirmed')")->fetchColumn();
  return $k;
}
