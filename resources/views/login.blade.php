@extends('layouts.app')

@section('content')
<div class="card" style="max-width:480px;margin:auto">
  <h2>เข้าสู่ระบบ</h2>
  @if (! empty($err))
    <div class="badge" style="background:#3a1117">{{ h($err) }}</div>
  @endif
  <form method="post" action="{{ route('login') }}">
    @csrf
    <label><span>Email</span><input name="email" type="email" value="{{ old('email') }}" required></label>
    <label><span>รหัสผ่าน</span><input name="password" type="password" required></label>
    <button class="btn" type="submit">เข้าสู่ระบบ</button>
    <p>ยังไม่มีบัญชี? <a href="{{ route('register') }}">สมัครสมาชิก</a></p>
  </form>
</div>
@endsection
