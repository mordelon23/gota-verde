<?php

namespace Database\Seeders;

use App\Models\Actividad;
use Illuminate\Database\Seeder;

class ActividadInicialSeeder extends Seeder
{
    /**
     * Catálogo de actividades. Las tasas son estimaciones editables, no mediciones.
     * Se conservan los cinco registros originales. firstOrCreate no sobrescribe
     * ajustes del administrador ni reactiva actividades existentes desactivadas.
     * Las nuevas actividades usan referencia 0 para no atribuir un ahorro sin
     * una comparación válida. Consultar docs/CATALOGO_ACTIVIDADES.md.
     */
    public function run(): void
    {
        $actividades = [
            // Catálogo original: no modificar claves, tasas ni referencias.
            ['clave' => 'ducha', 'nombre' => 'Ducha', 'unidad' => 'minuto', 'litros_por_unidad' => 10, 'referencia_eficiente' => 5],
            ['clave' => 'lavado_trastes', 'nombre' => 'Lavar trastes (llave abierta)', 'unidad' => 'minuto', 'litros_por_unidad' => 8, 'referencia_eficiente' => 5],
            ['clave' => 'cepillado_dientes', 'nombre' => 'Cepillado de dientes (llave abierta)', 'unidad' => 'minuto', 'litros_por_unidad' => 6, 'referencia_eficiente' => 1],
            ['clave' => 'lavado_manos', 'nombre' => 'Lavado de manos', 'unidad' => 'minuto', 'litros_por_unidad' => 6, 'referencia_eficiente' => 1],
            ['clave' => 'riego', 'nombre' => 'Riego con manguera', 'unidad' => 'minuto', 'litros_por_unidad' => 12, 'referencia_eficiente' => 5],

            // Higiene y sanitario.
            ['clave' => 'uso_inodoro', 'nombre' => 'Inodoro estándar (6 L)', 'unidad' => 'descarga', 'litros_por_unidad' => 6, 'referencia_eficiente' => 0],
            ['clave' => 'inodoro_eficiente_4l', 'nombre' => 'Inodoro eficiente (4 L)', 'unidad' => 'descarga', 'litros_por_unidad' => 4, 'referencia_eficiente' => 0],
            ['clave' => 'inodoro_eficiente_5l', 'nombre' => 'Inodoro eficiente (5 L)', 'unidad' => 'descarga', 'litros_por_unidad' => 5, 'referencia_eficiente' => 0],
            ['clave' => 'inodoro_antiguo', 'nombre' => 'Inodoro antiguo (12 L)', 'unidad' => 'descarga', 'litros_por_unidad' => 12, 'referencia_eficiente' => 0],
            ['clave' => 'bano_tina', 'nombre' => 'Baño en tina (llenado estimado)', 'unidad' => 'llenado', 'litros_por_unidad' => 120, 'referencia_eficiente' => 0],
            ['clave' => 'lavado_cara', 'nombre' => 'Lavarse la cara (llave abierta)', 'unidad' => 'minuto', 'litros_por_unidad' => 6, 'referencia_eficiente' => 0],

            // Lavado de ropa.
            ['clave' => 'lavadora_frontal_hasta9', 'nombre' => 'Lavadora carga frontal (hasta 9 kg)', 'unidad' => 'ciclo', 'litros_por_unidad' => 40, 'referencia_eficiente' => 0],
            ['clave' => 'lavadora_frontal_10_14', 'nombre' => 'Lavadora carga frontal (10–14 kg)', 'unidad' => 'ciclo', 'litros_por_unidad' => 50, 'referencia_eficiente' => 0],
            ['clave' => 'lavadora_frontal_15_19', 'nombre' => 'Lavadora carga frontal (15–19 kg)', 'unidad' => 'ciclo', 'litros_por_unidad' => 65, 'referencia_eficiente' => 0],
            ['clave' => 'lavadora_frontal_20_mas', 'nombre' => 'Lavadora carga frontal (20 kg o más)', 'unidad' => 'ciclo', 'litros_por_unidad' => 80, 'referencia_eficiente' => 0],
            ['clave' => 'lavadora_superior_hasta9', 'nombre' => 'Lavadora carga superior (hasta 9 kg)', 'unidad' => 'ciclo', 'litros_por_unidad' => 65, 'referencia_eficiente' => 0],
            ['clave' => 'lavadora_superior_10_14', 'nombre' => 'Lavadora carga superior (10–14 kg)', 'unidad' => 'ciclo', 'litros_por_unidad' => 90, 'referencia_eficiente' => 0],
            ['clave' => 'lavadora_superior_15_19', 'nombre' => 'Lavadora carga superior (15–19 kg)', 'unidad' => 'ciclo', 'litros_por_unidad' => 120, 'referencia_eficiente' => 0],
            ['clave' => 'lavadora_superior_20_mas', 'nombre' => 'Lavadora carga superior (20 kg o más)', 'unidad' => 'ciclo', 'litros_por_unidad' => 150, 'referencia_eficiente' => 0],
            ['clave' => 'lavado_ropa_mano', 'nombre' => 'Lavar ropa a mano (cubeta de 10 L)', 'unidad' => 'cubeta', 'litros_por_unidad' => 10, 'referencia_eficiente' => 0],
            ['clave' => 'lavadora_consumo_conocido', 'nombre' => 'Lavadora (litros reales por ciclo conocidos)', 'unidad' => 'litro', 'litros_por_unidad' => 1, 'referencia_eficiente' => 0],

            // Cocina.
            ['clave' => 'lavado_trastes_recipiente', 'nombre' => 'Lavar trastes con recipiente de 10 L', 'unidad' => 'recipiente', 'litros_por_unidad' => 10, 'referencia_eficiente' => 0],
            ['clave' => 'lavavajillas_eficiente', 'nombre' => 'Lavavajillas eficiente (ciclo estimado)', 'unidad' => 'ciclo', 'litros_por_unidad' => 13, 'referencia_eficiente' => 0],
            ['clave' => 'lavavajillas_convencional', 'nombre' => 'Lavavajillas convencional (ciclo estimado)', 'unidad' => 'ciclo', 'litros_por_unidad' => 20, 'referencia_eficiente' => 0],
            ['clave' => 'lavado_frutas_verduras', 'nombre' => 'Lavar frutas y verduras (llave abierta)', 'unidad' => 'minuto', 'litros_por_unidad' => 6, 'referencia_eficiente' => 0],
            ['clave' => 'agua_cocinar', 'nombre' => 'Agua para cocinar (volumen conocido)', 'unidad' => 'litro', 'litros_por_unidad' => 1, 'referencia_eficiente' => 0],

            // Limpieza y mascotas.
            ['clave' => 'trapeado', 'nombre' => 'Trapear pisos (cubeta de 10 L)', 'unidad' => 'cubeta', 'litros_por_unidad' => 10, 'referencia_eficiente' => 0],
            ['clave' => 'limpieza_domestica', 'nombre' => 'Limpieza doméstica (cubeta de 10 L)', 'unidad' => 'cubeta', 'litros_por_unidad' => 10, 'referencia_eficiente' => 0],
            ['clave' => 'limpieza_bano', 'nombre' => 'Limpiar baño (cubeta de 10 L)', 'unidad' => 'cubeta', 'litros_por_unidad' => 10, 'referencia_eficiente' => 0],
            ['clave' => 'lavado_patio', 'nombre' => 'Lavar patio con manguera', 'unidad' => 'minuto', 'litros_por_unidad' => 12, 'referencia_eficiente' => 0],
            ['clave' => 'lavado_patio_cubeta', 'nombre' => 'Lavar patio (cubeta de 10 L)', 'unidad' => 'cubeta', 'litros_por_unidad' => 10, 'referencia_eficiente' => 0],
            ['clave' => 'bano_mascota', 'nombre' => 'Bañar mascota con manguera', 'unidad' => 'minuto', 'litros_por_unidad' => 8, 'referencia_eficiente' => 0],
            ['clave' => 'lavado_mascota_recipiente', 'nombre' => 'Bañar mascota (recipiente de 10 L)', 'unidad' => 'recipiente', 'litros_por_unidad' => 10, 'referencia_eficiente' => 0],

            // Jardín y exterior.
            ['clave' => 'riego_plantas', 'nombre' => 'Riego con regadera de 5 L', 'unidad' => 'regadera', 'litros_por_unidad' => 5, 'referencia_eficiente' => 0],
            ['clave' => 'riego_cubeta', 'nombre' => 'Riego con cubeta de 10 L', 'unidad' => 'cubeta', 'litros_por_unidad' => 10, 'referencia_eficiente' => 0],
            ['clave' => 'riego_goteo', 'nombre' => 'Riego por goteo (volumen conocido)', 'unidad' => 'litro', 'litros_por_unidad' => 1, 'referencia_eficiente' => 0],
            ['clave' => 'lavado_auto', 'nombre' => 'Lavar automóvil con manguera', 'unidad' => 'minuto', 'litros_por_unidad' => 12, 'referencia_eficiente' => 0],
            ['clave' => 'lavado_auto_cubeta', 'nombre' => 'Lavar automóvil (cubeta de 10 L)', 'unidad' => 'cubeta', 'litros_por_unidad' => 10, 'referencia_eficiente' => 0],
            ['clave' => 'lavado_bicicleta', 'nombre' => 'Lavar bicicleta o motocicleta (cubeta de 10 L)', 'unidad' => 'cubeta', 'litros_por_unidad' => 10, 'referencia_eficiente' => 0],
            ['clave' => 'llenado_piscina', 'nombre' => 'Llenado de alberca o piscina (volumen conocido)', 'unidad' => 'litro', 'litros_por_unidad' => 1, 'referencia_eficiente' => 0],
            ['clave' => 'otro_consumo', 'nombre' => 'Otro consumo de agua (volumen conocido)', 'unidad' => 'litro', 'litros_por_unidad' => 1, 'referencia_eficiente' => 0],
        ];

        // No borrar: los registros históricos y las metas conservan su actividad.
        Actividad::whereIn('clave', config('catalogo_habitos.retiradas', []))
            ->where('activa', true)->update(['activa' => false]);

        foreach ($actividades as $actividad) {
            Actividad::firstOrCreate(
                ['clave' => $actividad['clave']],
                [...$actividad, 'activa' => true],
            );
        }
    }
}
