<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAK Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');
        body { 
            margin: 0; 
            font-family: 'Outfit', sans-serif; 
            overflow: hidden; 
            background: linear-gradient(-45deg, #f8fafc, #f1f5f9, #e2e8f0, #f8fafc);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        @media (max-width: 1024px) { body { overflow: auto; } }
        
        .premium-header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
            position: sticky;
            top: 0;
            z-index: 50;
        }
    </style>
</head>
<body>
<div class="light-monitoring-layout" style="height:100vh;display:flex;flex-direction:column;">

    {{-- Header --}}
    <header class="premium-header">
        <div style="display:flex;align-items:center;gap:12px;">
            <img src="{{ asset('images/logo-tmi.png') }}" alt="Logo" style="height:42px;width:42px;object-fit:contain;">
            <div>
                <div style="font-size:16px;font-weight:700;color:#111827;letter-spacing:0.02em;">SIMAK TMI</div>
                <div style="font-size:10px;color:#6B7280;text-transform:uppercase;letter-spacing:0.1em;">PT Tempopress Mining Indonesia</div>
            </div>
        </div>

        {{-- Nav links --}}
        <div style="display:flex;gap:8px;">
            <a href="{{ route('monitoring.dashboard') }}" style="padding:8px 18px;border-radius:12px;font-size:13px;font-weight:700;color:{{ request()->routeIs('monitoring.dashboard') ? '#fff' : '#64748B' }};background:{{ request()->routeIs('monitoring.dashboard') ? 'linear-gradient(135deg, #3B82F6 0%, #2563EB 100%)' : 'transparent' }};box-shadow:{{ request()->routeIs('monitoring.dashboard') ? '0 4px 15px rgba(37,99,235,0.3)' : 'none' }};transition:all 0.3s ease;">Dashboard</a>
            <a href="{{ route('monitoring.gate') }}" style="padding:8px 18px;border-radius:12px;font-size:13px;font-weight:600;color:#64748B;transition:all 0.3s ease;" onmouseover="this.style.color='#1E293B';this.style.background='rgba(0,0,0,0.04)'" onmouseout="this.style.color='#64748B';this.style.background='transparent'">Gate</a>
            <a href="{{ route('monitoring.visitor') }}" style="padding:8px 18px;border-radius:12px;font-size:13px;font-weight:600;color:#64748B;transition:all 0.3s ease;" onmouseover="this.style.color='#1E293B';this.style.background='rgba(0,0,0,0.04)'" onmouseout="this.style.color='#64748B';this.style.background='transparent'">Visitor</a>
        </div>

        {{-- Clock --}}
        <div style="text-align:right;">
            <div id="mon-clock-time" style="font-size:24px;font-weight:800;color:#111827;font-variant-numeric:tabular-nums;line-height:1;">00:00:00</div>
            <div id="mon-clock-date" style="font-size:11px;color:#6B7280;text-transform:uppercase;letter-spacing:0.1em;margin-top:2px;"></div>
        </div>
    </header>

    {{-- Content --}}
    <div style="flex:1;overflow-y:auto;padding:24px 32px;">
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
