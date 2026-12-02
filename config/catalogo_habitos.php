<?php

return [
    // Estas claves no se muestran en nuevas capturas; los datos históricos se conservan.
    'retiradas' => ['agua_beber', 'agua_mascota', 'afeitado', 'lavado_alimentos_recipiente'],
    // Las variantes mantienen sus claves, unidades, coeficientes e identificadores.
    'grupos' => [
        'ducha' => [
            'nombre' => 'Ducha',
            'buscar' => 'ducha baño regadera',
            'claves' => ['ducha'],
        ],
        'inodoro' => [
            'nombre' => 'Inodoro',
            'buscar' => 'wc sanitario retrete descarga baño',
            'claves' => ['uso_inodoro', 'inodoro_eficiente_4l', 'inodoro_eficiente_5l', 'inodoro_antiguo'],
        ],
        'manos' => [
            'nombre' => 'Lavado de manos',
            'buscar' => 'higiene llave',
            'claves' => ['lavado_manos'],
        ],
        'cara' => [
            'nombre' => 'Lavarse la cara',
            'buscar' => 'higiene facial llave',
            'claves' => ['lavado_cara'],
        ],
        'dientes' => [
            'nombre' => 'Cepillado de dientes',
            'buscar' => 'higiene dental',
            'claves' => ['cepillado_dientes'],
        ],
        'tina' => [
            'nombre' => 'Baño en tina',
            'buscar' => 'bañera baño',
            'claves' => ['bano_tina'],
        ],
        'ropa' => [
            'nombre' => 'Lavar ropa',
            'buscar' => 'lavadora lavandería carga frontal superior kilos kg ciclos a mano',
            'claves' => ['lavadora_frontal_hasta9', 'lavadora_frontal_10_14', 'lavadora_frontal_15_19', 'lavadora_frontal_20_mas', 'lavadora_superior_hasta9', 'lavadora_superior_10_14', 'lavadora_superior_15_19', 'lavadora_superior_20_mas', 'lavadora_consumo_conocido', 'lavado_ropa_mano'],
        ],
        'trastes' => [
            'nombre' => 'Lavar trastes',
            'buscar' => 'platos vajilla lavavajillas cocina',
            'claves' => ['lavado_trastes', 'lavado_trastes_recipiente', 'lavavajillas_convencional', 'lavavajillas_eficiente'],
        ],
        'frutas' => [
            'nombre' => 'Lavar frutas y verduras',
            'buscar' => 'alimentos cocina',
            'claves' => ['lavado_frutas_verduras'],
        ],
        'cocinar' => [
            'nombre' => 'Agua para cocinar',
            'buscar' => 'cocina litros volumen conocido',
            'claves' => ['agua_cocinar'],
        ],
        'limpieza' => [
            'nombre' => 'Limpieza doméstica',
            'buscar' => 'trapear pisos baño cubeta',
            'claves' => ['limpieza_domestica', 'trapeado', 'limpieza_bano'],
        ],
        'patio' => [
            'nombre' => 'Lavar patio',
            'buscar' => 'exterior cubeta manguera',
            'claves' => ['lavado_patio_cubeta', 'lavado_patio'],
        ],
        'mascota' => [
            'nombre' => 'Bañar mascota',
            'buscar' => 'perro gato baño animales',
            'claves' => ['bano_mascota', 'lavado_mascota_recipiente'],
        ],
        'riego' => [
            'nombre' => 'Riego',
            'buscar' => 'plantas jardín jardinería goteo manguera regadera cubeta',
            'claves' => ['riego', 'riego_plantas', 'riego_cubeta', 'riego_goteo'],
        ],
        'vehiculo' => [
            'nombre' => 'Lavar vehículo',
            'buscar' => 'automóvil auto carro coche bicicleta motocicleta moto',
            'claves' => ['lavado_auto_cubeta', 'lavado_auto', 'lavado_bicicleta'],
        ],
        'alberca' => [
            'nombre' => 'Llenado de alberca o piscina',
            'buscar' => 'piscina litros volumen conocido',
            'claves' => ['llenado_piscina'],
        ],
        'otro' => [
            'nombre' => 'Otro consumo de agua',
            'buscar' => 'litros volumen conocido',
            'claves' => ['otro_consumo'],
        ],
    ],
];
