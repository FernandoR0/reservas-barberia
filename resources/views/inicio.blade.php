<x-layouts.publico :transparente="true">
    @php
        $img = fn (string $nombre) => file_exists(public_path("img/{$nombre}.webp")) ? asset("img/{$nombre}.webp") : null;
    @endphp

    {{-- Portada: el local --}}
    <section class="relative isolate flex min-h-[min(92svh,52rem)] items-end overflow-hidden">
        @if ($img('local'))
            <img src="{{ $img('local') }}" alt="Interior de la barbería con sillones de cuero, espejos y luz cálida" class="absolute inset-0 -z-20 size-full object-cover" fetchpriority="high">
        @endif
        <div class="absolute inset-0 -z-10 bg-[linear-gradient(to_top,var(--color-espresso)_8%,rgb(28_21_17/.75)_45%,rgb(28_21_17/.35))]"></div>

        <div class="mx-auto w-full max-w-6xl px-5 pb-16 pt-36 sm:px-8 sm:pb-24">
            <p class="font-display text-lg italic text-oro-claro">Barbería clásica en {{ config('barberia.ciudad') }}</p>
            <h1 class="mt-4 max-w-3xl font-display text-[clamp(2.75rem,8vw,6.25rem)] font-semibold leading-[.95] tracking-tight">
                Corte a tijera, barba a navaja y toalla caliente.
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-hueso/80">
                Sin colas ni esperas. Elige a tu barbero y la hora que te acomode, y te esperamos con el sillón listo.
            </p>
            <div class="mt-10 flex flex-wrap gap-3">
                <a href="{{ route('reservas.crear') }}" class="btn-oro">Reservar mi hora</a>
                <a href="#carta" class="btn-linea">Ver servicios y precios</a>
            </div>
        </div>
    </section>

    {{-- La carta de servicios --}}
    <section id="carta" class="scroll-mt-6 bg-cuero/40 px-5 py-20 sm:py-28">
        <div class="mx-auto max-w-2xl">
            <div class="marco-oro bg-espresso/60">
                <div class="marco-interior px-6 py-12 sm:px-14 sm:py-16">
                    <h2 class="text-center font-display text-4xl font-semibold sm:text-5xl">Servicios</h2>
                    <p class="mt-3 text-center text-humo">Precios fijos en soles. Incluyen lavado y peinado.</p>

                    <ul class="mt-12 space-y-8">
                        @foreach ($servicios as $servicio)
                            <li>
                                <a href="{{ route('reservas.crear', ['servicio' => $servicio->id]) }}" class="group block">
                                    <span class="carta-fila">
                                        <span class="font-display text-xl font-semibold transition group-hover:text-oro-claro sm:text-2xl">{{ $servicio->nombre }}</span>
                                        <span class="precio font-display text-xl text-oro sm:text-2xl">S/ {{ number_format($servicio->precio, 0) }}</span>
                                    </span>
                                    <span class="mt-1.5 block text-[15px] text-humo">{{ $servicio->descripcion }} {{ $servicio->duracion_minutos }} minutos.</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-12 text-center">
                        <a href="{{ route('reservas.crear') }}" class="btn-oro">Reservar</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- El oficio --}}
    @if ($img('navaja') || $img('fade') || $img('sillones'))
        <section class="mx-auto max-w-6xl px-5 py-20 sm:px-8 sm:py-28">
            <div class="grid gap-10 md:grid-cols-[1fr_1.1fr] md:items-center">
                <div>
                    <h2 class="font-display text-4xl font-semibold leading-tight sm:text-5xl">El oficio, sin apuro.</h2>
                    <p class="mt-6 max-w-md text-lg leading-relaxed text-hueso/75">
                        Cada barba empieza con toalla caliente y termina con navaja. Cada corte se revisa con espejo
                        antes de que te levantes del sillón. Por eso trabajamos con cita: tu tiempo es solo tuyo.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    @if ($img('navaja'))
                        <img src="{{ $img('navaja') }}" alt="Afeitado clásico con navaja y espuma" loading="lazy" class="row-span-2 h-full w-full rounded-sm object-cover">
                    @endif
                    @if ($img('fade'))
                        <img src="{{ $img('fade') }}" alt="Detalle de un degradado hecho con máquina" loading="lazy" class="aspect-square w-full rounded-sm object-cover">
                    @endif
                    @if ($img('sillones'))
                        <img src="{{ $img('sillones') }}" alt="Sillones de cuero frente a los espejos del local" loading="lazy" class="aspect-square w-full rounded-sm object-cover">
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Barberos --}}
    <section id="equipo" class="scroll-mt-6 border-t border-hueso/10 bg-madera/50 px-5 py-20 sm:px-8 sm:py-28">
        <div class="mx-auto max-w-6xl">
            <h2 class="font-display text-4xl font-semibold sm:text-5xl">Los barberos</h2>
            <p class="mt-3 max-w-lg text-lg text-hueso/70">Elige con quién te atiendes al reservar.</p>

            <div class="mt-12 grid gap-10 sm:grid-cols-3 sm:gap-6">
                @foreach ($barberos as $barbero)
                    @php $foto = $img('barbero-'.\Illuminate\Support\Str::slug($barbero->nombre)); @endphp
                    <figure>
                        @if ($foto)
                            <img src="{{ $foto }}" alt="Retrato de {{ $barbero->nombre }}" loading="lazy" class="aspect-[4/5] w-full rounded-sm object-cover grayscale-[35%] sepia-[15%]">
                        @else
                            <div class="grid aspect-[4/5] w-full place-items-center rounded-sm border border-oro/30 bg-madera font-display text-6xl italic text-oro/80">{{ $barbero->iniciales() }}</div>
                        @endif
                        <figcaption class="mt-4">
                            <p class="font-display text-2xl font-semibold">{{ $barbero->nombre }}</p>
                            <p class="text-humo">{{ $barbero->especialidad }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Visítanos --}}
    <section id="visitanos" class="scroll-mt-6 px-5 py-20 sm:px-8 sm:py-28">
        <div class="mx-auto grid max-w-6xl gap-12 md:grid-cols-2">
            <div>
                <h2 class="font-display text-4xl font-semibold sm:text-5xl">Visítanos</h2>
                <dl class="mt-8 space-y-6 text-lg">
                    <div>
                        <dt class="text-humo">Dirección</dt>
                        <dd class="mt-1">{{ config('barberia.direccion') }}</dd>
                    </div>
                    <div>
                        <dt class="text-humo">Horario</dt>
                        <dd class="mt-1">Lunes a sábado, de 9:00 a 13:00 y de 14:00 a 20:00</dd>
                        <dd class="text-hueso/60">Domingo cerrado</dd>
                    </div>
                </dl>
            </div>
            <div class="flex flex-col justify-center border-t border-hueso/10 pt-12 md:border-l md:border-t-0 md:pl-12 md:pt-0">
                <p class="font-display text-3xl leading-snug">¿Tienes una ocasión especial? Reserva con un día de anticipación y te guardamos la hora.</p>
                <div class="mt-8">
                    <a href="{{ route('reservas.crear') }}" class="btn-oro">Reservar mi hora</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.publico>
