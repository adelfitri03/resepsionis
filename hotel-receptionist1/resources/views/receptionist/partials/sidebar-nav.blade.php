<div class="hidden md:flex md:flex-col md:w-[220px] md:shrink-0 bg-gradient-to-b from-forest-light to-forest text-white p-6">

  <div class="flex items-center gap-3 mb-10">
    <div class="w-10 h-10 rounded-full border border-gold flex items-center justify-center bg-gold/10">
      <span class="font-serif italic text-gold font-semibold">M</span>
    </div>
    <div class="font-serif font-semibold text-[15px]">Hotel Mingcel</div>
  </div>

  <nav class="flex flex-col gap-1">
    <a href="{{ route('dashboard') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px]
              {{ Request::routeIs('dashboard') ? 'bg-white/10 font-semibold text-gold' : 'text-[#C9D2CA]' }}">
      <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M3 11l9-7 9 7"/><path d="M5 10v9h14v-9"/>
      </svg>
      Beranda
    </a>
    <a href="{{ route('checkin') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px]
              {{ Request::routeIs('checkin') ? 'bg-white/10 font-semibold text-gold' : 'text-[#C9D2CA]' }}">
      <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <rect x="3" y="7" width="14" height="10" rx="2"/><circle cx="17" cy="12" r="1.5"/>
      </svg>
      Check-in
    </a>
    <a href="{{ route('checkout') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px]
              {{ Request::routeIs('checkout') ? 'bg-white/10 font-semibold text-gold' : 'text-[#C9D2CA]' }}">
      <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M4 4h11l5 5v11H4z"/><path d="M9 13l2 2 4-4"/>
      </svg>
      Check-out
    </a>
    <a href="{{ route('rooms') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px]
              {{ Request::routeIs('rooms') ? 'bg-white/10 font-semibold text-gold' : 'text-[#C9D2CA]' }}">
      <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M3 18v-6a2 2 0 012-2h14a2 2 0 012 2v6"/><path d="M3 12V8a2 2 0 012-2h4v4"/><path d="M3 18h18"/>
      </svg>
      Kamar
    </a>
  </nav>

  <form method="POST" action="{{ route('logout') }}" class="mt-auto pt-6">
    @csrf
    <button type="submit" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] text-[#C9D2CA] w-full hover:bg-white/5">
      <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>
      </svg>
      Keluar
    </button>
  </form>
</div>