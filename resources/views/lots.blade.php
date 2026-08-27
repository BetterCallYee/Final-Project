@extends('layouts.app')

@section('content')
<div class="card">
  <h2>แผนที่ที่จอด</h2>
  <form method="get" action="{{ route('lots') }}">
    <label><span>เลือกล็อต</span>
      <select name="lot_id" onchange="this.form.submit()" class="focus-ring">
        @foreach ($lots as $l)
          <option value="{{ $l['lot_id'] }}" @if ((int) $lot_id === (int) $l['lot_id']) selected @endif>{{ h($l['name']) }}</option>
        @endforeach
      </select>
    </label>
  </form>
  <div style="margin-top:16px" class="legend">
    <span class="badge ok">ว่าง</span><span class="badge busy">ไม่ว่าง</span><span class="badge res">จอง</span><span class="badge maint">ปิดปรับปรุง</span>
  </div>
  <div class="grid cols-3" style="margin-top:16px">
    @foreach ($spots as $s)
      @php
        $bg = [
          'free' => '#123b2a',
          'occupied' => '#3a1117',
          'reserved' => '#3a2a12',
          'maintenance' => '#2d2d2d',
        ][$s['status']] ?? '#2d2d2d';
      @endphp
      <div class="card" style="background:{{ $bg }}"><strong>{{ h($s['label']) }}</strong><br><small>{{ h($s['status']) }}</small></div>
    @endforeach
  </div>
</div>
@endsection
