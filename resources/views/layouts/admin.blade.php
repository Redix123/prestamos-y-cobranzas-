<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Préstamos y Cobranzas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <div class="flex min-h-screen">
        <aside class="hidden md:flex md:w-64 flex-col bg-slate-900 text-slate-100">
            <div class="px-6 py-5 text-lg font-bold border-b border-slate-700">Préstamos y Cobranzas</div>
            <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('dashboard') ? 'bg-slate-800' : '' }}">Dashboard</a>
                @can('customers.view')
                    <a href="{{ route('customers.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('customers.*') ? 'bg-slate-800' : '' }}">Clientes</a>
                @endcan
                @can('credit_products.view')
                    <a href="{{ route('credit-products.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('credit-products.*') ? 'bg-slate-800' : '' }}">Productos crediticios</a>
                @endcan
                @can('loan_simulations.view')
                    <a href="{{ route('loan-simulator.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('loan-simulator.*') ? 'bg-slate-800' : '' }}">Simulador</a>
                @endcan
                @can('loan_applications.view')
                    <a href="{{ route('loan-applications.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('loan-applications.*') ? 'bg-slate-800' : '' }}">Solicitudes</a>
                @endcan
                @can('loans.view')
                    <a href="{{ route('loans.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('loans.*') ? 'bg-slate-800' : '' }}">Préstamos</a>
                @endcan
                @can('loan_payments.view')
                    <a href="{{ route('loan-payments.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('loan-payments.*') ? 'bg-slate-800' : '' }}">Pagos</a>
                @endcan
                @can('loan_delinquency.view')
                    <a href="{{ route('delinquency.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('delinquency.*') ? 'bg-slate-800' : '' }}">Cartera vencida</a>
                @endcan
                @can('cash_boxes.view')
                    <a href="{{ route('cash-boxes.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('cash-boxes.*') || request()->routeIs('cash-sessions.*') ? 'bg-slate-800' : '' }}">Cajas</a>
                @endcan
                @can('treasury.view')
                    <a href="{{ route('treasury.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('treasury.*') ? 'bg-slate-800' : '' }}">Tesorería</a>
                @endcan
                @can('reports.view')
                    <a href="{{ route('reports.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('reports.*') ? 'bg-slate-800' : '' }}">Reportes</a>
                @endcan
                @can('collection_assignments.view')
                    <a href="{{ route('collection-assignments.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('collection-assignments.*') ? 'bg-slate-800' : '' }}">Asignaciones</a>
                @endcan
                @can('collector_settlements.approve')
                    <a href="{{ route('collector-settlements.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('collector-settlements.*') ? 'bg-slate-800' : '' }}">Rendiciones</a>
                @endcan
                @can('collector_dashboard.view')
                    <a href="{{ route('collector.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('collector.*') ? 'bg-slate-800' : '' }}">Panel cobrador</a>
                @endcan
                <span class="block px-3 py-2 text-slate-500">Cronogramas <span class="text-xs">(Próximamente)</span></span>
                <span class="block px-3 py-2 text-slate-500">Cobranzas <span class="text-xs">(Próximamente)</span></span>
                <span class="block px-3 py-2 text-slate-500">Caja y tesorería <span class="text-xs">(Próximamente)</span></span>
                <span class="block px-3 py-2 text-slate-500">Morosidad <span class="text-xs">(Próximamente)</span></span>
                <span class="block px-3 py-2 text-slate-500">Reportes <span class="text-xs">(Próximamente)</span></span>
                @can('users.view')
                    <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('users.*') ? 'bg-slate-800' : '' }}">Usuarios</a>
                @endcan
                @can('settings.view')
                    <a href="{{ route('settings.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('settings.*') ? 'bg-slate-800' : '' }}">Configuración</a>
                @endcan
            </nav>
            <div class="px-3 py-4 border-t border-slate-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-800 text-sm">Cerrar sesión</button>
                </form>
            </div>
        </aside>
        <div class="flex-1 flex flex-col">
            <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-800">@yield('title', 'Dashboard')</h2>
                <div class="text-sm text-slate-600">{{ auth()->user()->name ?? '' }}</div>
            </header>
            <main class="flex-1 p-6">
                @yield('content')
                {{ $slot ?? '' }}
            </main>
        </div>
    </div>
</body>
</html>