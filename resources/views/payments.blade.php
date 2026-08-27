@extends('layouts.app')

@section('content')
<div class="card" style="max-width:560px">
  <h2>ชำระเงิน/อัปโหลดสลิป</h2>
  @if (! empty($msg))
    <div class="badge" style="background:#123b2a">{{ h($msg) }}</div>
  @endif
  <form method="post" action="{{ route('payments.upload') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="ticket_id" value="{{ (int) $ticket_id }}">
    <label><span>จำนวนเงิน (THB)</span><input name="amount" type="number" step="0.01" required></label>
    <label><span>อัปโหลดสลิป</span><input name="slip" type="file" accept="image/*,application/pdf" required></label>
    <button class="btn" type="submit">ส่งสลิป</button>
  </form>
</div>
@endsection
