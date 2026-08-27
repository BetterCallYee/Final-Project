@extends('layouts.app')

@section('content')
<div class="card">
  <h2>จองที่จอด</h2>
  <form method="post" action="{{ route('confirm') }}">
    @csrf
    <div class="grid cols-2">
      <label><span>ล็อต</span>
        <select name="lot_id" id="lot" required>
          @foreach ($lots as $l)
            <option value="{{ $l['lot_id'] }}">{{ h($l['name']) }}</option>
          @endforeach
        </select>
      </label>
      <label><span>ประเภทรถ</span>
        <select name="vehicle_type" id="vehicle">
          <option value="car">รถยนต์</option>
          <option value="motorcycle">มอเตอร์ไซค์</option>
          <option value="van">รถตู้</option>
        </select>
      </label>
      <label><span>เวลาเข้า</span><input type="datetime-local" name="start_time" id="start" required></label>
      <label><span>เวลาออก</span><input type="datetime-local" name="end_time" id="end" required></label>
      <label><span>เลือกช่องจอด</span>
        <select name="spot_id" id="spot" required></select>
      </label>
    </div>
    <p>ราคาโดยประมาณ: <strong id="quote">—</strong></p>
    <button class="btn" type="submit">ยืนยันและสร้างตั๋ว</button>
  </form>
</div>
<script>
async function loadSpots(){
  const lot=document.getElementById('lot').value;
  const res=await fetch('{{ url('api/spots') }}?lot_id='+lot);
  const data=await res.json();
  const sel=document.getElementById('spot'); sel.innerHTML='';
  data.spots.forEach(s=>{ const o=document.createElement('option'); o.value=s.spot_id; o.textContent=`#${s.label} (${s.status})`; if(s.status!=='free') o.disabled=true; sel.appendChild(o); });
}
['lot'].forEach(id=>document.getElementById(id).addEventListener('change', loadSpots));
loadSpots();
</script>
@endsection

@push('scripts')
<script src="{{ asset('js/pricing.js') }}"></script>
@endpush
