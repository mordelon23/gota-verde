@php
    $ordenarConsumo = fn ($registros) => $registros->groupBy('actividad_id')
        ->map(fn ($grupo) => ['nombre' => $grupo->first()['actividad'], 'litros' => (float) $grupo->sum('total')])
        ->sortByDesc('litros');
    $consumoSemanal = $ordenarConsumo($series);
    $escala = max(1, (float) $consumoSemanal->max('litros'));
    $periodos = collect(['semana' => $consumoSemanal])->union(
        $dias->mapWithKeys(fn ($dia) => [$dia->toDateString() => $ordenarConsumo($series->where('fecha', $dia->toDateString()))])
    );
    $formatearLitros = fn ($litros) => rtrim(rtrim(number_format($litros, 2, '.', ','), '0'), '.');
@endphp

<section class="gv-card gv-home-chart" aria-labelledby="consumo-actividad-titulo">
    <div class="gv-header">
        <div>
            <h2 id="consumo-actividad-titulo">Consumo de agua</h2>
            <p class="gv-label">Litros por actividad</p>
        </div>
        <div class="gv-consumo-periodos" role="group" aria-label="Periodo de consumo" hidden>
            <button type="button" data-periodo="semana" aria-pressed="true">Esta semana</button>
            <button type="button" data-periodo="dia" aria-pressed="false">Por día</button>
        </div>
    </div>
    <label class="gv-consumo-selector" hidden>Día de la semana
        <select class="gv-select">
            @foreach($dias as $dia)
                <option value="{{ $dia->toDateString() }}" @selected($dia->isToday())>{{ ucfirst($dia->locale('es')->isoFormat('dddd D')) }}</option>
            @endforeach
        </select>
    </label>
    <div aria-live="polite">
        @foreach($periodos as $periodo => $actividadesDelPeriodo)
            <div data-consumo-periodo="{{ $periodo }}" @if($periodo !== 'semana') hidden @endif>
                <p class="gv-consumo-total"><strong>{{ $formatearLitros($actividadesDelPeriodo->sum('litros')) }} L</strong> en total</p>
                @if($actividadesDelPeriodo->isEmpty())
                    <p class="gv-label">{{ $periodo === 'semana' ? 'Sin registros esta semana.' : 'Sin registros ese día.' }}</p>
                @else
                    <ul class="gv-consumo-lista" aria-label="Consumo por actividad">
                        @foreach($actividadesDelPeriodo as $actividad)
                            <li>
                                <div><span>{{ $actividad['nombre'] }}</span><strong>{{ $formatearLitros($actividad['litros']) }} L</strong></div>
                                <div class="gv-consumo-barra" aria-hidden="true"><span style="width:{{ $actividad['litros'] / $escala * 100 }}%"></span></div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </div>
</section>
<script>
    (() => {
        const grafica = document.querySelector('.gv-home-chart');
        const controles = grafica.querySelector('.gv-consumo-periodos');
        const botones = controles.querySelectorAll('button');
        const selector = grafica.querySelector('.gv-consumo-selector');
        const dia = selector.querySelector('select');
        const paneles = grafica.querySelectorAll('[data-consumo-periodo]');
        let modo = 'semana';

        const mostrar = () => {
            selector.hidden = modo === 'semana';
            const periodo = modo === 'semana' ? modo : dia.value;
            botones.forEach((boton) => boton.setAttribute('aria-pressed', String(boton.dataset.periodo === modo)));
            paneles.forEach((panel) => { panel.hidden = panel.dataset.consumoPeriodo !== periodo; });
        };

        botones.forEach((boton) => boton.addEventListener('click', () => {
            modo = boton.dataset.periodo;
            mostrar();
        }));
        dia.addEventListener('change', mostrar);
        controles.hidden = false;
    })();
</script>
