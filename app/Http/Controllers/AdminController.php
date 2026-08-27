<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function index()
    {
        require_admin();

        $pdo = db();
        $k = kpi_today($pdo);
        $rates = $pdo->query('SELECT l.name lot, vehicle_type, hourly_rate, daily_max FROM rate_plan rp JOIN lot l ON l.lot_id=rp.lot_id ORDER BY l.lot_id, vehicle_type')->fetchAll();

        return view('admin.dashboard', compact('k', 'rates'));
    }
}
