@extends('layouts.app')

@section('title', 'Status Kamar')

@section('header')
  <div class="bg-gradient-to-br from-forest-light to-forest text-white px-5 lg:px-8 pt-4 pb-[18px] rounded-b-[22px] md:rounded-b-none">
    <div class="flex justify-between text-[11px] text-[#EDE6D6] font-medium mb-3.5 md:hidden">
@include('receptionist.partials.live-clock')    </div>
    <div class="flex items-center justify-between">
      <h1 class="font-serif text-[20px] lg:text-[24px] font-semibold">Status Kamar</h1>
      <span class="flex items-center gap-1.5 text-[10px] text-[#C9D2CA]">
        <span id="live-dot" class="w-1.5 h-1.5 rounded-full bg-sage animate-pulse"></span>
        Live
      </span>
    </div>
  </div>
@endsection

@section('content')

  @if(session('success'))
    <div class="bg-sage/15 text-sage text-[12px] font-semibold rounded-xl px-4 py-3 mb-4">
      {{ session('success') }}
    </div>
  @endif

  <div class="flex gap-2 mb-4 overflow-x-auto">
    @foreach(['Semua' => 'semua', 'Terisi' => 'terisi', 'Kosong' => 'kosong', 'Kotor' => 'kotor'] as $label => $value)
      <a href="{{ route('rooms', ['status' => $value]) }}"
         class="text-[10px] font-semibold px-3 py-1.5 rounded-full whitespace-nowrap
                {{ ($status ?? 'semua') === $value ? 'bg-forest text-white' : 'border border-[#E9E3D4] text-ink-soft' }}">
        {{ $label }}
      </a>
    @endforeach
  </div>

  <div id="room-grid" class="grid grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-2.5 mb-4">
    @foreach($rooms as $room)
      @php
        $tileColor = match($room['status']) {
          'occupied' => 'bg-wine text-white',
          'cleaning' => 'bg-clay text-white',
          default    => 'bg-sage text-white',
        };
      @endphp

      @if($room['status'] === 'cleaning')
        <form method="POST" action="{{ route('rooms.clean', $room['room_number']) }}" data-room="{{ $room['room_number'] }}">
          @csrf
          <button type="submit"
                  class="w-full aspect-square rounded-xl flex flex-col items-center justify-center gap-1 font-mono text-[12px] font-semibold {{ $tileColor }}">
            <span>{{ $room['room_number'] }}</span>
            <span class="text-[7px] font-sans font-normal opacity-80">Tandai bersih</span>
          </button>
        </form>
      @else
        <div data-room="{{ $room['room_number'] }}"
             class="room-tile aspect-square rounded-xl flex flex-col items-center justify-center font-mono text-[12px] font-semibold {{ $tileColor }}">
          {{ $room['room_number'] }}
        </div>
      @endif
    @endforeach
  </div>

  <div class="flex gap-4 text-[9.5px] text-ink-soft">
    <div class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-wine inline-block"></span>Terisi</div>
    <div class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-sage inline-block"></span>Kosong</div>
    <div class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-clay inline-block"></span>Kotor (klik untuk tandai bersih)</div>
  </div>

  <script>
    // Auto-refresh status kamar tiap 8 detik tanpa reload penuh halaman.
    // Kalau ada kamar yang baru berubah status, kita reload saja bagian grid-nya
    // (paling sederhana & aman: reload seluruh halaman kalau ada perubahan).
    (function () {
      let lastSnapshot = null;

      async function poll() {
        try {
          const res = await fetch("{{ route('rooms.data') }}", { headers: { 'Accept': 'application/json' } });
          const data = await res.json();
          const snapshot = JSON.stringify(data.map(r => r.room_number + ':' + r.status));

          if (lastSnapshot !== null && snapshot !== lastSnapshot) {
            window.location.reload();
            return;
          }
          lastSnapshot = snapshot;
        } catch (e) {
          // diamkan saja kalau gagal fetch, coba lagi di siklus berikutnya
        }
      }

      poll();
      setInterval(poll, 8000);
    })();
  </script>

@endsection