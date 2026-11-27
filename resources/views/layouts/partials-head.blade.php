{{-- Shared <head> contents + window.GY bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Academia — Gestão & Treinos</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors gym/react src/data + stores).
    window.GY = {
        modalities: @json(\App\Support\GyData::modalities()),
        plans: @json(\App\Support\GyData::plans()),
        instructors: @json(\App\Support\GyData::instructors()),
        classes: @json(\App\Support\GyData::classes()),
        workouts: @json(\App\Support\GyData::workouts()),
        students: @json(\App\Support\GyData::students()),
        checkins: @json(\App\Support\GyData::checkins()),
        payments: @json(\App\Support\GyData::payments()),
        periodSeries: @json(\App\Support\GyData::periodSeries()),
        notifications: @json(\App\Support\GyData::dashboardNotifications()),
        user: @json(session('user')),
    };
</script>
@stack('head')
