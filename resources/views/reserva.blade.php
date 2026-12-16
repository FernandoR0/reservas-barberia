<x-layouts.publico titulo="Reserva {{ $reserva->codigo }}">
    <section class="mx-auto max-w-lg px-5 py-14 sm:px-8">
        <div class="border-2 border-primario bg-tarjeta shadow-[8px_8px_0_var(--color-acento)]">
            <div>
                <div class="px-6 pb-8 pt-10 text-center">
                    <p class="text-xs font-extrabold uppercase tracking-[.18em] text-acento">Te esperamos</p>
                    <h1 class="titular mt-2 text-5xl">Tu hora está<br>reservada</h1>
                    <p class="mt-6 text-sm text-apagado">Código de reserva</p>
                    <p class="mt-1 inline-block bg-primario px-4 py-2 font-display text-5xl tracking-[.15em] text-white">{{ $reserva->codigo }}</p>
                </div>

                <dl class="mx-6 divide-y divide-borde border-y border-borde text-[15px]">
                    @foreach ([
                        'Servicio' => $reserva->servicio->nombre,
                        'Barbero' => $reserva->barbero->nombre,
                        'Día' => ucfirst($reserva->inicia_en->locale('es')->translatedFormat('l j \d\e F')),
                        'Hora' => $reserva->inicia_en->format('g:i a').' a '.$reserva->termina_en->format('g:i a'),
                        'Total' => 'S/ '.number_format($reserva->precio, 2),
                        'A nombre de' => $reserva->cliente_nombre,
                    ] as $dato => $valor)
                        <div class="flex justify-between gap-4 py-3">
                            <dt class="text-apagado">{{ $dato }}</dt>
                            <dd class="text-right">{{ $valor }}</dd>
                        </div>
                    @endforeach
                </dl>

                <div class="space-y-3 px-6 py-8">
                    <p class="text-[15px] leading-relaxed text-secundario">Tu reserva queda pendiente hasta que la confirmemos. Envíanos el mensaje por WhatsApp y te respondemos al momento.</p>
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="inline-flex w-full items-center justify-center gap-2 min-h-12 bg-[#1f9d55] px-6 text-sm font-extrabold uppercase tracking-[.14em] text-white transition hover:bg-[#188046]">
                        <svg viewBox="0 0 24 24" class="size-5" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.3.5-.4.4c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.4 2.4 1.5.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.2.1.7-.1 1.1Z"/></svg>
                        Confirmar por WhatsApp
                    </a>
                    <a href="{{ route('inicio') }}" class="boton-linea w-full">Volver al inicio</a>
                </div>
            </div>
        </div>
        <p class="mt-5 text-center text-sm text-apagado">Guarda tu código. Si necesitas cambiar la hora, escríbenos por WhatsApp.</p>
    </section>
</x-layouts.publico>
