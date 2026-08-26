@extends('layouts.app')

@section('title', 'Check-in Tamu')

@section('header')
  <div class="bg-gradient-to-br from-forest-light to-forest text-white px-5 lg:px-8 pt-4 pb-[18px] rounded-b-[22px] md:rounded-b-none">
    <div class="flex justify-between text-[11px] text-[#EDE6D6] font-medium mb-3.5 md:hidden">
      @include('receptionist.partials.live-clock')
      <span>●●●&nbsp; Wi-Fi&nbsp; 100%</span>
    </div>
    <h1 class="font-serif text-[20px] lg:text-[24px] font-semibold">Check-in Tamu</h1>
  </div>
@endsection

@section('content')

  @if(session('success'))
    <div class="bg-sage/15 text-sage text-[12px] font-semibold rounded-xl px-4 py-3 mb-4">
      {{ session('success') }}
    </div>
  @endif

  <form method="GET" action="{{ route('checkin') }}" class="relative mb-4">
    <span class="absolute left-3.5 top-3 text-ink-soft">🔍</span>
    <input type="text" name="q" value="{{ request('q') }}"
           placeholder="Cari nama tamu / kode booking"
           class="w-full h-[46px] rounded-xl border-[1.5px] border-[#E9E3D4] bg-white pl-10 pr-4 text-[13px] text-ink focus:outline-none focus:border-gold">
  </form>

  @forelse($reservations as $res)
    <div class="bg-white rounded-2xl p-4 mb-3 shadow-sm border-l-[3px] border-sage">
      <div class="flex justify-between items-start mb-2.5">
        <div>
          <h3 class="font-serif text-[16px] font-semibold text-ink">{{ $res['guest_name'] }}</h3>
          <p class="text-[11px] text-ink-soft mt-0.5">Kode: {{ $res['booking_code'] }} · {{ $res['nights'] }} malam</p>
        </div>
        <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-sage/15 text-sage">TERKONFIRMASI</span>
      </div>

      <div class="flex gap-4 text-[11px] text-ink-soft mb-3">
        <div>Tiba<b class="block font-mono text-[12px] text-ink mt-0.5">{{ $res['arrival'] }}</b></div>
        <div>Berangkat<b class="block font-mono text-[12px] text-ink mt-0.5">{{ $res['departure'] }}</b></div>
        <div>Tamu<b class="block font-mono text-[12px] text-ink mt-0.5">{{ $res['guest_count'] }} orang</b></div>
      </div>

      <form method="POST" action="{{ route('checkin.store') }}" class="flex gap-2">
        @csrf
        <input type="hidden" name="booking_code" value="{{ $res['booking_code'] }}">

        @if(count($availableRooms) > 0)
          <select name="room_number" required
                  class="flex-1 h-11 rounded-xl border-[1.5px] border-[#E9E3D4] bg-cream px-3 text-[12px] text-ink">
            <option value="">Pilih kamar</option>
            @foreach($availableRooms as $room)
              <option value="{{ $room['number'] }}">{{ $room['type'] }} — {{ $room['number'] }}</option>
            @endforeach
          </select>
          <button type="submit"
                  class="px-5 h-11 rounded-xl bg-gradient-to-b from-gold to-gold-dark text-white font-bold text-[11.5px] whitespace-nowrap">
            CHECK-IN
          </button>
        @else
          <div class="flex-1 h-11 rounded-xl border-[1.5px] border-wine/30 bg-wine/5 px-3 flex items-center text-[11px] text-wine">
            Tidak ada kamar kosong saat ini
          </div>
        @endif
      </form>
    </div>
  @empty
    <div class="text-center text-[12px] text-ink-soft py-10">Tidak ada reservasi yang menunggu check-in.</div>
  @endforelse

  <details class="mt-6 bg-white rounded-2xl shadow-sm">
    <summary class="cursor-pointer list-none px-4 py-3.5 text-[13px] font-semibold text-ink">
      + Tambah Reservasi Baru
    </summary>
    <form method="POST" action="{{ route('checkin.create') }}" class="px-4 pb-4 pt-1 flex flex-col gap-3">
      @csrf
      <input type="text" name="guest_name" placeholder="Nama tamu" required
             class="h-11 rounded-xl border-[1.5px] border-[#E9E3D4] px-3 text-[13px]">
      <div class="flex gap-2">
        <input type="text" name="arrival" placeholder="Tiba (mis. 30 Jul)" required
               class="flex-1 h-11 rounded-xl border-[1.5px] border-[#E9E3D4] px-3 text-[12px]">
        <input type="text" name="departure" placeholder="Berangkat (mis. 1 Agu)" required
               class="flex-1 h-11 rounded-xl border-[1.5px] border-[#E9E3D4] px-3 text-[12px]">
      </div>
      <div class="flex gap-2">
        <input type="number" name="guest_count" min="1" placeholder="Jml tamu" required
               class="flex-1 h-11 rounded-xl border-[1.5px] border-[#E9E3D4] px-3 text-[12px]">
        <input type="number" name="nights" min="1" placeholder="Jml malam" required
               class="flex-1 h-11 rounded-xl border-[1.5px] border-[#E9E3D4] px-3 text-[12px]">
      </div>
      <button type="submit" class="h-11 rounded-xl border-[1.5px] border-forest text-forest font-semibold text-[12.5px]">
        SIMPAN RESERVASI BARU
      </button>
    </form>
  </details>

@endsection