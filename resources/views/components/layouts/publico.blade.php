<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0e0e0e">
    <title>{{ isset($titulo) ? $titulo.' | ' : '' }}{{ config('barberia.nombre') }}</title>
    <meta name="description" content="Barbería en {{ config('barberia.ciudad') }}. Fades, cortes clásicos y barba a navaja. Reserva tu hora en línea en un minuto.">
    @include('partials.iconos')
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh flex-col bg-fondo text-texto">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-acento focus:px-4 focus:py-2 focus:text-white">Saltar al contenido</a>

    <header class="sticky top-0 z-40 bg-primario text-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-5 sm:px-8">
            <a href="{{ route('inicio') }}" class="flex items-center gap-2.5" aria-label="{{ config('barberia.nombre') }}, inicio">
                <span class="poste block h-8 w-2.5 rounded-full" aria-hidden="true"></span>
                <span class="font-display text-3xl uppercase leading-none tracking-wide">Navaja</span>
            </a>
            <nav class="flex items-center gap-7 text-[13px] font-bold uppercase tracking-[.14em]">
                <a href="{{ route('inicio') }}#servicios" class="hidden text-white/70 transition hover:text-white md:inline">Servicios</a>
                <a href="{{ route('inicio') }}#equipo" class="hidden text-white/70 transition hover:text-white md:inline">Equipo</a>
                <a href="{{ route('inicio') }}#visitanos" class="hidden text-white/70 transition hover:text-white md:inline">Ubicación</a>
                <a href="{{ route('reservas.crear') }}" class="boton-rojo min-h-10 px-5">Reservar</a>
            </nav>
        </div>
        <div class="poste h-1.5" aria-hidden="true"></div>
    </header>

    <main id="contenido" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="bg-primario text-sm text-white/60">
        <div class="poste h-1.5" aria-hidden="true"></div>
        <div class="mx-auto grid max-w-6xl gap-8 px-5 py-12 sm:grid-cols-3 sm:px-8">
            <div>
                <p class="font-display text-3xl uppercase text-white">Navaja</p>
                <p class="mt-2">{{ config('barberia.direccion') }}</p>
            </div>
            <div>
                <p class="font-bold uppercase tracking-[.14em] text-white">Horario</p>
                <p class="mt-2">Lunes a sábado<br>9:00 a 13:00 y 14:00 a 20:00</p>
            </div>
            <div class="sm:text-right">
                <p>Proyecto demostrativo con datos ficticios.</p>
                <p class="mt-1">Hecho con Laravel y MySQL.</p>
            </div>
        </div>
    </footer>

    {{-- Botón flotante de WhatsApp --}}
    <a href="https://wa.me/{{ config('barberia.whatsapp') }}?text={{ rawurlencode('Hola, quiero información sobre '.config('barberia.nombre')) }}"
       target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp"
       class="fixed right-5 z-30 grid size-14 place-items-center rounded-full bg-[#1f9d55] text-white shadow-lg transition hover:scale-105 {{ request()->routeIs('reservas.crear') ? 'bottom-28' : 'bottom-5' }}">
        <svg viewBox="0 0 24 24" class="size-7" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.3.5-.4.4c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.4 2.4 1.5.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.2.1.7-.1 1.1Z"/></svg>
    </a>
</body>
</html>
