<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function lots(Request $request)
    {
        $pdo = db();
        $lots = $pdo->query('SELECT lot_id,name FROM lot WHERE active=1 ORDER BY lot_id')->fetchAll();
        $lot_id = (int) ($request->query('lot_id', $lots[0]['lot_id'] ?? 0));

        $spots = [];
        if ($lot_id) {
            $st = $pdo->prepare('SELECT spot_id,label,status FROM spot WHERE lot_id=? ORDER BY label');
            $st->execute([$lot_id]);
            $spots = $st->fetchAll();
        }

        return view('lots', compact('lots', 'lot_id', 'spots'));
    }

    public function reserve()
    {
        if (! current_user()) {
            return redirect()->route('login');
        }

        $lots = db()->query('SELECT lot_id, name FROM lot WHERE active=1 ORDER BY lot_id')->fetchAll();

        return view('reserve', compact('lots'));
    }

    public function confirm(Request $request)
    {
        if (! current_user()) {
            return redirect()->route('login');
        }

        $pdo = db();
        $uid = current_user()['user_id'];

        $spot_id = (int) $request->input('spot_id', 0);
        $lot_id = (int) $request->input('lot_id', 0);
        $vehicle_type = $request->input('vehicle_type', 'car');
        $start_time = $request->input('start_time', '');
        $end_time = $request->input('end_time', '');

        if (! $spot_id || ! $lot_id || ! $start_time || ! $end_time) {
            return response('ข้อมูลไม่ครบ', 400);
        }

        $hold_minutes = (int) config('app.hold_minutes', 10);
        $hold_until = date('Y-m-d H:i:s', time() + ($hold_minutes * 60));

        $st = $pdo->prepare('SELECT s.spot_id, s.status, s.lot_id FROM spot s WHERE s.spot_id=?');
        $st->execute([$spot_id]);
        $spot = $st->fetch();
        if (! $spot || (int) $spot['lot_id'] !== $lot_id) {
            return response('Spot ไม่ตรงกับล็อต', 400);
        }

        $st = $pdo->prepare("INSERT INTO reservation (user_id, spot_id, vehicle_type, start_time, end_time, status, hold_expires_at)
VALUES (?,?,?,?,?,'hold',?)");
        $st->execute([$uid, $spot_id, $vehicle_type, $start_time, $end_time, $hold_until]);
        $res_id = $pdo->lastInsertId();

        $rate = get_rate($pdo, $lot_id, $vehicle_type);
        $amount = calculate_price($vehicle_type, $start_time, $end_time, $rate);

        $pdo->beginTransaction();
        try {
            $chk = $pdo->prepare("SELECT COUNT(*) FROM reservation
    WHERE spot_id=? AND status IN ('hold','confirmed')
    AND NOT (end_time <= ? OR start_time >= ?)");
            $chk->execute([$spot_id, $start_time, $end_time]);
            if ((int) $chk->fetchColumn() > 1) {
                throw new \Exception('ช่องนี้ถูกจองทับซ้อน');
            }
            $pdo->prepare("UPDATE reservation SET status='confirmed' WHERE res_id=?")->execute([$res_id]);
            $pdo->prepare("UPDATE spot SET status='reserved' WHERE spot_id=?")->execute([$spot_id]);
            $pdo->prepare('INSERT INTO ticket (res_id, spot_id, checkin_time, checkout_time, amount) VALUES (?,?,?,?,?)')
                ->execute([$res_id, $spot_id, $start_time, $end_time, $amount]);
            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();

            return response('ยืนยันไม่ได้: '.h($e->getMessage()), 400);
        }

        return redirect()->route('ticket', ['res_id' => $res_id]);
    }

    public function ticket(Request $request)
    {
        $res_id = (int) $request->query('res_id', 0);

        $st = db()->prepare('SELECT t.*, r.vehicle_type, s.label, l.name lotname
  FROM ticket t
  JOIN reservation r ON r.res_id=t.res_id
  JOIN spot s ON s.spot_id=t.spot_id
  JOIN lot l ON l.lot_id=s.lot_id
  WHERE t.res_id=?');
        $st->execute([$res_id]);
        $t = $st->fetch();

        return view('ticket', ['t' => $t]);
    }

    public function payments(Request $request)
    {
        return view('payments', [
            'ticket_id' => (int) $request->query('ticket_id', 0),
            'msg' => $request->session()->get('payment_msg'),
        ]);
    }

    public function uploadPayment(Request $request)
    {
        $ticket_id = (int) $request->input('ticket_id', 0);
        $amount = (float) $request->input('amount', 0);
        $msg = null;

        if ($request->hasFile('slip') && $request->file('slip')->isValid()) {
            $file = $request->file('slip');
            $fn = 'slip_'.time().'_'.basename($file->getClientOriginalName());
            $dest = public_path('uploads/'.$fn);
            if ($file->move(dirname($dest), basename($dest))) {
                $st = db()->prepare("INSERT INTO payment (ticket_id, method, amount, status, reference) VALUES (?, 'transfer', ?, 'pending', ?)");
                $st->execute([$ticket_id, $amount, $fn]);
                $msg = 'อัปโหลดสลิปแล้ว รอตรวจสอบ';
            }
        }

        return redirect()->route('payments', ['ticket_id' => $ticket_id])->with('payment_msg', $msg);
    }

    public function history()
    {
        if (! current_user()) {
            return redirect()->route('login');
        }

        $uid = current_user()['user_id'];
        $st = db()->prepare('SELECT r.res_id, s.label, l.name lot, r.start_time, r.end_time, r.status,
  (SELECT amount FROM ticket t WHERE t.res_id=r.res_id) amount
  FROM reservation r
  JOIN spot s ON s.spot_id=r.spot_id
  JOIN lot l ON l.lot_id=s.lot_id
  WHERE r.user_id=? ORDER BY r.res_id DESC');
        $st->execute([$uid]);
        $rows = $st->fetchAll();

        return view('history', compact('rows'));
    }
}
