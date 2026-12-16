<x-layouts.publico>
    @php
        $img = fn (string $nombre) => file_exists(public_path("img/{$nombre}.webp")) ? asset("img/{$nombre}.webp") : null;
        $nombresServicios = $servicios->pluck('nombre');
    @endphp

    {{-- Portada --}}
    <section class="relative isolate flex min-h-[min(88svh,46rem)] items-end overflow-hidden bg-primario text-white">
        @if ($img('fade'))
            <img src="{{ $img('fade') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover object-[70%_30%] grayscale" fetchpriority="high">
        @endif
        <div class="absolute inset-0 -z-10 bg-[linear-gradient(100deg,rgb(14_14_14/.95)_30%,rgb(14_14_14/.55)_65%,rgb(14_14_14/.25))]"></div>

        <div class="mx-auto w-full max-w-6xl px-5 pb-14 pt-20 sm:px-8 sm:pb-20">
            <p class="inline-flex items-center gap-2 bg-white px-3 py-1.5 text-xs font-extrabold uppercase tracking-[.16em] text-primario">
                <span @class(['size-2 rounded-full', 'bg-green-500 animate-latido' => $estado['abierto'], 'bg-stone-400' => ! $estado['abierto']])></span>
                {{ $estado['texto'] }}
            </p>
            <h1 class="titular mt-6 max-w-3xl text-[clamp(3.6rem,13vw,9rem)]">
                Cortes que<br>hablan <span class="text-acento">por ti.</span>
            </h1>
            <p class="mt-6 max-w-md text-lg leading-relaxed text-white/80">
                Fades, clásicos y barba a navaja en {{ config('barberia.ciudad') }}. Elige a tu barbero y tu hora en un minuto. Sin colas.
            </p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('reservas.crear') }}" class="boton-rojo">Reservar ahora</a>
                <a href="#servicios" class="boton-linea-clara">Ver precios</a>
            </div>
        </div>
    </section>

    {{-- Cinta con los servicios --}}
    <div class="overflow-hidden border-y-4 border-primario bg-acento py-3 text-white" aria-hidden="true">
        <div class="cinta">
            @foreach (range(1, 2) as $vuelta)
                @foreach ($nombresServicios as $nombre)
                    <span class="flex shrink-0 items-center gap-6 pr-6 font-display text-2xl uppercase tracking-wide">
                        {{ $nombre }} <span class="text-primario">✂</span>
                    </span>
                @endforeach
            @endforeach
        </div>
    </div>

    {{-- Servicios --}}
    <section id="servicios" class="scroll-mt-20 mx-auto max-w-6xl px-5 py-20 sm:px-8 md:py-28">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="titular text-6xl sm:text-7xl">Servicios</h2>
            <p class="max-w-xs text-apagado">Precio fijo en soles. Lavado y peinado incluidos.</p>
        </div>
        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($servicios as $servicio)
                <a href="{{ route('reservas.crear', ['servicio' => $servicio->id]) }}"
                   class="group flex flex-col justify-between border-2 border-primario bg-tarjeta p-6 transition duration-150 hover:-translate-y-1 hover:shadow-[6px_6px_0_var(--color-acento)]">
                    <div class="flex items-start justify-between gap-4">
                        <h3 class="font-display text-3xl uppercase leading-none">{{ $servicio->nombre }}</h3>
                        <span class="shrink-0 bg-primario px-2 py-1 text-xs font-bold uppercase tracking-wider text-white">{{ $servicio->duracion_minutos }} min</span>
                    </div>
                    <p class="mt-3 text-[15px] text-apagado">{{ $servicio->descripcion }}</p>
                    <div class="mt-6 flex items-end justify-between">
                        <p class="font-display text-5xl leading-none"><span class="align-top text-xl">S/</span>{{ number_format($servicio->precio, 0) }}</p>
                        <span class="text-sm font-extrabold uppercase tracking-[.12em] text-acento transition group-hover:translate-x-1">Reservar</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Galería --}}
    <section class="bg-primario text-white">
        <div class="mx-auto max-w-6xl px-5 py-20 sm:px-8 md:py-28">
            <div class="grid gap-10 md:grid-cols-[1fr_1.4fr] md:items-end">
                <h2 class="titular text-6xl sm:text-7xl">Hecho a<br><span class="text-acento">mano.</span></h2>
                <p class="max-w-md text-lg leading-relaxed text-white/75">
                    Toalla caliente y navaja para la barba. Máquina y tijera para el degradado.
                    Trabajamos con cita, así que nadie te apura en el sillón.
                </p>
            </div>
            <div class="mt-12 grid grid-cols-2 gap-3 md:grid-cols-4 md:grid-rows-2">
                @if ($img('local'))
                    <img src="{{ $img('local') }}" alt="Interior del local con sillones de cuero y espejos" loading="lazy" class="col-span-2 row-span-2 aspect-square size-full object-cover md:aspect-auto">
                @endif
                @if ($img('navaja'))
                    <img src="{{ $img('navaja') }}" alt="Afeitado con navaja y espuma" loading="lazy" class="aspect-[4/5] size-full object-cover">
                @endif
                @if ($img('fade'))
                    <img src="{{ $img('fade') }}" alt="Degradado hecho a máquina" loading="lazy" class="aspect-[4/5] size-full object-cover">
                @endif
                @if ($img('sillones'))
                    <img src="{{ $img('sillones') }}" alt="Sillones de barbero frente a los espejos" loading="lazy" class="col-span-2 aspect-[2/1] size-full object-cover">
                @endif
            </div>
        </div>
    </section>

    {{-- Equipo --}}
    <section id="equipo" class="scroll-mt-20 mx-auto max-w-6xl px-5 py-20 sm:px-8 md:py-28">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="titular text-6xl sm:text-7xl">El equipo</h2>
            <p class="max-w-xs text-apagado">Al reservar eliges con quién te atiendes.</p>
        </div>
        <div class="mt-10 grid gap-8 sm:grid-cols-3 sm:gap-5">
            @foreach ($barberos as $barbero)
                @php $foto = $img('barbero-'.\Illuminate\Support\Str::slug($barbero->nombre)); @endphp
                <figure class="group">
                    <div class="relative overflow-hidden border-2 border-primario">
                        @if ($foto)
                            <img src="{{ $foto }}" alt="Retrato de {{ $barbero->nombre }}" loading="lazy" class="aspect-[4/5] w-full object-cover grayscale transition duration-500 group-hover:scale-105 group-hover:grayscale-0">
                        @else
                            <div class="grid aspect-[4/5] w-full place-items-center bg-primario font-display text-7xl text-white">{{ $barbero->iniciales() }}</div>
                        @endif
                        <span class="absolute bottom-0 left-0 bg-acento px-3 py-1.5 text-xs font-extrabold uppercase tracking-[.14em] text-white">{{ $barbero->especialidad }}</span>
                    </div>
                    <figcaption class="mt-3 font-display text-3xl uppercase">{{ $barbero->nombre }}</figcaption>
                </figure>
            @endforeach
        </div>
    </section>

    <div class="poste h-4" aria-hidden="true"></div>

    {{-- Ubicación y cierre --}}
    <section id="visitanos" class="scroll-mt-20 bg-primario text-white">
        <div class="mx-auto grid max-w-6xl gap-12 px-5 py-20 sm:px-8 md:grid-cols-[1.3fr_1fr] md:py-28">
            <div>
                <h2 class="titular text-6xl sm:text-8xl">Tu silla<br>te <span class="text-acento">espera.</span></h2>
                <a href="{{ route('reservas.crear') }}" class="boton-rojo mt-10">Reservar mi hora</a>
            </div>
            <dl class="grid content-end gap-8 text-lg">
                <div>
                    <dt class="text-xs font-extrabold uppercase tracking-[.18em] text-acento">Dirección</dt>
                    <dd class="mt-2">{{ config('barberia.direccion') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-extrabold uppercase tracking-[.18em] text-acento">Horario</dt>
                    <dd class="mt-2">Lunes a sábado<br>9:00 a 13:00 y 14:00 a 20:00</dd>
                </div>
                <div>
                    <dt class="text-xs font-extrabold uppercase tracking-[.18em] text-acento">Ahora</dt>
                    <dd class="mt-2 flex items-center gap-2">
                        <span @class(['size-2.5 rounded-full', 'bg-green-500' => $estado['abierto'], 'bg-stone-500' => ! $estado['abierto']])></span>
                        {{ $estado['texto'] }}
                    </dd>
                </div>
            </dl>
        </div>
    </section>
</x-layouts.publico>
