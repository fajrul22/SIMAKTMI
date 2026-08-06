<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAK Monitoring Center</title>
    <meta name="description" content="SIMAK Monitoring Center – Real-time Dashboard">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { overflow: hidden; }
        @media (max-width: 1024px) { body { overflow: auto; } }
    </style>
</head>
<body>
<div class="monitoring-layout" style="height:100vh;display:flex;flex-direction:column;">

    {{-- Header --}}
    <header class="monitoring-header">
        <div class="monitoring-brand" style="display:flex;align-items:center;gap:12px;">
            <img src="{{ asset('images/logo-tmi.png') }}" alt="Logo TMI" style="height:42px;width:42px;object-fit:contain;background:#fff;padding:4px;border-radius:10px;box-shadow:0 0 15px rgba(255,255,255,0.1);">
            <div>
                <div class="brand-title" style="font-weight:800;color:#F8FAFC;letter-spacing:0.05em;">SIMAK TMI</div>
                <div class="brand-sub" style="font-size:9px;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;">PT Tempopress Mining Indonesia</div>
            </div>
        </div>

        {{-- Nav links --}}
        <div style="display:flex;gap:4px;">
            <a href="{{ route('monitoring.dashboard') }}" style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:500;color:{{ request()->routeIs('monitoring.dashboard') ? '#fff' : '#94A3B8' }};background:{{ request()->routeIs('monitoring.dashboard') ? '#2563EB' : 'transparent' }};transition:all 0.2s;">Dashboard</a>
            <a href="{{ route('monitoring.gate') }}" style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:500;color:{{ request()->routeIs('monitoring.gate') ? '#fff' : '#94A3B8' }};background:{{ request()->routeIs('monitoring.gate') ? '#2563EB' : 'transparent' }};transition:all 0.2s;">Gate</a>
            <a href="{{ route('monitoring.visitor') }}" style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:500;color:{{ request()->routeIs('monitoring.visitor') ? '#fff' : '#94A3B8' }};background:{{ request()->routeIs('monitoring.visitor') ? '#2563EB' : 'transparent' }};transition:all 0.2s;">Visitor</a>
        </div>

        {{-- Clock --}}
        <div class="monitoring-clock">
            <div class="clock-time" id="mon-clock-time">00:00:00</div>
            <div class="clock-date" id="mon-clock-date"></div>
        </div>
    </header>

    {{-- Content --}}
    <div class="monitoring-content" style="flex:1;overflow-y:auto;">
        @yield('content')
    </div>

</div>

<script>
// Real-time clock
function updateMonClock() {
    const now = new Date();
    const timeEl = document.getElementById('mon-clock-time');
    const dateEl = document.getElementById('mon-clock-date');
    if (timeEl) timeEl.textContent = now.toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit',second:'2-digit'});
    if (dateEl) dateEl.textContent = now.toLocaleDateString('id-ID', {weekday:'long',year:'numeric',month:'long',day:'numeric'});
}
updateMonClock();
setInterval(updateMonClock, 1000);

// Auto-refresh stats every 30 seconds
let refreshInterval;
function startAutoRefresh() {
    refreshInterval = setInterval(() => {
        if (typeof refreshStats === 'function') refreshStats();
    }, 30000);
}
startAutoRefresh();
</script>
@stack('scripts')
</body>
</html>
