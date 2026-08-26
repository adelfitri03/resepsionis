@extends('layouts.app')

@section('title', 'Dashboard - Resepsionis')

@section('header')
  <div class="bg-gradient-to-br from-forest-light to-forest text-white px-[22px] pt-4 pb-5 rounded-b-[22px]">
    <div class="flex justify-between text-[11px] text-[#EDE6D6] font-medium mb-3.5">
@include('receptionist.partials.live-clock')    </div>
    <div class="flex items-center justify-between">
      <div>
        <small class="text-[11px] text-[#B9C2CC] tracking-wide">SELAMAT PAGI</small>
        <h1 class="font-serif text-[20px] font-semibold mt-0.5">{{ $staffName }}</h1>
      </div>
      <div class="w-[42px] h-[42px] rounded-full border border-gold bg-gold/15 flex items-center justify-center font-serif italic text-gold font-semibold text-[16px]">
        {{ $staffInitials }}
      </div>
    </div>
  </div>
@endsection

@section('content')

  <div class="flex gap-3 mb-[18px]">
    <div class="flex-1 bg-white rounded-[14px] p-3.5 shadow-sm border-l-[3px] border-sage">
      <div class="font-mono text-[22px] font-semibold text-forest">{{ $stats['checkins_today'] }}</div>
      <div class="text-[10.5px] text-ink-soft mt-1">Check-in hari ini</div>
    </div>
    <div class="flex-1 bg-white rounded-[14px] p-3.5 shadow-sm border-l-[3px] border-wine">
      <div class="font-mono text-[22px] font-semibold text-forest">{{ $stats['checkouts_today'] }}</div>
      <div class="text-[10.5px] text-ink-soft mt-1">Check-out hari ini</div>
    </div>
  </div>

  <div class="flex justify-between items-center mb-2.5">
    <h2 class="text-[13.5px] font-bold text-ink">Status Kamar</h2>
    <a href="{{ route('rooms') }}" class="text-[11px] text-gold-dark font-semibold">Lihat semua →</a>
  </div>
  <div class="bg-white rounded-[14px] p-3.5 mb-[18px] shadow-sm">
    <div class="flex h-2.5 rounded-md overflow-hidden mb-2">
      <div class="bg-wine" style="width: {{ $roomOverview['occupied_pct'] }}%"></div>
      <div class="bg-gold" style="width: {{ $roomOverview['cleaning_pct'] }}%"></div>
      <div class="bg-sage" style="width: {{ $roomOverview['available_pct'] }}%"></div>
    </div>
    <div class="flex justify-between text-[9.5px] text-ink-soft">
      <span>{{ $roomOverview['occupied_pct'] }}% Terisi</span>
      <span>{{ $roomOverview['cleaning_pct'] }}% Kotor</span>
      <span>{{ $roomOverview['available_pct'] }}% Kosong</span>
    </div>
  </div>

  <div class="flex justify-between items-center mb-2.5">
    <h2 class="text-[13.5px] font-bold text-ink">Aktivitas Terbaru</h2>
    <a href="{{ route('activities') }}" class="text-[11px] text-gold-dark font-semibold">Lihat semua →</a>
  </div>

  @foreach($recentActivities as $activity)
    <div class="bg-white rounded-xl px-3 py-2.5 flex items-center gap-2.5 mb-2 shadow-sm">
      <div class="w-[34px] h-[34px] rounded-[9px] flex items-center justify-center text-[15px] shrink-0
                  {{ $activity['type'] === 'in' ? 'bg-sage/15' : 'bg-wine/15' }}">
        {{ $activity['type'] === 'in' ? '🔑' : '🧾' }}
      </div>
      <div>
        <b class="text-[12px] text-ink block mb-0.5">{{ $activity['guest'] }} · Kamar {{ $activity['room'] }}</b>
        <span class="text-[10.5px] text-ink-soft">{{ $activity['description'] }}</span>
      </div>
      <div class="font-mono text-[10px] text-ink-soft ml-auto">{{ $activity['time'] }}</div>
    </div>
  @endforeach

@endsection