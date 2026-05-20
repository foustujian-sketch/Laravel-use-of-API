<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SalesVision-B | Analytics Engine</title>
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

    <aside class="fixed left-0 top-0 h-full w-64 bg-[#1e293b] border-r border-slate-800 p-6 hidden lg:flex flex-col z-50">
        <h1 class="text-2xl font-bold text-sky-400 mb-10 flex items-center gap-2">
            <div class="w-8 h-8 bg-sky-500 rounded-lg flex items-center justify-center text-[#0f172a]">S</div>
            SalesVision-B
        </h1>
        
        <div class="mb-8 p-4 bg-[#0f172a] rounded-lg border border-slate-700">
            <p class="text-sm text-slate-400">Logged in as:</p>
            <p class="font-bold text-sky-400">{{ Auth::user()->name ?? 'Admin' }}</p>
            <div class="inline-block px-2 py-1 mt-2 text-xs font-semibold bg-slate-700 text-slate-300 rounded">
                {{ Auth::user()->role ?? 'Executive' }}
            </div>
        </div>

        <nav class="space-y-2 flex-1">
            <a href="{{ url('/') }}" class="flex items-center gap-3 p-3 rounded-lg transition {{ request()->is('/') ? 'bg-sky-500/10 text-sky-400 font-semibold' : 'text-slate-300 hover:bg-slate-700/50 hover:text-sky-400' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                <span>Dashboard</span>
            </a>
            
            <a href="{{ url('/analytics') }}" class="flex items-center gap-3 p-3 rounded-lg transition {{ request()->is('analytics') ? 'bg-sky-500/10 text-sky-400 font-semibold' : 'text-slate-300 hover:bg-slate-700/50 hover:text-sky-400' }}">
                <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                <span>Analytics</span>
            </a>
            
            <a href="{{ url('/inventory') }}" class="flex items-center gap-3 p-3 rounded-lg transition {{ request()->is('inventory') ? 'bg-sky-500/10 text-sky-400 font-semibold' : 'text-slate-300 hover:bg-slate-700/50 hover:text-sky-400' }}">
                <i data-lucide="boxes" class="w-5 h-5"></i>
                <span>Inventory</span>
            </a>
        </nav>

        <div class="mt-auto border-t border-slate-800 pt-4">
            <form action="{{ route('logout') ?? '#' }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full text-left p-3 hover:bg-rose-500/10 text-rose-400 rounded-lg transition font-semibold">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="lg:ml-64 p-8 relative">
        
        <header class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-sm uppercase tracking-widest text-slate-500 font-semibold">Deep Dive Metrics</h2>
                <h1 class="text-3xl font-bold">Analytics Engine</h1>
            </div>
            <button class="flex items-center gap-2 px-4 py-2 bg-[#1e293b] border border-slate-700 hover:border-sky-500 text-slate-300 rounded-lg transition">
                <i data-lucide="download" class="w-4 h-4"></i>
                Export Report
            </button>
        </header>

        <div class="glass p-6 rounded-xl border border-amber-500/30 relative overflow-hidden bg-gradient-to-br from-amber-900/20 to-transparent mb-8">
            <div class="absolute top-0 right-0 -mr-10 -mt-10 w-32 h-32 bg-amber-500/10 rounded-full blur-2xl"></div>
            
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div>
                    <p class="text-sm text-amber-400 font-semibold flex items-center gap-2 mb-1">
                        <i data-lucide="calendar-days" class="w-4 h-4"></i> API: US Market Context
                    </p>
                    <h3 class="text-2xl font-bold text-white mt-1" id="holidayName">Fetching Data...</h3>
                </div>
                
                <div class="flex items-center gap-3 relative z-10">
                    <input type="date" id="holidayDatePicker" value="2026-12-25" 
                           class="bg-[#0f172a] border border-amber-500/50 text-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-amber-400 transition cursor-pointer">
                    <div class="p-3 bg-amber-500/20 text-amber-400 rounded-lg">
                        <i data-lucide="gift" class="w-6 h-6"></i>
                    </div>
                </div>
            </div>
            <p class="text-sm text-slate-300 relative z-10" id="holidayConclusion">Menyelaraskan kalender dari Abstract API dan Database Lokal...</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="glass p-6 rounded-xl cyber-border">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-sm text-slate-400 font-semibold">Global Reorder Rate</p>
                        <h3 class="text-2xl font-bold text-white mt-1">58.4%</h3>
                    </div>
                    <div class="p-2 bg-emerald-500/10 text-emerald-400 rounded-lg">
                        <i data-lucide="trending-up" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-xs text-emerald-400">+2.1% from last month</p>
            </div>

            <div class="glass p-6 rounded-xl cyber-border">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-sm text-slate-400 font-semibold">Avg. Basket Size</p>
                        <h3 class="text-2xl font-bold text-white mt-1">10.2 Items</h3>
                    </div>
                    <div class="p-2 bg-sky-500/10 text-sky-400 rounded-lg">
                        <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-xs text-slate-500">Stable across all days</p>
            </div>

            <div class="glass p-6 rounded-xl cyber-border">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-sm text-slate-400 font-semibold">Unique Customers</p>
                        <h3 class="text-2xl font-bold text-white mt-1">206,209</h3>
                    </div>
                    <div class="p-2 bg-purple-500/10 text-purple-400 rounded-lg">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-xs text-emerald-400">+1,204 new this week</p>
            </div>

            <div class="glass p-6 rounded-xl cyber-border">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-sm text-slate-400 font-semibold">System Latency</p>
                        <h3 class="text-2xl font-bold text-white mt-1">0.42s</h3>
                    </div>
                    <div class="p-2 bg-rose-500/10 text-rose-400 rounded-lg">
                        <i data-lucide="activity" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-xs text-slate-500">Query on 1M Rows</p>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-8">
            <div class="glass p-6 rounded-xl cyber-border">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-lg text-slate-200">Reorder Rate by Department</h3>
                    <i data-lucide="bar-chart" class="text-slate-400 w-5 h-5"></i>
                </div>
                <div class="h-72">
                    <canvas id="reorderChart"></canvas>
                </div>
            </div>

            <div class="glass p-6 rounded-xl cyber-border">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-lg text-slate-200">Order Volume Heatmap (Trend)</h3>
                    <i data-lucide="line-chart" class="text-slate-400 w-5 h-5"></i>
                </div>
                <div class="h-72">
                    <canvas id="volumeChart"></canvas>
                </div>
            </div>
        </div>
    </main>

    <script>
        // 1. Fungsi penarik API Holiday Sales dengan Parameter Tanggal Dinamis
        async function fetchHolidayInsight(selectedDate) {
            // Tampilkan status loading saat API bekerja
            document.getElementById('holidayName').innerText = 'Checking API...';
            document.getElementById('holidayConclusion').innerText = 'Mengambil data dari server...';

            try {
                // Memasukkan tanggal dari kalender ke dalam URL API
                const response = await fetch(`/api/holiday-sales?date=${selectedDate}`);
                const data = await response.json();

                if (data.status === 'success') {
                    document.getElementById('holidayName').innerText = data.holiday_name;
                    document.getElementById('holidayConclusion').innerText = data.conclusion;
                } else {
                    document.getElementById('holidayName').innerText = 'Normal Day';
                    document.getElementById('holidayConclusion').innerText = data.message || 'Tidak ada libur nasional terdeteksi.';
                }
            } catch (error) {
                document.getElementById('holidayName').innerText = 'API Offline';
                document.getElementById('holidayConclusion').innerText = 'Gagal terhubung ke API eksternal.';
                console.error("Holiday API Error: ", error);
            }
        }

        // 2. Jalankan semua fungsi saat halaman dimuat
        document.addEventListener('DOMContentLoaded', () => {
            // Render UI Icons
            lucide.createIcons();
            
            // Ambil elemen kalender dari HTML
            const datePicker = document.getElementById('holidayDatePicker');
            
            // Panggil API secara otomatis untuk pertama kali
            fetchHolidayInsight(datePicker.value);

            // EVENT LISTENER: Pantau kalender, jika berubah, panggil API lagi!
            datePicker.addEventListener('change', (event) => {
                const newDate = event.target.value;
                fetchHolidayInsight(newDate);
            });

            // Render Charts (Data Dummy)
            const deptLabels = ['Produce', 'Dairy Eggs', 'Beverages', 'Snacks', 'Frozen'];
            const reorderData = [65.2, 58.1, 49.8, 45.3, 41.2]; 

            const ctxReorder = document.getElementById('reorderChart').getContext('2d');
            new Chart(ctxReorder, {
                type: 'bar',
                data: {
                    labels: deptLabels,
                    datasets: [{
                        label: 'Reorder Rate (%)',
                        data: reorderData,
                        backgroundColor: 'rgba(56, 189, 248, 0.8)',
                        borderColor: '#38bdf8',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#94a3b8', callback: function(value) { return value + '%' } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#94a3b8' }
                        }
                    }
                }
            });

            const daysLabels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
            const volumeData = [12000, 11500, 11800, 12500, 14000, 18500, 19200];

            const ctxVolume = document.getElementById('volumeChart').getContext('2d');
            new Chart(ctxVolume, {
                type: 'line',
                data: {
                    labels: daysLabels,
                    datasets: [{
                        label: 'Orders',
                        data: volumeData,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#0f172a',
                        pointBorderColor: '#10b981',
                        pointBorderWidth: 2,
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#94a3b8' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#94a3b8' }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>