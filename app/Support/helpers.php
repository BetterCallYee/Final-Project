<?php

use Illuminate\Support\Facades\DB;

if (! function_exists('db')) {
    /**
     * Return the app's PDO connection (Laravel-managed).
     */
    function db(): PDO
    {
        return DB::connection()->getPdo();
    }
}

if (! function_exists('h')) {
    /**
     * HTML-escape a value.
     */
    function h($s): string
    {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }
}

if (! function_exists('current_user')) {
    /**
     * Return the logged-in user array (from session) or null.
     */
    function current_user(): ?array
    {
        return session('user');
    }
}

if (! function_exists('require_login')) {
    /**
     * Redirect to the login page when the user is not authenticated.
     */
    function require_login()
    {
        if (! current_user()) {
            header('Location: '.url('login'));
            exit;
        }
    }
}

if (! function_exists('require_admin')) {
    /**
     * Abort with 403 unless the current user is an admin.
     */
    function require_admin()
    {
        if (! current_user() || (current_user()['role'] ?? '') !== 'admin') {
            abort(403);
        }
    }
}

if (! function_exists('calculate_price')) {
    /**
     * Compute parking price using hourly rate and daily max.
     */
    function calculate_price($vehicle_type, $start, $end, $rate)
    {
        $start_ts = strtotime($start);
        $end_ts = strtotime($end);
        if ($end_ts <= $start_ts) {
            return 0;
        }
        $hours = ceil(($end_ts - $start_ts) / 3600);
        $hourly = (float) $rate['hourly_rate'];
        $daily_max = (float) $rate['daily_max'];
        $total = 0;
        $remaining = $hours;
        while ($remaining > 0) {
            $chunk = min(24, $remaining);
            $cost = min($chunk * $hourly, $daily_max);
            $total += $cost;
            $remaining -= $chunk;
        }
        return round($total, 2);
    }
}

if (! function_exists('get_rate')) {
    /**
     * Fetch the active rate plan for a lot + vehicle type.
     */
    function get_rate($pdo, $lot_id, $vehicle_type)
    {
        $st = $pdo->prepare('SELECT hourly_rate, daily_max FROM rate_plan WHERE lot_id=? AND vehicle_type=? AND active=1');
        $st->execute([$lot_id, $vehicle_type]);

        return $st->fetch();
    }
}

if (! function_exists('kpi_today')) {
    /**
     * Admin dashboard KPIs for today.
     */
    function kpi_today($pdo)
    {
        $k = [];
        $k['revenue_today'] = (float) $pdo->query("SELECT IFNULL(SUM(amount),0) FROM ticket WHERE DATE(created_at)=CURDATE()")->fetchColumn();
        $k['occupancy'] = (float) $pdo->query("SELECT AVG(CASE WHEN status='occupied' THEN 1 ELSE 0 END)*100 FROM spot")->fetchColumn();
        $k['active_reservations'] = (int) $pdo->query("SELECT COUNT(*) FROM reservation WHERE status IN ('hold','confirmed')")->fetchColumn();

        return $k;
    }
}
