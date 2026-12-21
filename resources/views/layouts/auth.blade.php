<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Autentikasi') — KSR PMI Unit USM</title>

  {{-- Tailwind CDN --}}
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'success':                    '#146C2E',
            'on-success':                 '#FFFFFF',
            'success-container':          '#E6F4EA',
            'on-success-container':       '#0D4A1F',
            'warning':                    '#8C5000',
            'on-warning':                 '#FFFFFF',
            'warning-container':          '#FFF3DC',
            'on-warning-container':       '#5C3300',
            'info':                       '#005468',
            'on-info':                    '#FFFFFF',
            'info-container':             '#DDF5FF',
            'on-info-container':          '#003543',
            'light-primary':              '#B91C1C',
            'light-on-primary':           '#FFFFFF',
            'light-primary-container':    '#991B1B',
            'light-on-primary-container': '#FFFFFF',
            'light-secondary':            '#DC2626',
            'light-on-secondary':         '#FFFFFF',
            'light-secondary-container':  '#FEE2E2',
            'light-on-secondary-container':'#7F1D1D',
            'light-error':                '#DC2626',
            'light-on-error':             '#FFFFFF',
            'light-error-container':      '#FEE2E2',
            'light-on-error-container':   '#991B1B',
            'light-surface':                   '#F4F5F7',
            'light-surface-container-lowest':  '#FFFFFF',
            'light-surface-container-low':     '#F8FAFC',
            'light-surface-container':         '#F1F5F9',
            'light-surface-container-high':    '#E2E8F0',
            'light-on-surface':           '#0F172A',
            'light-on-surface-variant':   '#475569',
            'light-outline':              '#64748B',
            'light-outline-variant':      '#E2E8F0',
          },
          borderRadius: {
            'sm':      '2px',
            'DEFAULT': '4px',
            'md':      '6px',
            'lg':      '8px',
            'xl':      '12px',
            'full':    '9999px',
          },
          fontFamily: {
            'display':  ['"Poppins"', 'sans-serif'],
            'headline': ['"Poppins"', 'sans-serif'],
            'title':    ['"Lato"', 'sans-serif'],
            'body':     ['"Lato"', 'sans-serif'],
            'label':    ['"Lato"', 'sans-serif'],
            'mono':     ['"Spline Sans Mono"', 'monospace'],
          },
          fontSize: {
            'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
            'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '0px',     fontWeight: '600' }],
            'headline-sm': ['20px', { lineHeight: '28px', letterSpacing: '0px',     fontWeight: '600' }],
            'title-lg':    ['18px', { lineHeight: '26px', letterSpacing: '0px',     fontWeight: '600' }],
            'body-lg':     ['16px', { lineHeight: '24px', letterSpacing: '0px',     fontWeight: '400' }],
            'body-md':     ['14px', { lineHeight: '21px', letterSpacing: '0px',     fontWeight: '400' }],
            'body-sm':     ['12px', { lineHeight: '18px', letterSpacing: '0.1px',   fontWeight: '400' }],
            'label-lg':    ['14px', { lineHeight: '20px', letterSpacing: '0.1px',   fontWeight: '700' }],
            'label-md':    ['12px', { lineHeight: '16px', letterSpacing: '0.2px',   fontWeight: '700' }],
            'mono-md':     ['13px', { lineHeight: '20px', letterSpacing: '0px',     fontWeight: '500' }],
          },
          transitionDuration: {
            'state-change': '120ms',
          },
          transitionTimingFunction: {
            'state-change': 'ease-out',
          },
        },
      },
    };
  </script>

  {{-- Google Fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@500;600;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">

  {{-- Material Symbols --}}
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

  {{-- Auth-specific CSS --}}
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

  @stack('styles')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">

  @yield('content')

  @stack('scripts')
</body>
</html>
