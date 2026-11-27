{{-- Shared <head> contents + window.BK bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Agendamento — Serviços & Horários</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors booking/react src/data + stores).
    window.BK = {
        services: @json(\App\Support\BkData::services()),
        professionals: @json(\App\Support\BkData::professionals()),
        appointments: @json(\App\Support\BkData::appointments()),
        clients: @json(\App\Support\BkData::clients()),
        categories: @json(\App\Support\BkData::categories()),
        revenueSeries: @json(\App\Support\BkData::revenueSeries()),
        user: @json(session('user')),
    };
</script>
@stack('head')
