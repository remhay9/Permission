<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enterprise Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#f9fafb] flex h-screen overflow-hidden">

    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col">
        <div class="p-6 flex items-center space-x-3">
            <div class="bg-[#1e40af] p-2 rounded-lg">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a5 5 0 00-5 5v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2V7a5 5 0 00-5-5zM7 7a3 3 0 016 0v2H7V7z"></path></svg>
            </div>
            <div>
                <h1 class="text-sm font-bold text-gray-900">Enterprise Admin</h1>
                <p class="text-[10px] text-gray-500 font-semibold uppercase">Security & Access</p>
            </div>
        </div>

        <nav class="flex-1 px-4 space-y-1">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-4 mb-2">System Access</p>
            <a href="#" class="flex items-center px-4 py-2.5 text-gray-600 hover:bg-gray-50 rounded-xl text-sm transition">
                <span class="mr-3">📊</span> Global Overview
            </a>
            <a href="#" class="flex items-center px-4 py-2.5 bg-[#eff6ff] text-[#1e40af] font-semibold rounded-xl text-sm">
                <span class="mr-3">🛡️</span> Project Permissions
            </a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="h-16 bg-white border-b border-gray-100 flex items-center justify-between px-8">
            <div class="relative w-96">
                <input type="text" placeholder="Search users, roles..." class="w-full bg-gray-50 border border-gray-100 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-xs font-bold text-gray-900">Alex Rivera</p>
                    <p class="text-[10px] text-gray-500">Security Lead</p>
                </div>
                <div class="w-10 h-10 bg-orange-100 rounded-full border border-orange-200 flex items-center justify-center text-orange-600 font-bold">AR</div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-10">
            @yield('content')
        </main>
    </div>
</body>
</html>