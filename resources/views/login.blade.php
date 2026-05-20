<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SalesVision-B</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Efek Kaca untuk Form Login */
        .glass-panel { 
            background: rgba(15, 23, 42, 0.75); 
            backdrop-filter: blur(16px); 
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(56, 189, 248, 0.2); 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 40px rgba(56, 189, 248, 0.1);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center relative bg-[#0f172a] overflow-hidden">
    
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/bg-login.png') }}" 
     alt="Data Analytics Background" 
     class="w-full h-full object-cover opacity-40 mix-blend-luminosity transform scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a] via-[#0f172a]/80 to-sky-900/30"></div>
    </div>

    <div class="glass-panel w-full max-w-md p-8 rounded-2xl relative z-10 mx-4">
        
        <div class="flex justify-center mb-6">
            <div class="w-14 h-14 bg-sky-500 rounded-xl flex items-center justify-center shadow-lg shadow-sky-500/30">
                <span class="text-3xl font-bold text-[#0f172a]">S</span>
            </div>
        </div>

        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-sky-400 mb-1">SalesVision-B</h1>
            <p class="text-sm text-slate-400">Enterprise Data Warehouse Access</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="mb-5">
                <label for="email" class="block text-sm font-medium text-slate-400 mb-2">Email Address</label>
                <input id="email" type="email" name="email" required autofocus
                    class="w-full bg-[#1e293b]/80 border border-slate-600 rounded-lg px-4 py-3 text-slate-200 placeholder-slate-500 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition"
                    placeholder="admin@salesvision.com">
            </div>

            <div class="mb-8">
                <label for="password" class="block text-sm font-medium text-slate-400 mb-2">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full bg-[#1e293b]/80 border border-slate-600 rounded-lg px-4 py-3 text-slate-200 placeholder-slate-500 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition"
                    placeholder="••••••••">
            </div>

            <button type="submit" 
                class="w-full bg-sky-500 hover:bg-sky-400 text-[#0f172a] font-bold py-3 px-4 rounded-lg transition duration-300 transform hover:-translate-y-0.5 shadow-lg shadow-sky-500/25">
                Authenticate
            </button>
        </form>
    </div>

</body>
</html>