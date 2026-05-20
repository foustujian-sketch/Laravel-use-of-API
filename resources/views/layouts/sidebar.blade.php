<aside class="w-64 bg-[#1e293b] text-white min-h-screen flex flex-col fixed shadow-lg">
    
    <div class="p-6 flex items-center gap-3 border-b border-gray-700/50">
        <div class="bg-blue-500 text-white font-bold px-2 py-1 rounded text-xl">S</div>
        <h1 class="text-2xl font-bold text-blue-400">SalesVision-B</h1>
    </div>

    <div class="mx-4 mt-6 mb-4 p-4 bg-[#0f172a] rounded-xl border border-gray-700">
        <p class="text-xs text-gray-400 mb-1">Logged in as:</p>
        <p class="font-bold text-blue-400 truncate">{{ auth()->user()->name ?? 'Admin SalesVision' }}</p>
        <span class="inline-block mt-2 px-2 py-1 text-xs bg-gray-700 rounded text-gray-300">
            {{ auth()->user()->role ?? 'Executive' }}
        </span>
    </div>

    <nav class="flex-1 px-4 space-y-2 mt-2 overflow-y-auto">
        
        <a href="{{ url('/') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 
           {{ request()->is('/') ? 'bg-[#0f172a] text-blue-400 font-bold border-l-4 border-blue-500' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <i class="fa-solid fa-border-all"></i>
            Dashboard
        </a>

        <a href="{{ url('/analytics') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 
           {{ request()->is('analytics') ? 'bg-[#0f172a] text-blue-400 font-bold border-l-4 border-blue-500' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <i class="fa-solid fa-chart-simple"></i>
            Analytics
        </a>

        <a href="{{ url('/inventory') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 
           {{ request()->is('inventory') ? 'bg-[#0f172a] text-blue-400 font-bold border-l-4 border-blue-500' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <i class="fa-solid fa-cubes"></i>
            Inventory
        </a>

    </nav>

    <div class="p-4 border-t border-gray-700/50 mt-auto">
        <form action="{{ route('logout') ?? '#' }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center gap-3 text-red-400 hover:text-red-300 hover:bg-red-400/10 w-full px-4 py-3 rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                Sign Out
            </button>
        </form>
    </div>
</aside>