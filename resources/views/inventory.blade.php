<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SalesVision-B | Inventory Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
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

            @if(Auth::check() && (Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Data Analyst'))
                <a href="#" class="flex items-center gap-3 p-3 hover:bg-amber-500/10 rounded-lg transition text-amber-500/80 hover:text-amber-400 mt-4">
                    <i data-lucide="terminal" class="w-5 h-5"></i>
                    <span class="font-bold">SQL Explorer</span>
                </a>
            @endif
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

    <main class="lg:ml-64 p-8">
        
        <header class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-sm uppercase tracking-widest text-slate-500 font-semibold">Product Management</h2>
                <h1 class="text-3xl font-bold">Inventory Database</h1>
            </div>
            <div class="flex items-center gap-4">
                <button class="flex items-center gap-2 px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white font-semibold rounded-lg transition shadow-lg shadow-sky-500/20">
                    <i data-lucide="plus" class="w-5 h-5"></i>
                    Add New Product
                </button>
            </div>
        </header>

        <div class="glass p-4 rounded-xl cyber-border mb-6 flex gap-4">
            <div class="relative flex-1">
                <i data-lucide="search" class="absolute left-3 top-3 w-5 h-5 text-slate-400"></i>
                <input type="text" placeholder="Search product name or ID..." class="w-full bg-[#0f172a] border border-slate-700 text-slate-200 rounded-lg pl-10 pr-4 py-2 outline-none focus:border-sky-500 transition">
            </div>
            <select class="bg-[#0f172a] border border-slate-700 text-slate-300 rounded-lg px-4 py-2 outline-none focus:border-sky-500">
                <option value="">All Departments</option>
                <option value="produce">Produce</option>
                <option value="dairy">Dairy Eggs</option>
                <option value="snacks">Snacks</option>
            </select>
        </div>

        <div class="glass rounded-xl cyber-border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#1e293b] border-b border-slate-700 text-slate-400 text-sm uppercase tracking-wider">
                            <th class="p-4 font-semibold">Product ID</th>
                            <th class="p-4 font-semibold">Product Name</th>
                            <th class="p-4 font-semibold">Department</th>
                            <th class="p-4 font-semibold">Stock Status</th>
                            <th class="p-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        <tr class="hover:bg-slate-800/50 transition">
                            <td class="p-4 text-sky-400 font-mono">#PRD-101</td>
                            <td class="p-4 font-semibold">Organic Bananas</td>
                            <td class="p-4"><span class="px-2 py-1 bg-slate-700 rounded text-xs">Produce</span></td>
                            <td class="p-4">
                                <span class="flex items-center gap-2 text-emerald-400 text-sm">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> In Stock (850)
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <button class="p-2 text-slate-400 hover:text-sky-400 transition" title="Edit">
                                    <i data-lucide="edit-3" class="w-5 h-5"></i>
                                </button>
                                <button class="p-2 text-slate-400 hover:text-rose-400 transition" title="Delete">
                                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                                </button>
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-800/50 transition">
                            <td class="p-4 text-sky-400 font-mono">#PRD-102</td>
                            <td class="p-4 font-semibold">Whole Milk</td>
                            <td class="p-4"><span class="px-2 py-1 bg-slate-700 rounded text-xs">Dairy Eggs</span></td>
                            <td class="p-4">
                                <span class="flex items-center gap-2 text-amber-400 text-sm">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Low Stock (12)
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <button class="p-2 text-slate-400 hover:text-sky-400 transition" title="Edit">
                                    <i data-lucide="edit-3" class="w-5 h-5"></i>
                                </button>
                                <button class="p-2 text-slate-400 hover:text-rose-400 transition" title="Delete">
                                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-slate-800 bg-[#1e293b]/50 text-sm text-slate-400 flex justify-between items-center">
                <p>Showing 1 to 10 of 45,231 products</p>
                <div class="flex gap-2">
                    <button class="px-3 py-1 bg-[#0f172a] border border-slate-700 rounded hover:text-sky-400 transition">Prev</button>
                    <button class="px-3 py-1 bg-[#0f172a] border border-slate-700 rounded hover:text-sky-400 transition">Next</button>
                </div>
            </div>
        </div>

    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>