(() => {
    'use strict';
    const actividad = document.getElementById('actividad_id');
    const catalogo = document.getElementById('gv-catalogo-habitos');
    if (!actividad || !catalogo) return;

    const cantidad = document.getElementById('cantidad');
    const etiqueta = document.getElementById('gv-cantidad-etiqueta');
    const ayuda = document.getElementById('unidad-ayuda');
    const salida = document.getElementById('litros-previos');
    const buscador = document.getElementById('gv-buscar-actividad');
    const estado = document.getElementById('gv-estado-busqueda');
    const elegido = document.getElementById('gv-actividad-elegida');
    const vacio = document.getElementById('gv-sin-actividades');
    const contenedorTipo = document.getElementById('gv-tipo-contenedor');
    const tipo = document.getElementById('gv-tipo-actividad');
    const filas = Array.from(catalogo.querySelectorAll('button[data-grupo]'));
    const variantes = Array.from(actividad.options).filter(opcion => opcion.value);
    const normalizar = texto => texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    const nombresUnidad = {
        minuto: ['Duración', 'minutos', 'Ejemplo: 10 minutos'],
        ciclo: ['Número de ciclos', 'ciclos', 'Ejemplo: 2 ciclos'],
        descarga: ['Número de descargas', 'descargas', 'Ejemplo: 3 descargas'],
        cubeta: ['Número de cubetas', 'cubetas', 'Ejemplo: 2 cubetas'],
        recipiente: ['Número de recipientes', 'recipientes', 'Ejemplo: 1 recipiente'],
        regadera: ['Número de regaderas', 'regaderas', 'Ejemplo: 2 regaderas'],
        llenado: ['Número de llenados', 'llenados', 'Ejemplo: 1 llenado'],
        litro: ['Litros consumidos', 'litros', 'Ejemplo: 85 litros'],
    };
    let grupoActual = '';

    function filtrar() {
        const palabras = normalizar(buscador.value).split(/\s+/).filter(Boolean);
        let visibles = 0;
        filas.forEach(fila => {
            const texto = normalizar(fila.dataset.buscar || fila.textContent);
            fila.hidden = !palabras.every(palabra => texto.includes(palabra));
            if (!fila.hidden) visibles++;
        });
        vacio.hidden = visibles !== 0;
        estado.textContent = `${visibles} de ${filas.length} actividades`;
    }

    function mostrar() {
        const opcion = actividad.selectedOptions[0];
        const seleccionada = Boolean(opcion?.value);
        const unidad = opcion?.dataset.unidad || 'minuto';
        const tasa = Number(opcion?.dataset.tasa);
        const referencia = Number(opcion?.dataset.referencia);
        const real = seleccionada && unidad === 'litro' && tasa === 1 && referencia === 0;
        const campos = nombresUnidad[unidad] || [`Cantidad (${unidad})`, unidad, `Cantidad en ${unidad}`];
        etiqueta.textContent = seleccionada ? campos[0] : 'Duración';
        cantidad.placeholder = seleccionada ? campos[2] : 'Ejemplo: 10 minutos';
        if (!seleccionada) {
            ayuda.textContent = grupoActual ? 'Selecciona primero el tipo de actividad.' : 'Selecciona una actividad para conocer la unidad de captura.';
        } else if (real) {
            ayuda.textContent = 'Introduce los litros totales que consumiste. Si fueron varios ciclos, suma sus litros. Máximo 1,000 L por registro.';
        } else {
            ayuda.textContent = `Cantidad en ${campos[1]}. Consumo estimado: ${tasa} L/${unidad}.` + (referencia > 0 ? ` Referencia eficiente: ${referencia} ${campos[1]}.` : ' Sin referencia de ahorro definida.');
        }
        const valor = Number(cantidad.value);
        if (!seleccionada || cantidad.value === '' || !Number.isFinite(valor) || valor < 0.01 || valor > 1000) {
            salida.textContent = real ? 'Introduce los litros consumidos (0.01 a 1,000 L).' : 'Indica actividad, tipo y cantidad para calcular.';
            return;
        }
        const litros = valor * tasa;
        const ahorro = Math.max(0, referencia - valor) * tasa;
        salida.textContent = real ? `${litros.toFixed(2)} L de consumo ingresado por el usuario.` : `${litros.toFixed(2)} litros estimados · Ahorro frente a la referencia eficiente: ${ahorro.toFixed(2)} L.`;
    }

    function seleccionarGrupo(grupo, idPreferido = '', limpiar = false) {
        const opciones = variantes.filter(opcion => opcion.dataset.grupo === grupo);
        const filaActiva = filas.find(fila => fila.dataset.grupo === grupo);
        grupoActual = opciones.length ? grupo : '';
        filas.forEach(fila => fila.setAttribute('aria-pressed', String(fila.dataset.grupo === grupoActual)));
        tipo.replaceChildren(new Option('Selecciona el tipo', ''));
        opciones.forEach(opcion => tipo.add(new Option(opcion.textContent.trim(), opcion.value)));
        const multiple = opciones.length > 1;
        contenedorTipo.hidden = !multiple;
        tipo.disabled = !multiple;
        tipo.required = multiple;
        const elegida = opciones.some(opcion => opcion.value === idPreferido) ? idPreferido : (opciones.length === 1 ? opciones[0].value : '');
        tipo.value = elegida;
        if (limpiar && actividad.value !== elegida) cantidad.value = '';
        actividad.value = elegida;
        elegido.textContent = filaActiva ? `Actividad seleccionada: ${filaActiva.querySelector('.gv-fila-nombre').textContent}${multiple && !elegida ? ' · Elige un tipo.' : ''}` : 'Selecciona una actividad.';
        mostrar();
    }

    function sincronizar() {
        const opcion = actividad.selectedOptions[0];
        seleccionarGrupo(opcion?.dataset.grupo || '', opcion?.value || '');
    }

    filas.forEach(fila => fila.addEventListener('click', () => {
        if (grupoActual === fila.dataset.grupo) return;
        seleccionarGrupo(fila.dataset.grupo, '', true);
    }));
    tipo.addEventListener('change', () => {
        if (actividad.value !== tipo.value) cantidad.value = '';
        actividad.value = tipo.value;
        const fila = filas.find(f => f.dataset.grupo === grupoActual);
        elegido.textContent = `Actividad seleccionada: ${fila?.querySelector('.gv-fila-nombre').textContent || ''}${tipo.value ? '' : ' · Elige un tipo.'}`;
        mostrar();
    });
    buscador.addEventListener('input', filtrar);
    buscador.addEventListener('keydown', evento => {
        if (evento.key === 'Enter') evento.preventDefault();
    });
    cantidad.addEventListener('input', mostrar);
    actividad.addEventListener('change', sincronizar);
    actividad.addEventListener('invalid', () => {
        if (grupoActual && !contenedorTipo.hidden) tipo.focus();
        else buscador.focus();
    });
    actividad.form.addEventListener('reset', () => requestAnimationFrame(() => {
        buscador.value = '';
        filtrar();
        sincronizar();
    }));
    // Mejora progresiva: si el script no carga, el selector nativo queda disponible.
    sincronizar();
    filtrar();
    actividad.classList.add('gv-activity-native');
    actividad.tabIndex = -1;
    catalogo.hidden = false;
})();
