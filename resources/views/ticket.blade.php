@extends('layouts.app')

@section('content')
@if (! $t)
  <div class="card">ไม่พบตั๋ว</div>
@else
<div class="card">
  <h2>ตั๋วจอง</h2>
  <p><strong>ล็อต</strong> {{ h($t['lotname']) }} | <strong>ช่อง</strong> #{{ h($t['label']) }}</p>
  <p><strong>รถ</strong> {{ h($t['vehicle_type']) }} | <strong>เวลา</strong> {{ h($t['checkin_time']) }} → {{ h($t['checkout_time']) }}</p>
  <p><strong>ยอดชำระ</strong> {{ h($t['amount']) }} THB</p>
  <p><a class="btn" href="{{ route('payments', ['ticket_id' => $t['ticket_id']]) }}">ชำระ/อัปสลิป</a></p>
</div>
@endif
@endsection
