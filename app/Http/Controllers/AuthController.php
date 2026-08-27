<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $email = trim($request->input('email', ''));
        $pass = (string) $request->input('password', '');

        $st = db()->prepare('SELECT * FROM user WHERE email=?');
        $st->execute([$email]);
        $u = $st->fetch();

        if ($u && password_verify($pass, $u['password_hash'])) {
            session(['user' => $u]);

            return redirect()->route('home');
        }

        return redirect()->route('login')->withErrors(['auth' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง']);
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $name = trim($request->input('name', ''));
        $email = trim($request->input('email', ''));
        $pass = (string) $request->input('password', '');

        if (! $name || ! $email || ! $pass) {
            return redirect()->route('register')->withErrors(['auth' => 'กรอกข้อมูลให้ครบ']);
        }

        try {
            $st = db()->prepare('INSERT INTO user(name,email,password_hash) VALUES(?,?,?)');
            $st->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);

            session(['user' => [
                'user_id' => db()->lastInsertId(),
                'name' => $name,
                'email' => $email,
                'role' => 'user',
            ]]);

            return redirect()->route('home');
        } catch (\Exception $e) {
            return redirect()->route('register')->withErrors(['auth' => 'อีเมลนี้ถูกใช้แล้ว']);
        }
    }

    public function logout()
    {
        session()->forget('user');

        return redirect()->route('home');
    }
}
