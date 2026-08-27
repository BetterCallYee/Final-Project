<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $pdo = db();
        $lots = $pdo->query('SELECT lot_id, name FROM lot WHERE active=1 ORDER BY lot_id')->fetchAll();
        $rows = $pdo->query("SELECT l.name AS lot, SUM(s.status='free') AS free_cnt, COUNT(*) AS total
  FROM spot s
  JOIN lot l ON s.lot_id = l.lot_id
  GROUP BY l.lot_id, l.name
  ORDER BY l.lot_id")->fetchAll();


        return view('home', compact('lots', 'rows'));
    }
}
