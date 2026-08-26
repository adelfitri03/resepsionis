<div class="md:hidden absolute bottom-0 left-0 right-0 h-[74px] bg-white border-t border-[#E9E3D4] flex items-center pb-1.5">

  <a href="{{ route('dashboard') }}"
     class="flex-1 flex flex-col items-center gap-1 {{ Request::routeIs('dashboard') ? 'text-gold-dark font-bold' : 'text-ink-soft' }}">
    <svg class="w-[21px] h-[21px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
      <path d="M3 11l9-7 9 7"/><path d="M5 10v9h14v-9"/>
    </svg>
    <span class="text-[9.5px]">Beranda</span>
  </a>

  <a href="{{ route('checkin') }}"
     class="flex-1 flex flex-col items-center gap-1 {{ Request::routeIs('checkin') ? 'text-gold-dark font-bold' : 'text-ink-soft' }}">
    <svg class="w-[21px] h-[21px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
      <rect x="3" y="7" width="14" height="10" rx="2"/><circle cx="17" cy="12" r="1.5"/>
    </svg>
    <span class="text-[9.5px]">Check-in</span>
  </a>

  <a href="{{ route('checkout') }}"
     class="flex-1 flex flex-col items-center gap-1 {{ Request::routeIs('checkout') ? 'text-gold-dark font-bold' : 'text-ink-soft' }}">
    <svg class="w-[21px] h-[21px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
      <path d="M4 4h11l5 5v11H4z"/><path d="M9 13l2 2 4-4"/>
    </svg>
    <span class="text-[9.5px]">Check-out</span>
  </a>

  <a href="{{ route('rooms') }}"
     class="flex-1 flex flex-col items-center gap-1 {{ Request::routeIs('rooms') ? 'text-gold-dark font-bold' : 'text-ink-soft' }}">
    <svg class="w-[21px] h-[21px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
      <path d="M3 18v-6a2 2 0 012-2h14a2 2 0 012 2v6"/><path d="M3 12V8a2 2 0 012-2h4v4"/><path d="M3 18h18"/>
    </svg>
    <span class="text-[9.5px]">Kamar</span>
  </a>

  <form method="POST" action="{{ route('logout') }}" class="flex-1">
    @csrf
    <button type="submit" class="w-full flex flex-col items-center gap-1 text-ink-soft">
      <svg class="w-[21px] h-[21px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>
      </svg>
      <span class="text-[9.5px]">Keluar</span>
    </button>
  </form>

</div>