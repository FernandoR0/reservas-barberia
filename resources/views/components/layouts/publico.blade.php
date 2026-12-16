<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fafaf9">
    <title>{{ isset($titulo) ? $titulo.' | ' : '' }}{{ config('barberia.nombre') }}</title>
    <meta name="description" content="Barbería en {{ config('barberia.ciudad') }}. Corte, barba con navaja y toalla caliente. Reserva tu hora en línea.">
    @include('partials.iconos')
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh flex-col bg-fondo text-texto">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-primario focus:px-4 focus:py-2 focus:text-white">Saltar al contenido</a>

    <header class="sticky top-0 z-30 border-b border-borde/70 bg-fondo/90 backdrop-blur">
        <div class="mx-auto flex h-18 max-w-6xl items-center justify-between px-5 sm:px-8">
            <a href="{{ route('inicio') }}" class="font-display text-[28px] font-semibold leading-none tracking-tight" aria-label="{{ config('barberia.nombre') }}, inicio">
                Navaja<span class="text-acento">.</span>
            </a>
            <nav class="flex items-center gap-8 text-[13px] font-medium uppercase tracking-[.14em]">
                <a href="{{ route('inicio') }}#servicios" class="hidden text-apagado transition hover:text-texto md:inline">Servicios</a>
                <a href="{{ route('inicio') }}#equipo" class="hidden text-apagado transition hover:text-texto md:inline">Equipo</a>
                <a href="{{ route('inicio') }}#visitanos" class="hidden text-apagado transition hover:text-texto md:inline">Contacto</a>
                <a href="{{ route('reservas.crear') }}" class="boton-negro min-h-10 px-5">Reservar</a>
            </nav>
        </div>
    </header>

    <main id="contenido" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="bg-primario text-sm text-stone-400">
        <div class="mx-auto grid max-w-6xl gap-8 px-5 py-12 sm:grid-cols-3 sm:px-8">
            <div>
                <p class="font-display text-2xl font-semibold text-white">Navaja<span class="text-[#e7c873]">.</span></p>
                <p class="mt-2">{{ config('barberia.direccion') }}</p>
            </div>
            <div>
                <p class="font-semibold text-white">Horario</p>
                <p class="mt-2">Lunes a sábado<br>9:00 a 13:00 y 14:00 a 20:00</p>
            </div>
            <div class="sm:text-right">
                <p>Proyecto demostrativo con datos ficticios.</p>
                <p class="mt-1">Hecho con Laravel y MySQL.</p>
            </div>
        </div>
    </footer>
</body>
</html>
