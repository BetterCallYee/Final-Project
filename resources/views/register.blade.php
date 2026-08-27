@extends('layouts.app')

@section('content')
<div class="card" style="max-width:520px;margin:auto">
  <h2>สมัครสมาชิก</h2>
  @if (! empty($err))
    <div class="badge" style="background:#3a1117">{{ h($err) }}</div>
  @endif
  <form method="post" action="{{ route('register') }}">
    @csrf
    <label><span>ชื่อ</span><input name="name" value="{{ old('name') }}" required></label>
    <label><span>Email</span><input name="email" type="email" value="{{ old('email') }}" required></label>
    <label><span>รหัสผ่าน</span><input name="password" type="password" required minlength="6"></label>
    <button class="btn" type="submit">สมัคร</button>
  </form>
</div>
@endsection
