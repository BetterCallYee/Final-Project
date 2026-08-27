<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function quote(Request $request)
    {
        $lot_id = (int) $request->input('lot_id', 0);
        $vehicle_type = $request->input('vehicle_type', 'car');
        $start_time = $request->input('start_time', '');
        $end_time = $request->input('end_time', '');

        if (! $lot_id || ! $vehicle_type || ! $start_time || ! $end_time) {
            return response()->json(['ok' => false, 'error' => 'ข้อมูลไม่ครบ']);
        }

        $rate = get_rate(db(), $lot_id, $vehicle_type);
        if (! $rate) {
            return response()->json(['ok' => false, 'error' => 'ไม่พบเรทราคา']);
        }

        $amount = calculate_price($vehicle_type, $start_time, $end_time, $rate);

        return response()->json(['ok' => true, 'amount' => $amount]);
    }

    public function spots(Request $request)
    {
        $lot_id = (int) $request->query('lot_id', 0);

        $st = db()->prepare('SELECT spot_id,label,status FROM spot WHERE lot_id=? ORDER BY label');
        $st->execute([$lot_id]);

        return response()->json(['spots' => $st->fetchAll()]);
    }

    public function cancel(Request $request)
    {
        $action = $request->query('action', '');

        if ($action === 'expire') {
            db()->prepare("UPDATE reservation SET status='expired' WHERE status='hold' AND hold_expires_at < NOW()")->execute();

            return response('done');
        }

        return response('ok');
    }
}
