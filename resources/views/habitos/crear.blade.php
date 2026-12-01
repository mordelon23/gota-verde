@extends('layouts.app')

@section('titulo', 'Registrar hábito')

@section('contenido')
@php
    // El agrupamiento es exclusivamente de presentación. Cada variante conserva su ID real.
    $catalogo = $actividades->toBase()->reject(fn ($a) => in_array($a->clave, config('catalogo_habitos.retiradas', []), true))->keyBy('clave');
    $gruposHabito = collect();
    $usadas = collect();
    foreach (config('catalogo_habitos.grupos', []) as $claveGrupo => $grupo) {
        $variantes = collect($grupo['claves'])->map(fn ($clave) => $catalogo->get($clave))->filter()->values();
        if ($variantes->isEmpty()) {
            continue;
        }
        $gruposHabito->push(['id' => $claveGrupo, 'nombre' => $grupo['nombre'], 'buscar' => $grupo['buscar'], 'variantes' => $variantes]);
        $usadas = $usadas->merge($variantes->pluck('clave'));
    }
    // Las actividades nuevas creadas desde administración siguen apareciendo.
    foreach ($catalogo->except($usadas->all()) as $actividadPersonalizada) {
        $gruposHabito->push(['id' => 'actividad-'.$actividadPersonalizada->id, 'nombre' => $actividadPersonalizada->nombre, 'buscar' => '', 'variantes' => collect([$actividadPersonalizada])]);
    }
    $gruposHabito = $gruposHabito->sortBy('nombre', SORT_NATURAL | SORT_FLAG_CASE)->values();
