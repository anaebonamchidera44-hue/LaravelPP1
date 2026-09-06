<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Records')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-6xl px-4 sm:px-6 flex items-center justify-evenly h-14">

            <span class="font-semibold text-slate-800 tracking-tight">
                School<span class="text-slate-400">Records</span>
            </span>
          
           
            
            @yield('nav')
        </div>
    </nav>

    {{-- @if (session('success'))
        <div class="@yield('class') max-w-6xl mx-auto px-4 sm:px-6 pt-4">
            <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg px-4 py-3">
                {{ session('success') }}
            </div>
        </div>
    @endif

        @if (session('success edit'))
        <div class=" @yield('classes') mx-auto px-4 sm:px-6 pt-4">
            <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg px-4 py-3">
                {{ session('success edit') }}
            </div>
        </div>
    @endif --}}

    <main>
        @yield('content')
    </main>

</body>
</html>