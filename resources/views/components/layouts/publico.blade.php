<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1c1511">
    <title>{{ isset($titulo) ? $titulo.' | ' : '' }}{{ config('barberia.nombre') }}</title>
    <meta name="description" content="Barbería clásica en {{ config('barberia.ciudad') }}. Corte, barba con navaja y toalla caliente. Reserva tu hora en línea.">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh flex-col bg-espresso text-hueso">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-oro focus:px-4 focus:py-2 focus:text-espresso">Saltar al contenido</a>

    <header @class(['z-30 w-full', 'absolute top-0' => $transparente ?? false, 'border-b border-hueso/10 bg-espresso' => ! ($transparente ?? false)])>
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-5 sm:px-8">
            <a href="{{ route('inicio') }}" class="group flex items-center gap-3" aria-label="{{ config('barberia.nombre') }}, inicio">
                <span class="grid size-11 place-items-center rounded-full border border-oro/70 font-display text-xl italic text-oro transition group-hover:bg-oro group-hover:text-espresso">N</span>
                <span class="leading-none">
                    <span class="block font-display text-xl font-semibold tracking-wide">Navaja</span>
                    <span class="mt-1 block text-[11px] tracking-[.18em] text-humo">Barbería desde 2019</span>
                </span>
            </a>
            <nav class="flex items-center gap-7 text-[15px]">
                <a href="{{ route('inicio') }}#carta" class="hidden text-hueso/80 hover:text-oro-claro md:inline">Servicios</a>
                <a href="{{ route('inicio') }}#equipo" class="hidden text-hueso/80 hover:text-oro-claro md:inline">Barberos</a>
                <a href="{{ route('inicio') }}#visitanos" class="hidden text-hueso/80 hover:text-oro-claro md:inline">Visítanos</a>
                <a href="{{ route('reservas.crear') }}" class="rounded-sm border border-oro px-4 py-2 font-semibold text-oro transition hover:bg-oro hover:text-espresso">Reservar</a>
            </nav>
        </div>
    </header>

    <main id="contenido" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="border-t border-hueso/10 bg-espresso text-sm text-humo">
        <div class="mx-auto grid max-w-6xl gap-6 px-5 py-10 sm:grid-cols-3 sm:px-8">
            <div>
                <p class="font-display text-lg text-hueso">{{ config('barberia.nombre') }}</p>
                <p class="mt-1">{{ config('barberia.direccion') }}</p>
            </div>
            <div>
                <p class="text-hueso">Horario</p>
                <p class="mt-1">Lunes a sábado, de 9:00 a 20:00</p>
            </div>
            <div class="sm:text-right">
                <p>Proyecto demostrativo con datos ficticios.</p>
                <p class="mt-1">Hecho con Laravel y MySQL.</p>
            </div>
        </div>
    </footer>
</body>
</html>
