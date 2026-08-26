@extends('layouts.app')

@section('title', 'Check-out Tamu')

@section('header')
  <div class="bg-gradient-to-br from-forest-light to-forest text-white px-5 lg:px-8 pt-4 pb-[18px] rounded-b-[22px] md:rounded-b-none">
    <div class="flex justify-between text-[11px] text-[#EDE6D6] font-medium mb-3.5 md:hidden">
      @include('receptionist.partials.live-clock')
      <span>●●●&nbsp; Wi-Fi&nbsp; 100%</span>
    </div>
    <h1 class="font-serif text-[20px] lg:text-[24px] font-semibold">Check-out Tamu</h1>
  </div>
@endsection

@section('content')

  @if(session('success'))
    <div class="bg-sage/15 text-sage text-[12px] font-semibold rounded-xl px-4 py-3 mb-4">
      {{ session('success') }}
    </div>
  @endif

  <form method="GET" action="{{ route('checkout') }}" class="relative mb-4">
    <span class="absolute left-3.5 top-3 text-ink-soft">🔍</span>
    <input type="text" name="q" value="{{ request('q') }}"
           placeholder="Cari tamu / nomor kamar"
           class="w-full h-[46px] rounded-xl border-[1.5px] border-[#E9E3D4] bg-white pl-10 pr-4 text-[13px] text-ink focus:outline-none focus:border-gold">
  </form>

  @forelse($checkedIn as $guest)
    <div class="bg-white rounded-2xl p-4 mb-3 shadow-sm">
      <div class="bg-gradient-to-br from-forest-light to-forest rounded-xl p-3.5 mb-3 text-white">
        <div class="flex justify-between items-start">
          <div>
            <h3 class="font-serif text-[15px] font-semibold">{{ $guest['guest_name'] }}</h3>
            <p class="text-[11px] text-[#C9D2CA] mt-0.5">Kamar {{ $guest['room'] }} · {{ $guest['nights'] }} malam</p>
          </div>
          <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-gold/25 text-gold">CHECKED-IN</span>
        </div>
      </div>

      <div class="flex justify-between text-[11.5px] text-ink-soft mb-2">
        <span>Tarif Kamar {{ $guest['room_type'] }} ({{ $guest['nights'] }} malam)</span>
        <span class="font-mono text-ink">Rp {{ number_format($guest['bill_base'], 0, ',', '.') }}</span>
      </div>

      @if($guest['extra_guests'] > 0)
        <div class="flex justify-between text-[11.5px] text-ink-soft mb-2">
          <span>Biaya tamu tambahan ({{ $guest['extra_guests'] }} orang × {{ $guest['nights'] }} malam)</span>
          <span class="font-mono text-ink">Rp {{ number_format($guest['bill_extra'], 0, ',', '.') }}</span>
        </div>
      @endif

      <div class="border-t border-[#E9E3D4] mt-2 pt-2 flex justify-between items-center mb-3">
        <span class="text-[12px] font-bold text-ink">Total</span>
        <span class="font-mono text-[15px] font-bold text-forest">Rp {{ number_format($guest['bill_total'], 0, ',', '.') }}</span>
      </div>

      <form method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <input type="hidden" name="booking_code" value="{{ $guest['booking_code'] }}">
        <input type="hidden" name="room_number" value="{{ $guest['room'] }}">
        <button type="submit"
                class="w-full h-11 rounded-xl bg-gradient-to-b from-gold to-gold-dark text-white font-bold text-[12px] tracking-wide">
          PROSES CHECK-OUT &amp; CETAK STRUK
        </button>
      </form>
    </div>
  @empty
    <div class="text-center text-[12px] text-ink-soft py-10">Tidak ada tamu yang perlu check-out.</div>
  @endforelse

@endsection