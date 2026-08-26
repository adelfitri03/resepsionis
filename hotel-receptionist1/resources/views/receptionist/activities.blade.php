@extends('layouts.app')

@section('title', 'Semua Aktivitas')

@section('header')
  <div class="bg-gradient-to-br from-forest-light to-forest text-white px-5 lg:px-8 pt-4 pb-[18px] rounded-b-[22px] md:rounded-b-none">
    <div class="flex justify-between text-[11px] text-[#EDE6D6] font-medium mb-3.5 md:hidden">
@include('receptionist.partials.live-clock')    </div>
    <div class="flex items-center gap-3">
      <a href="{{ route('dashboard') }}" class="text-white/80 text-[18px]">←</a>
      <h1 class="font-serif text-[20px] lg:text-[24px] font-semibold">Semua Aktivitas</h1>
    </div>
  </div>
@endsection

@section('content')

  <div class="grid lg:grid-cols-2 gap-2 mt-2">
    @forelse($activities as $activity)
      <div class="bg-white rounded-xl px-3 py-2.5 flex items-center gap-2.5 shadow-sm">
        <div class="w-[34px] h-[34px] rounded-[9px] flex items-center justify-center text-[15px] shrink-0
                    {{ $activity['type'] === 'in' ? 'bg-sage/15' : 'bg-wine/15' }}">
          {{ $activity['type'] === 'in' ? '🔑' : '🧾' }}
        </div>
        <div class="min-w-0">
          <b class="text-[12px] text-ink block mb-0.5 truncate">{{ $activity['guest'] }} · Kamar {{ $activity['room'] }}</b>
          <span class="text-[10.5px] text-ink-soft">{{ $activity['description'] }}</span>
        </div>
        <div class="font-mono text-[10px] text-ink-soft ml-auto shrink-0">{{ $activity['time'] }}</div>
      </div>
    @empty
      <div class="bg-white rounded-xl px-3 py-8 text-center text-[12px] text-ink-soft shadow-sm col-span-2">
        Belum ada aktivitas check-in/check-out.
      </div>
    @endforelse
  </div>

@endsection