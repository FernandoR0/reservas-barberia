<x-layouts.publico titulo="Reservar">
    <form method="POST" action="{{ route('reservas.guardar') }}" id="form-reserva"
          data-url-disponibilidad="{{ route('reservas.disponibilidad') }}"
          data-hora-anterior="{{ old('hora') }}"
          class="mx-auto max-w-3xl px-5 pb-44 pt-12 sm:px-8">
        @csrf

        <h1 class="titular text-6xl sm:text-7xl">Reserva<br>tu <span class="text-acento">hora.</span></h1>
        <p class="mt-3 text-lg text-apagado">Toma menos de un minuto. Te confirmamos por WhatsApp.</p>

        @if ($errors->any())
            <div class="mt-8 border-l-2 border-red-600 bg-red-50 text-red-900 p-4 text-[15px]" role="alert">
                <p class="font-semibold">Revisa estos datos:</p>
                <ul class="mt-1 list-inside list-disc text-red-900">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 1. Servicio --}}
        <fieldset class="mt-14 min-w-0">
            <legend class="paso"><span>1</span> El servicio</legend>
            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                @foreach ($servicios as $servicio)
                    <label class="opcion">
                        <input type="radio" name="servicio_id" value="{{ $servicio->id }}" class="sr-only"
                               data-nombre="{{ $servicio->nombre }}" data-precio="{{ number_format($servicio->precio, 0) }}"
                               data-duracion="{{ $servicio->duracion_minutos }}"
                               @checked((int) old('servicio_id', $servicioInicial) === $servicio->id)>
                        <span class="flex items-baseline justify-between gap-3">
                            <span>
                                <span class="block font-display text-2xl uppercase leading-tight">{{ $servicio->nombre }}</span>
                                <span class="block text-sm text-apagado">{{ $servicio->duracion_minutos }} minutos</span>
                            </span>
                            <span class="font-display text-2xl text-acento">S/ {{ number_format($servicio->precio, 0) }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        {{-- 2. Barbero --}}
        <fieldset class="mt-14 min-w-0">
            <legend class="paso"><span>2</span> Tu barbero</legend>
            <div class="mt-5 grid gap-3 sm:grid-cols-3">
                @foreach ($barberos as $barbero)
                    @php $foto = file_exists(public_path('img/barbero-'.\Illuminate\Support\Str::slug($barbero->nombre).'.webp')) ? asset('img/barbero-'.\Illuminate\Support\Str::slug($barbero->nombre).'.webp') : null; @endphp
                    <label class="opcion flex items-center gap-3">
                        <input type="radio" name="barbero_id" value="{{ $barbero->id }}" class="sr-only"
                               data-nombre="{{ $barbero->nombre }}"
                               data-dias="{{ $barbero->horarios->pluck('dia_semana')->unique()->values()->toJson() }}"
                               @checked((int) old('barbero_id') === $barbero->id)>
                        @if ($foto)
                            <img src="{{ $foto }}" alt="" class="size-12 shrink-0 rounded-full object-cover">
                        @else
                            <span class="grid size-12 shrink-0 place-items-center rounded-full bg-primario font-display text-white">{{ $barbero->iniciales() }}</span>
                        @endif
                        <span>
                            <span class="block font-semibold leading-tight">{{ $barbero->nombre }}</span>
                            <span class="block text-sm text-apagado">{{ $barbero->especialidad }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        {{-- 3. Fecha y hora --}}
        <fieldset class="mt-14 min-w-0">
            <legend class="paso"><span>3</span> Día y hora</legend>
            <div class="relative -mx-5 mt-5 flex snap-x gap-2 overflow-x-auto px-5 pb-2 sm:-mx-8 sm:px-8" id="fechas">
                @foreach ($fechas as $fecha)
                    <label class="snap-start">
                        <input type="radio" name="fecha" value="{{ $fecha->format('Y-m-d') }}" class="peer sr-only"
                               data-dia="{{ $fecha->dayOfWeek }}"
                               data-etiqueta="{{ $fecha->locale('es')->translatedFormat('l j \d\e F') }}"
                               @checked(old('fecha') === $fecha->format('Y-m-d'))>
                        <span class="flex w-16 cursor-pointer flex-col items-center border-2 border-borde bg-tarjeta py-3 transition hover:border-secundario peer-checked:border-primario peer-checked:bg-primario peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-acento peer-disabled:cursor-not-allowed peer-disabled:opacity-30">
                            <span class="text-xs">{{ $loop->first ? 'Hoy' : ucfirst($fecha->locale('es')->translatedFormat('D')) }}</span>
                            <span class="font-display text-3xl leading-tight">{{ $fecha->day }}</span>
                            <span class="text-xs">{{ $fecha->locale('es')->translatedFormat('M') }}</span>
                        </span>
                    </label>
                @endforeach
            </div>

            <div id="turnos" class="mt-6" aria-live="polite">
                <p class="border-l-2 border-acento bg-acento-suave p-4 text-[15px] text-secundario">Elige servicio, barbero y día para ver los horarios libres.</p>
            </div>
        </fieldset>

        {{-- 4. Datos --}}
        <fieldset class="mt-14 min-w-0">
            <legend class="paso"><span>4</span> Tus datos</legend>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="cliente_nombre" class="mb-1.5 block text-sm text-secundario">Nombre y apellido</label>
                    <input id="cliente_nombre" name="cliente_nombre" value="{{ old('cliente_nombre') }}" required minlength="3" maxlength="80" autocomplete="name" class="entrada">
                </div>
                <div>
                    <label for="cliente_telefono" class="mb-1.5 block text-sm text-secundario">Celular con WhatsApp</label>
                    <div class="flex">
                        <span class="grid place-items-center rounded-l-sm border border-r-0 border-borde bg-stone-100 px-3 text-apagado">+51</span>
                        <input id="cliente_telefono" name="cliente_telefono" value="{{ old('cliente_telefono') }}" required inputmode="numeric" autocomplete="tel-national"
                               pattern="9[0-9 ]{8,10}" placeholder="987 654 321" class="entrada rounded-l-none">
                    </div>
                </div>
                <div class="sm:col-span-2">
                    <label for="notas" class="mb-1.5 block text-sm text-secundario">Algo que debamos saber <span class="text-apagado">(opcional)</span></label>
                    <textarea id="notas" name="notas" rows="2" maxlength="300" placeholder="Por ejemplo: quiero el mismo corte de la última vez" class="entrada">{{ old('notas') }}</textarea>
                </div>
            </div>
        </fieldset>

        {{-- Resumen fijo abajo --}}
        <div class="fixed inset-x-0 bottom-0 z-20 border-t border-borde bg-fondo/95 backdrop-blur">
            <div class="mx-auto flex max-w-3xl items-center gap-4 px-5 py-4 sm:px-8">
                <div class="min-w-0 flex-1">
                    <p id="resumen" class="truncate font-display text-xl uppercase">Aún no eliges un horario</p>
                    <p id="resumen-detalle" class="truncate text-sm text-apagado"></p>
                </div>
                <button type="submit" id="btn-reservar" class="boton-rojo shrink-0" disabled>Reservar</button>
            </div>
        </div>
    </form>

    @vite('resources/js/reservar.js')
</x-layouts.publico>