@endphp
<div class="gv-botanical-heading gv-habit-heading">
@include('partials.artwork', ['recurso' => 'rama', 'claseIlustracion' => 'gv-botanical-art gv-art-habit'])
@include('partials.screen-heading', ['simbolo' => 'plus', 'encabezado' => 'Registrar un hábito', 'detalle' => 'Anota lo que hiciste en casa y consulta su consumo y ahorro estimados.'])
</div>
<div class="gv-registration gv-habit-layout">
    <section class="gv-card gv-form-panel">
        <div class="gv-header gv-habit-house">
            <div class="gv-home-inline">@include('partials.home-photo', ['hogar' => $vivienda]) <strong>{{ $vivienda->alias }}</strong></div>
            @include('partials.selector-vivienda', ['destino' => 'habitos'])
        </div>
        @if ($gruposHabito->isEmpty())
            <div class="rounded-xl bg-amber-50 p-5 text-sm leading-7 text-amber-900">
                No hay actividades disponibles. Ejecuta <code class="rounded bg-amber-100 px-2 py-1">php artisan db:seed --class=ActividadInicialSeeder</code> en la terminal del proyecto.
            </div>
            <div class="gv-return gv-actions-between"><a class="gv-btn alt" href="{{ route('dashboard') }}">Volver al inicio</a></div>
        @else
            <form method="POST" action="{{ route('habitos.store') }}" class="gv-habit-form" @unless(session('duplicado')) data-limpiar-formulario @endunless autocomplete="off">
                @csrf
                @if (session('duplicado'))
                    @php($dup = session('duplicado'))
                    <div class="gv-confirm" role="alert">
                        <p class="mb-3 text-sm">Ya registraste <strong>{{ $dup['actividad'] }}</strong> ese día ({{ $dup['cantidad'] }} {{ $dup['unidad'] }}{{ $dup['cantidad'] != 1 ? 's' : '' }}). ¿Qué quieres hacer?</p>
                        <div class="gv-actions">
                            <button type="submit" name="duplicado" value="sumar" class="gv-btn sm">Sumarlo al registro existente</button>
                            <button type="submit" name="duplicado" value="separado" class="gv-btn sm alt">Guardar como registro aparte</button>
                        </div>
                    </div>
                @endif
                <div class="gv-habit-catalog-field">
                    <label id="gv-actividad-etiqueta" for="actividad_id" class="mb-2 block text-sm font-semibold">Actividad</label>
                    {{-- El selector nativo sigue siendo el campo enviado al servidor y es el respaldo sin JS. --}}
                    <select id="actividad_id" name="actividad_id" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 focus:border-[#2E7D6B] focus:outline-none">
                        <option value="">Selecciona una actividad</option>
                        @foreach ($gruposHabito as $grupo)
                            <optgroup label="{{ $grupo['nombre'] }}">
                                @foreach ($grupo['variantes'] as $actividad)
                                    <option value="{{ $actividad->id }}" data-grupo="{{ $grupo['id'] }}" data-nombre="{{ $actividad->nombre }}" data-unidad="{{ $actividad->unidad }}" data-tasa="{{ $actividad->litros_por_unidad }}" data-referencia="{{ $actividad->referencia_eficiente }}" @selected((string)old('actividad_id') === (string)$actividad->id)>{{ $actividad->nombre }} ({{ number_format((float) $actividad->litros_por_unidad, 2) }} L/{{ $actividad->unidad }})</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <div id="gv-catalogo-habitos" class="gv-catalogo-habitos" hidden>
                        <label for="gv-buscar-actividad" class="gv-habit-visually-hidden">Buscar actividad</label>
                        <div class="gv-habit-search">
                            <svg class="gv-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 4.5 4.5"/></svg>
                            <input type="search" id="gv-buscar-actividad" placeholder="Buscar actividad…" class="gv-habit-control" autocomplete="off" aria-controls="gv-lista-actividades">
                        </div>
                        <div class="gv-catalogo-estado gv-label" id="gv-estado-busqueda" aria-live="polite"></div>
                        <div id="gv-lista-actividades" class="gv-lista-actividades" role="group" aria-labelledby="gv-actividad-etiqueta" tabindex="0">
                            @foreach($gruposHabito as $grupo)
                                <button type="button" class="gv-fila-actividad" data-grupo="{{ $grupo['id'] }}" data-buscar="{{ $grupo['nombre'].' '.$grupo['buscar'].' '.$grupo['variantes']->pluck('nombre')->implode(' ') }}" aria-pressed="false">
                                    @include('partials.activity-icon', ['activityKey' => $grupo['variantes']->first()->clave])
                                    <span class="gv-fila-nombre">{{ $grupo['nombre'] }}</span>
                                    @if($grupo['variantes']->count() > 1)<span class="gv-fila-tipos">{{ $grupo['variantes']->count() }} tipos</span>@endif
                                </button>
                            @endforeach
                            <p id="gv-sin-actividades" class="gv-label gv-catalogo-vacio" hidden>No se encontraron actividades.</p>
                        </div>
                        <p id="gv-actividad-elegida" class="gv-label gv-catalogo-estado" aria-live="polite">Selecciona una actividad.</p>
                        <div id="gv-tipo-contenedor" class="gv-tipo-actividad" hidden>
                            <label for="gv-tipo-actividad" class="mb-2 block text-sm font-semibold">Tipo de actividad</label>
                            <select id="gv-tipo-actividad" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 focus:border-[#2E7D6B] focus:outline-none"></select>
                        </div>
                    </div>
                </div>
                <div class="gv-forms gv-habit-fields">
                    <div class="gv-habit-field">
                        <label id="gv-cantidad-etiqueta" for="cantidad" class="mb-2 block text-sm font-semibold">Duración</label>
                        <input id="cantidad" name="cantidad" type="number" min="0.01" max="1000" step="0.01" required placeholder="Ejemplo: 10 minutos" value="{{ old('cantidad') }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#2E7D6B] focus:outline-none" aria-describedby="unidad-ayuda">
                        <p class="mt-2 text-xs text-slate-500" id="unidad-ayuda">La unidad depende de la actividad (minutos, ciclos, litros, etc.).</p>
                    </div>
                    <div class="gv-habit-field">
                        <label for="fecha" class="mb-2 block text-sm font-semibold">Fecha de la actividad</label>
                        <input id="fecha" name="fecha" type="date" max="{{ now()->toDateString() }}" required value="{{ old('fecha', now()->toDateString()) }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#2E7D6B] focus:outline-none">
                    </div>
                </div>
                <div id="estimacion-visual" aria-live="polite" class="gv-estimation">
                    <strong>Vista previa:</strong> <span id="litros-previos">Indica actividad y cantidad para calcular.</span>
                </div>
                <div class="gv-actions gv-actions-between">
                    <a class="gv-btn alt" href="{{ route('dashboard') }}">Volver al inicio</a>
                    <button type="submit" class="gv-btn gv-right">Guardar hábito</button>
                </div>
            </form>
            <style>
                /* Estilos locales: no dependen de que Vite haya recompilado Tailwind. */
                .gv-habit-form {
                    display: grid;
                    gap: 22px;
                    min-width: 0;
                    margin-top: 20px;
                }
                .gv-habit-form > *, .gv-habit-form .gv-habit-field { min-width: 0; }
                .gv-habit-form label {
                    display: block;
                    margin: 0 0 8px;
                    font-size: .95rem;
                    font-weight: 650;
                    line-height: 1.35;
                    color: var(--nav, #414d32);
                }
                .gv-habit-form .gv-habit-visually-hidden {
                    position: absolute; width: 1px; height: 1px; padding: 0;
                    margin: -1px; overflow: hidden; clip-path: inset(50%); white-space: nowrap;
                }
                .gv-habit-form input:is([type="search"], [type="number"], [type="date"]),
                .gv-habit-form select:not(.gv-activity-native) {
                    display: block;
                    box-sizing: border-box;
                    width: 100%;
                    max-width: 100%;
                    min-width: 0;
                    min-height: 50px;
                    padding: 12px 15px;
                    margin: 0;
                    border: 1px solid #a8b598;
                    border-radius: 12px;
                    background: var(--surface, #fff);
                    color: var(--nav, #414d32);
                    font: inherit;
                    font-size: .95rem;
                    line-height: 1.4;
                    box-shadow: none;
                    transition: border-color .15s ease, box-shadow .15s ease;
                }
                .gv-habit-form select:not(.gv-activity-native) { padding-right: 34px; text-overflow: ellipsis; }
                .gv-habit-form input::placeholder { color: #737d6d; opacity: 1; }
                .gv-habit-form input:is([type="search"], [type="number"], [type="date"]):focus,
                .gv-habit-form select:not(.gv-activity-native):focus {
                    border-color: #61784e;
                    outline: none;
                    box-shadow: 0 0 0 3px rgba(97, 120, 78, .18);
                }
                .gv-habit-form .gv-habit-search { position: relative; width: 100%; }
                .gv-habit-form .gv-habit-search input { padding-left: 45px; }
                .gv-habit-search .gv-search-icon {
                    position: absolute; top: 50%; left: 15px; transform: translateY(-50%);
                    width: 20px; height: 20px; color: #617451; pointer-events: none;
                }
                .gv-catalogo-habitos[hidden], .gv-catalogo-habitos [hidden] { display: none !important; }
                .gv-catalogo-estado { margin: 10px 0; font-size: .85rem; line-height: 1.45; }
                .gv-lista-actividades {
                    display: flex; flex-direction: column; gap: 0; max-height: 320px;
                    overflow-y: auto; overscroll-behavior: contain; border: 1px solid #a8b598;
                    border-radius: 12px; background: var(--surface, #fff); scrollbar-width: thin;
                }
                .gv-fila-actividad { display: flex; flex: 0 0 auto; align-items: center; gap: 14px; min-height: 54px; width: 100%; padding: 12px 14px; border: 0; border-bottom: 1px solid var(--line, #dce1d4); text-align: left; background: transparent; color: #414d32; cursor: pointer; }
                .gv-fila-actividad:last-of-type { border-bottom: 0; }
                .gv-fila-actividad .gv-icon { width: 27px; height: 27px; flex: 0 0 27px; }
                .gv-fila-nombre { flex: 1; min-width: 0; overflow-wrap: anywhere; }
                .gv-fila-tipos { flex: 0 0 auto; color: #57634b; font-size: .78rem; font-weight: 400; }
                .gv-fila-actividad:hover { background: var(--surface-soft, #f0f1e6); }
                .gv-fila-actividad[aria-pressed="true"] { background: #e8ebd9; font-weight: 750; box-shadow: inset 3px 0 #414d32; }
                .gv-fila-actividad:focus-visible, .gv-lista-actividades:focus-visible { outline: 2px solid #414d32; outline-offset: -2px; }
                .gv-catalogo-vacio { padding: 16px; }
                .gv-habit-form #gv-actividad-elegida {
                    margin: 12px 0 0;
                    padding: 10px 12px;
                    border: 1px solid var(--line, #dce1d4);
                    border-radius: 10px;
                    background: var(--surface-soft, #f0f1e6);
                    color: #414d32;
                    overflow-wrap: anywhere;
                }
                .gv-habit-form .gv-tipo-actividad { margin-top: 20px; min-width: 0; }
                .gv-habit-form .gv-habit-fields {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr));
                    gap: 20px;
                    align-items: start;
                    margin: 0;
                    padding: 0;
                }
                .gv-habit-form #unidad-ayuda {
                    margin: 8px 0 0;
                    color: #65725f;
                    font-size: .83rem;
                    line-height: 1.55;
                    overflow-wrap: anywhere;
                }
                .gv-habit-form #estimacion-visual { padding: 15px 16px; line-height: 1.5; }
                .gv-habit-form > .gv-actions-between { margin: 0; gap: 12px; }
                @media (max-width: 600px) {
                    .gv-habit-form { gap: 18px; }
                    .gv-habit-form .gv-habit-fields { grid-template-columns: minmax(0, 1fr); gap: 16px; }
                    .gv-lista-actividades { max-height: 270px; }
                    .gv-fila-actividad { padding: 10px; gap: 10px; }
                }
            </style>
            <script src="{{ asset('js/habitos-catalogo.js') }}?v={{ filemtime(public_path('js/habitos-catalogo.js')) }}" defer></script>
        @endif
    </section>
    <aside class="gv-habit-aside">
        <section class="gv-card gv-form-guide">@include('partials.icon', ['icon' => 'drop'])
            <h2>¿Cómo calculamos los litros?</h2><p>Selecciona una actividad y su tipo, si corresponde. Para las estimaciones multiplicamos la cantidad por los litros de referencia de la actividad. Si conoces el volumen real y eliges una opción de litros conocidos, escribe el total consumido. Si existe una referencia eficiente, la diferencia positiva cuenta como ahorro. El consumo estimado depende de tus equipos y de la presión del agua.</p>
        </section>
        @include('partials.recompensas')
    </aside>
</div>
@endsection
