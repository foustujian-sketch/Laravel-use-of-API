<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SalesVision-B | Command Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); }
        .cyber-border { border: 1px solid rgba(56, 189, 248, 0.2); }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-200 min-h-screen">

    <aside class="fixed left-0 top-0 h-full w-64 bg-[#1e293b] border-r border-slate-800 p-6 hidden lg:flex flex-col">
        <h1 class="text-2xl font-bold text-sky-400 mb-10 flex items-center gap-2">
            <div class="w-8 h-8 bg-sky-500 rounded-lg flex items-center justify-center text-[#0f172a]">S</div>
            SalesVision-B
        </h1>
        
        <div class="mb-8 p-4 bg-[#0f172a] rounded-lg border border-slate-700">
            <p class="text-sm text-slate-400">Logged in as:</p>
            <p class="font-bold text-sky-400">{{ Auth::user()->name }}</p>
            <div class="inline-block px-2 py-1 mt-2 text-xs font-semibold bg-slate-700 text-slate-300 rounded">
                {{ Auth::user()->role }}
            </div>
        </div>

        <nav class="space-y-2 flex-1">
            <a href="#" class="flex items-center gap-3 p-3 bg-sky-500/10 text-sky-400 rounded-lg font-semibold transition">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                <span>Dashboard</span>
            </a>
            
            <a href="#" class="flex items-center gap-3 p-3 hover:bg-slate-700/50 rounded-lg transition text-slate-300 hover:text-sky-400">
                <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                <span>Analytics</span>
            </a>
            
            <a href="/inventory" class="flex items-center gap-3 p-3 hover:bg-slate-700/50 rounded-lg transition text-slate-300 hover:text-sky-400">
                <i data-lucide="boxes" class="w-5 h-5"></i>
                <span>Inventory</span>
            </a>

            @if(Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Data Analyst')
                <a href="#" class="flex items-center gap-3 p-3 hover:bg-amber-500/10 rounded-lg transition text-amber-500/80 hover:text-amber-400">
                    <i data-lucide="terminal" class="w-5 h-5"></i>
                    <span class="font-bold">SQL Explorer</span>
                </a>
            @endif
        </nav>

        <div class="mt-auto border-t border-slate-800 pt-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full text-left p-3 hover:bg-rose-500/10 text-rose-400 rounded-lg transition font-semibold">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="lg:ml-64 p-8">
        
        <header class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-sm uppercase tracking-widest text-slate-500 font-semibold">Enterprise Data Warehouse</h2>
                <h1 class="text-3xl font-bold">Market Intelligence Pulse</h1>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <div class="flex items-center gap-2 px-3 py-1 bg-emerald-500/10 text-emerald-400 rounded-full border border-emerald-500/20">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                    Live Database Connected
                </div>
            </div>
        </header>

        @if(Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Executive')
        <section class="mb-8 relative overflow-hidden bg-gradient-to-r from-sky-900/20 to-transparent p-8 rounded-2xl border cyber-border">
            <div class="relative z-10">
                <h3 class="text-sky-400 font-bold mb-2 flex items-center gap-2">
                    <i data-lucide="brain-circuit" class="w-5 h-5"></i>
                    AI DECISION SUPPORT RECOMMENDATION
                </h3>
                <p class="text-xl text-slate-300 max-w-3xl leading-relaxed italic">
                    "{{ $dssAlert }}"
                </p>
            </div>
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-sky-500/10 rounded-full blur-3xl"></div>
        </section>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-[#1e293b]/80 backdrop-blur-md rounded-xl border border-slate-700 border-l-4 border-l-sky-500 p-6 shadow-lg flex justify-between items-center">
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider font-bold mb-2">Total Analyzed Orders</p>
                    <h2 class="text-4xl font-bold text-slate-100">{{ number_format($totalOrders) }}</h2>
                </div>
                <div class="text-sky-500 opacity-80"><i data-lucide="database" class="w-10 h-10"></i></div>
            </div>

            <div class="bg-[#1e293b]/80 backdrop-blur-md rounded-xl border border-slate-700 border-l-4 border-l-amber-500 p-6 shadow-lg flex justify-between items-center">
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider font-bold mb-2">Current Peak Hour</p>
                    <h2 class="text-4xl font-bold text-slate-100">
                        {{ $peakHour }} <span class="text-xl text-slate-500 font-medium ml-1">WIB</span>
                    </h2>
                </div>
                <div class="text-amber-500 opacity-80"><i data-lucide="clock" class="w-10 h-10"></i></div>
            </div>

            <div class="bg-[#1e293b]/80 backdrop-blur-md rounded-xl border border-slate-700 border-l-4 border-l-emerald-500 p-6 shadow-lg flex justify-between items-center">
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider font-bold mb-2">Top Dept (Volume)</p>
                    <h2 class="text-4xl font-bold text-slate-100">{{ $topDept }}</h2>
                </div>
                <div class="text-emerald-500 opacity-80"><i data-lucide="shopping-basket" class="w-10 h-10"></i></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 glass p-6 rounded-xl cyber-border">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-lg text-slate-200">Hourly Transaction Trends</h3>
                    <select id="dayFilter" class="bg-[#0f172a] border border-slate-700 text-sm rounded px-3 py-1.5 outline-none text-slate-300 focus:border-sky-500 cursor-pointer transition">
                        <option value="all">All Days</option>
                        <option value="weekday">Weekdays Only</option>
                        <option value="weekend">Weekends Only</option>
                    </select>
                </div>
                <div class="h-64"><canvas id="trendChart"></canvas></div>
            </div>
            
            <div class="glass p-6 rounded-xl cyber-border text-slate-200">
                <h3 class="font-bold text-lg mb-4">Top Departments</h3>
                <div class="h-64"><canvas id="deptChart"></canvas></div>
            </div>
        </div>

    </main>

    <script>
        lucide.createIcons();

        let trendChartInstance = null;
        let deptChartInstance = null;

        function initCharts() {
            const trendLabels = @json($trendLabels);
            const trendValues = @json($trendValues);
            const deptLabels = @json($deptLabels);
            const deptValues = @json($deptValues);

            const ctxTrend = document.getElementById('trendChart').getContext('2d');
            trendChartInstance = new Chart(ctxTrend, {
                type: 'line',
                data: { 
                    labels: trendLabels, 
                    datasets: [{ 
                        label: 'Total Orders', 
                        data: trendValues, 
                        borderColor: '#38bdf8', 
                        backgroundColor: 'rgba(56, 189, 248, 0.1)', 
                        fill: true, tension: 0.4, pointRadius: 2
                    }] 
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false, 
                    plugins: { legend: { display: false } }, 
                    scales: { 
                        y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94a3b8' } }, 
                        x: { grid: { display: false }, ticks: { color: '#94a3b8' } } 
                    } 
                }
            });

            const ctxDept = document.getElementById('deptChart').getContext('2d');
            deptChartInstance = new Chart(ctxDept, {
                type: 'doughnut',
                data: { 
                    labels: deptLabels, 
                    datasets: [{ 
                        data: deptValues, 
                        backgroundColor: ['#38bdf8', '#0ea5e9', '#0284c7', '#0369a1', '#075985'], 
                        borderWidth: 0
                    }] 
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false, 
                    plugins: { 
                        legend: { position: 'bottom', labels: { color: '#94a3b8', padding: 20 } } 
                    }, 
                    cutout: '75%' 
                }
            });
        }

        async function updateChartData(filterValue) {
            try {
                const response = await fetch(`/api/chart-data?filter=${filterValue}`);
                const newData = await response.json();
                
                trendChartInstance.data.labels = newData.trendLabels;
                trendChartInstance.data.datasets[0].data = newData.trendValues;
                trendChartInstance.update();

                deptChartInstance.data.labels = newData.deptLabels;
                deptChartInstance.data.datasets[0].data = newData.deptValues;
                deptChartInstance.update();
            } catch (error) {
                console.error("Gagal mengambil data analitik:", error);
            }
        }

        window.addEventListener('DOMContentLoaded', () => {
            initCharts();
            document.getElementById('dayFilter').addEventListener('change', (e) => {
                updateChartData(e.target.value);
            });
        });
    </script>
</body>
</html>