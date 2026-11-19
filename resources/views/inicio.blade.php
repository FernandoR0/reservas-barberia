<x-layouts.publico>
    @php
        $img = fn (string $nombre) => file_exists(public_path("img/{$nombre}.webp")) ? asset("img/{$nombre}.webp") : null;
    @endphp

    {{-- Portada --}}
    <section class="mx-auto grid max-w-6xl items-center gap-10 px-5 pb-16 pt-10 sm:px-8 md:grid-cols-[1fr_1.15fr] md:gap-14 md:pb-24 md:pt-16">
        <div class="order-2 md:order-1">
            <p class="text-[13px] font-semibold uppercase tracking-[.2em] text-acento">Barbería en {{ config('barberia.ciudad') }}</p>
            <h1 class="mt-5 font-display text-[clamp(2.9rem,6.5vw,5.25rem)] font-semibold leading-[.98] tracking-tight">
                El corte clásico, hecho con calma.
            </h1>
            <p class="mt-6 max-w-md text-[17px] leading-relaxed text-apagado">
                Tijera, navaja y toalla caliente. Reserva tu hora con el barbero que prefieras y llega directo al sillón.
            </p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('reservas.crear') }}" class="boton-negro">Reservar hora</a>
                <a href="#servicios" class="boton-linea">Ver precios</a>
            </div>
            <dl class="mt-12 grid max-w-md grid-cols-3 border-t border-borde pt-6 text-sm">
                <div>
                    <dt class="text-apagado">Desde</dt>
                    <dd class="mt-1 font-display text-3xl font-semibold">S/ {{ number_format($servicios->min('precio'), 0) }}</dd>
                </div>
                <div>
                    <dt class="text-apagado">Barberos</dt>
                    <dd class="mt-1 font-display text-3xl font-semibold">{{ $barberos->count() }}</dd>
                </div>
                <div>
                    <dt class="text-apagado">Abierto</dt>
                    <dd class="mt-1 font-display text-3xl font-semibold">Lun–Sáb</dd>
                </div>
            </dl>
        </div>
        <div class="order-1 md:order-2">
            @if ($img('local'))
                <img src="{{ $img('local') }}" alt="Interior de la barbería con sillones de cuero y espejos" width="1376" height="768" class="aspect-[4/3] w-full object-cover md:aspect-[4/5]" fetchpriority="high">
            @endif
        </div>
    </section>

    {{-- Servicios --}}
    <section id="servicios" class="scroll-mt-20 border-y border-borde bg-tarjeta">
        <div class="mx-auto grid max-w-6xl gap-12 px-5 py-20 sm:px-8 md:grid-cols-[1fr_1.6fr] md:py-28">
            <div>
                <h2 class="font-display text-5xl font-semibold leading-none">Servicios</h2>
                <p class="mt-5 max-w-xs leading-relaxed text-apagado">Precios fijos en soles. Todos incluyen lavado y peinado.</p>
                <a href="{{ route('reservas.crear') }}" class="boton-linea mt-8">Reservar</a>
            </div>
            <ul class="divide-y divide-borde border-y border-borde">
                @foreach ($servicios as $servicio)
                    <li>
                        <a href="{{ route('reservas.crear', ['servicio' => $servicio->id]) }}" class="group flex items-start justify-between gap-6 py-6">
                            <span>
                                <span class="block font-display text-[28px] font-semibold leading-tight transition group-hover:text-acento">{{ $servicio->nombre }}</span>
                                <span class="mt-1 block text-[15px] text-apagado">{{ $servicio->descripcion }}</span>
                            </span>
                            <span class="shrink-0 text-right">
                                <span class="block font-display text-[28px] font-semibold leading-tight">S/ {{ number_format($servicio->precio, 0) }}</span>
                                <span class="mt-1 block text-[13px] text-apagado">{{ $servicio->duracion_minutos }} min</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- El oficio --}}
    <section class="mx-auto max-w-6xl px-5 py-20 sm:px-8 md:py-28">
        <div class="max-w-2xl">
            <h2 class="font-display text-5xl font-semibold leading-none">Cada detalle, a mano.</h2>
            <p class="mt-5 text-[17px] leading-relaxed text-apagado">
                La barba empieza con toalla caliente y termina con navaja. El corte se revisa con espejo antes de que te levantes.
                Trabajamos con cita para darte el tiempo que necesitas.
            </p>
        </div>
        <div class="mt-12 grid gap-4 sm:grid-cols-3">
            @foreach ([['navaja', 'Afeitado clásico con navaja', 'Afeitado con navaja'], ['fade', 'Detalle de un degradado hecho a máquina', 'Degradado a detalle'], ['sillones', 'Sillones de cuero frente a los espejos del local', 'El local']] as [$foto, $alt, $pie])
                @if ($img($foto))
                    <figure>
                        <img src="{{ $img($foto) }}" alt="{{ $alt }}" loading="lazy" width="640" height="800" class="aspect-[4/5] w-full object-cover">
                        <figcaption class="mt-3 text-[13px] font-medium uppercase tracking-[.14em] text-apagado">{{ $pie }}</figcaption>
                    </figure>
                @endif
            @endforeach
        </div>
    </section>

    {{-- Equipo --}}
    <section id="equipo" class="scroll-mt-20 border-t border-borde bg-tarjeta">
        <div class="mx-auto max-w-6xl px-5 py-20 sm:px-8 md:py-28">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <h2 class="font-display text-5xl font-semibold leading-none">El equipo</h2>
                <p class="max-w-sm text-apagado">Al reservar eliges con quién te atiendes.</p>
            </div>
            <div class="mt-12 grid gap-10 sm:grid-cols-3 sm:gap-6">
                @foreach ($barberos as $barbero)
                    @php $foto = $img('barbero-'.\Illuminate\Support\Str::slug($barbero->nombre)); @endphp
                    <figure>
                        @if ($foto)
                            <img src="{{ $foto }}" alt="Retrato de {{ $barbero->nombre }}" loading="lazy" width="614" height="768" class="aspect-[4/5] w-full object-cover">
                        @else
                            <div class="grid aspect-[4/5] w-full place-items-center bg-acento-suave font-display text-6xl text-acento">{{ $barbero->iniciales() }}</div>
                        @endif
                        <figcaption class="mt-4">
                            <p class="font-display text-[28px] font-semibold leading-tight">{{ $barbero->nombre }}</p>
                            <p class="text-[15px] text-apagado">{{ $barbero->especialidad }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Contacto y cierre --}}
    <section id="visitanos" class="relative isolate scroll-mt-20 overflow-hidden bg-primario text-white">
        @if ($img('local'))
            <img src="{{ $img('local') }}" alt="" loading="lazy" class="absolute inset-0 -z-10 size-full object-cover opacity-25">
        @endif
        <div class="mx-auto grid max-w-6xl gap-12 px-5 py-20 sm:px-8 md:grid-cols-2 md:py-28">
            <div>
                <h2 class="font-display text-5xl font-semibold leading-none">Te guardamos la hora.</h2>
                <p class="mt-5 max-w-md text-[17px] leading-relaxed text-stone-300">Reserva en un minuto y confirma por WhatsApp. Si no puedes venir, avísanos y la cambiamos.</p>
                <a href="{{ route('reservas.crear') }}" class="boton-dorado mt-9">Reservar hora</a>
            </div>
            <dl class="grid gap-6 self-end text-[17px] sm:grid-cols-2">
                <div>
                    <dt class="text-[13px] font-semibold uppercase tracking-[.14em] text-[#e7c873]">Dirección</dt>
                    <dd class="mt-2">{{ config('barberia.direccion') }}</dd>
                </div>
                <div>
                    <dt class="text-[13px] font-semibold uppercase tracking-[.14em] text-[#e7c873]">Horario</dt>
                    <dd class="mt-2">Lunes a sábado<br>9:00 a 13:00 y 14:00 a 20:00</dd>
                </div>
            </dl>
        </div>
    </section>
</x-layouts.publico>
