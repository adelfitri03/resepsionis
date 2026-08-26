@extends('layouts.app')

@section('title', 'Login - Resepsionis')

@section('frame_bg')
  bg-gradient-to-b from-forest-light via-forest to-[#0e1c17]
@endsection

@section('content_class', 'min-h-screen w-full flex items-center justify-center px-4 py-10')

@section('content')

  <div class="absolute top-0 left-0 right-0 flex justify-between text-[11px] text-[#EDE6D6] font-medium px-5 pt-4 md:hidden">
    @include('receptionist.partials.live-clock')
    <span>●●●&nbsp; Wi-Fi&nbsp; 100%</span>
  </div>

  <div class="w-full max-w-[420px] flex flex-col items-center">

    <div class="w-[78px] h-[78px] rounded-full border border-gold flex items-center justify-center mb-6 bg-gold/10">
      <span class="font-serif italic font-semibold text-[30px] text-gold">M</span>
    </div>

    <h1 class="font-serif font-bold text-[26px] text-[#FBF8F2] mb-1 text-center">Selamat Datang</h1>
    <p class="text-[12.5px] text-[#B9C2CC] mb-8 text-center">Masuk untuk mengelola tamu &amp; kamar hari ini</p>

    @if(session('error'))
      <div class="bg-wine/15 text-wine text-[11px] font-semibold rounded-xl px-4 py-2.5 mb-4 w-full text-center">
        {{ session('error') }}
      </div>
    @endif

    <div class="w-full bg-cream rounded-[20px] px-[22px] pt-[26px] pb-6 shadow-2xl">

      <form method="POST" action="{{ route('login.attempt') }}">
        @csrf

        <div class="mb-[18px]">
          <label class="block text-[10.5px] font-semibold tracking-wide text-ink-soft uppercase mb-2">ID Karyawan</label>
          <input type="text" name="employee_id" placeholder="Contoh: RCP-0231"
                 class="w-full border-0 border-b-[1.5px] border-[#E4DED0] bg-transparent py-1.5 px-0.5 text-[14.5px] text-ink focus:outline-none focus:border-gold">
          @error('employee_id') <p class="text-wine text-[10px] mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-[18px]">
          <label class="block text-[10.5px] font-semibold tracking-wide text-ink-soft uppercase mb-2">Kata Sandi</label>
          <input type="password" name="password" placeholder="••••••••"
                 class="w-full border-0 border-b-[1.5px] border-[#E4DED0] bg-transparent py-1.5 px-0.5 text-[14.5px] text-ink focus:outline-none focus:border-gold">
          @error('password') <p class="text-wine text-[10px] mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-between items-center mb-[22px] text-[11.5px] text-ink-soft">
          <label class="flex items-center gap-2">
            <input type="checkbox" name="remember" class="w-[15px] h-[15px] rounded border-gold-dark accent-gold-dark">
            Ingat saya
          </label>
          <a href="#" class="text-forest font-semibold underline">Lupa sandi?</a>
        </div>

        <button type="submit"
                class="w-full h-12 rounded-xl bg-gradient-to-b from-gold to-gold-dark text-[#FBF8F2] font-bold text-[13.5px] tracking-wide shadow-lg shadow-gold-dark/30">
          MASUK KE SISTEM &nbsp;→
        </button>
      </form>

      <div class="flex items-center gap-2.5 my-[18px]">
        <div class="flex-1 h-px bg-[#E4DED0]"></div>
        <span class="text-[10px] text-ink-soft tracking-wide">ATAU</span>
        <div class="flex-1 h-px bg-[#E4DED0]"></div>
      </div>

      <a href="{{ route('login.pin') }}"
              class="w-full h-11 rounded-xl border-[1.5px] border-forest text-forest font-semibold text-[12.5px] flex items-center justify-center gap-2">
        🔑 &nbsp;MASUK DENGAN PIN SHIFT
      </a>
    </div>

    <p class="text-[10.5px] text-[#B9C2CC] mt-[22px] text-center tracking-wide">
      Shift <b class="text-gold">{{ $shift }}</b> · Front Desk · Hotel Mingcel
    </p>
  </div>

@endsection