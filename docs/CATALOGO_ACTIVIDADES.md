# Catálogo de actividades agrupado (GotaVerde)

Revisión compatible con la rama `camdios-interfaz` (base del formulario: `a743a028`) y con el catálogo ampliado anterior. No requiere una migración ni cambia el controlador de hábitos, la fórmula del estimador, las rutas, las metas o la gamificación.

## Instalación

1. En la copia de trabajo, guardar cualquier modificación pendiente y respaldar la base de datos. Confirmar la rama con `git branch --show-current` y revisar `git status`.
2. Copiar los archivos del ZIP a la raíz del proyecto, manteniendo las rutas. Revisar antes de sobrescribir cualquier cambio local en estos archivos.
3. Ejecutar `php artisan optimize:clear` para cargar la nueva configuración y las vistas.
4. Ejecutar `php artisan db:seed --class=ActividadInicialSeeder`. Usar `--force` únicamente si la instalación de producción ha sido aprobada y respaldada.
5. Abrir Registrar hábito y recargar la página (Ctrl+F5). No requiere recompilar Vite para este script público; si el proyecto necesita compilar recursos por otra actualización, usar `npm run build`.
6. En una base aislada, ejecutar `php artisan test tests/Feature/CatalogoActividadesTest.php` y luego `php artisan test`. No ejecutar pruebas que usan RefreshDatabase sobre una base con datos reales.

## Catálogo

17 actividades principales: ducha, inodoro, lavado de manos, lavarse la cara, cepillado de dientes, baño en tina, lavar ropa, lavar trastes, lavar frutas y verduras, agua para cocinar, limpieza doméstica, lavar patio, bañar mascota, riego, lavar vehículo, llenado de alberca y otro consumo de agua. Contienen 41 variantes activas de referencia, salvo las desactivaciones realizadas por el administrador. Las actividades personalizadas adicionales permanecen visibles.

- Inodoro: 4, 5, 6 o 12 litros por descarga.
- Lavar ropa: cuatro capacidades de lavadora frontal y cuatro superior, lavado manual con cubeta y consumo conocido. Los coeficientes de lavadora son estimaciones por ciclo: frontal 40, 50, 65 y 80 L; superior 65, 90, 120 y 150 L. Capacidad nominal: hasta 9, 10–14, 15–19 y 20 kg o más.
- Lavar trastes: llave abierta, recipiente de 10 L y lavavajillas convencional/eficiente.
- Limpieza: limpieza general, trapeado y limpieza del baño.
- Patio, mascota, riego y vehículos: los métodos anteriores quedan como variantes.

Las actividades con `unidad=litro`, tasa 1 y referencia 0 permiten introducir directamente el volumen total consumido. Aplica a lavadora con consumo conocido, agua para cocinar, riego por goteo, llenado de alberca y otro consumo. Para varios ciclos de una lavadora, sumar los litros y escribir el total. Se conserva el límite del controlador de 1,000 unidades por registro; cantidades mayores se deben dividir en registros separados, no sumarlos al anterior. No se aumenta ese límite ni se cambia la fórmula para mantener la compatibilidad solicitada.

## Conservación de datos

El seeder ya no crea `agua_beber`, `agua_mascota`, `afeitado` ni `lavado_alimentos_recipiente`. Si existen, las desactiva con `activa=false`. No se eliminan filas, IDs, registros históricos ni metas existentes. Las otras actividades conservan los coeficientes y estados ya configurados por el administrador mediante `firstOrCreate`. El catálogo de administración y el selector de metas conservan las variantes individuales porque se basan en el identificador real. La agrupación visual es exclusiva de Registrar hábito. Las cuatro actividades retiradas no deben volver a activarse desde administración; el seeder volvería a desactivarlas.

## Interfaz

El archivo `config/catalogo_habitos.php` define los grupos, alias para búsqueda y claves retiradas. La vista `resources/views/habitos/crear.blade.php` muestra una sola columna desplazable con buscador que ignora mayúsculas y acentos. Al seleccionar un grupo con varias opciones, exige seleccionar un tipo; el selector nativo sigue enviando `actividad_id` y el campo numérico `cantidad`. El archivo `public/js/habitos-catalogo.js` actualiza las etiquetas, los ejemplos y el cálculo previo, sin modificar la estimación del servidor. Duración se usa para minutos, mientras que las demás unidades utilizan etiquetas específicas. Si JavaScript no carga, se puede seleccionar una variante desde el selector nativo agrupado. Los estilos nuevos están limitados a esta vista.

## Verificaciones

- Seleccionar Inodoro, tipo de 4 L y 3 descargas: vista previa 12 L.
- Buscar lavadora y seleccionar carga superior de 20 kg o más: 2 ciclos = 300 L estimados con coeficientes iniciales.
- Elegir lavadora con consumo conocido: 137.5 L = 137.5 L registrados, 0 L de ahorro.
- Seleccionar ducha durante 3 minutos: con los coeficientes iniciales, 30 L consumidos y 20 L de ahorro; no se altera la fórmula existente.
- Buscar con o sin acentos, consultar resultados vacíos, cambiar de variante, comprobar que la cantidad se limpia cuando se cambia la actividad, y revisar en móvil.
- Registrar una actividad duplicada y verificar que se conserva la selección y el importe al solicitar confirmación. Confirmar que los registros históricos y las metas siguen siendo accesibles.
- Verificar que las actividades retiradas no estén disponibles para nuevas capturas.

Se comprobó la sintaxis PHP de la configuración, el seeder y las pruebas, así como la sintaxis JS. Se ejecutaron verificaciones del JavaScript en Chromium sobre un formulario HTML de prueba equivalente, incluyendo envío de los campos, filtrado, cálculo, reinicio y recuperación de valores anteriores. No se ejecutó Laravel ni Pest en una instalación completa: deben comprobarse allí antes de publicar.
