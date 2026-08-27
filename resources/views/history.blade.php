@extends('layouts.app')

@section('content')
<div class="card">
  <h2>ประวัติการจอง</h2>
  <table class="table">
    <tr><th>ล็อต/ช่อง</th><th>เวลา</th><th>สถานะ</th><th>ยอด</th><th>ตั๋ว</th></tr>
    @foreach ($rows as $r)
    <tr>
      <td>{{ h($r['lot']) }} #{{ h($r['label']) }}</td>
      <td>{{ h($r['start_time']) }} → {{ h($r['end_time']) }}</td>
      <td>{{ h($r['status']) }}</td>
      <td>{{ h($r['amount'] ?? '-') }}</td>
      <td>
        @if ($r['status'] === 'confirmed')
          <a href="{{ route('ticket', ['res_id' => $r['res_id']]) }}">เปิด</a>
        @endif
      </td>
    </tr>
    @endforeach
  </table>
</div>
@endsection
