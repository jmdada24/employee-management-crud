<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
</head>

<body class="min-h-screen bg-slate-100 text-slate-900">  
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="mb-8 flex flex-col gap-4 rounded-2xl  p-6 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="mt-1 text-3xl font-bold tracking-light text-slate-950">Employee Management</p>

            </div>
    
           
        </header>

        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                {{ session('success') }}
            </div> 
        @endif
        
        <main>
            @yield('content')

        </main>

    </div>
    
</body>


</html>