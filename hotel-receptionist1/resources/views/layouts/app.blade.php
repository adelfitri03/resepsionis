<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Resepsionis Hotel')</title>

<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          forest: { DEFAULT: '#123329', light: '#1E4A3B' },
          gold:   { DEFAULT: '#C9A66B', dark: '#A8834A' },
          cream:  '#F7F3EA',
          ink:    { DEFAULT: '#20241F', soft: '#6B7268' },
          wine:   '#9C3B32',
          sage:   '#4C7A66',
          clay:   '#8B7355',
        },
        fontFamily: {
          serif: ['Fraunces', 'serif'],
          sans:  ['Inter', 'sans-serif'],
          mono:  ['"IBM Plex Mono"', 'monospace'],
        }
      }
    }
  }
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,600;0,700;1,500&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">

<style>
  body { font-family: 'Inter', sans-serif; }
</style>
</head>
<body class="bg-cream min-h-screen md:flex @yield('frame_bg','')">

  @unless(Request::routeIs('login'))
    @include('receptionist.partials.sidebar-nav')
  @endunless

  <div class="flex-1 min-w-0 relative min-h-screen">

    @hasSection('header')
      @yield('header')
    @endif

    <div class="@yield('content_class', 'px-5 pt-4 pb-24 md:pb-8 lg:px-10 max-w-6xl mx-auto')">
      @yield('content')
    </div>

    @unless(Request::routeIs('login'))
      @include('receptionist.partials.bottom-nav')
    @endunless

  </div>

  @stack('scripts')
</body>
</html>