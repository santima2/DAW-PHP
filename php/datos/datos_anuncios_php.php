<?php
// Datos de anuncios ficticios
// Se usarán mientras no haya base de datos

return [
    // Anuncio 1 (ID par)
    [
        'id' => 2,
        'tipo_anuncio' => 'Venta',
        'tipo_vivienda' => 'Piso',
        'titulo' => 'Piso luminoso en el centro',
        'precio' => 250000,
        'texto' => 'Magnífico piso completamente reformado en el centro de la ciudad. Cuenta con todas las comodidades y excelente ubicación cerca de todos los servicios.',
        'fecha' => '15/10/2024',
        'ciudad' => 'Valencia',
        'pais' => 'España',
        'caracteristicas' => [
            'superficie' => 120,
            'habitaciones' => 3,
            'banos' => 2,
            'planta' => 4,
            'ano_construccion' => 2005
        ],
        'foto_principal' => 'icons/cactus.jpeg',
        'fotos' => [
            ['url' => 'icons/cactus.jpeg', 'titulo' => 'Salón principal'],
            ['url' => 'icons/cactus.jpeg', 'titulo' => 'Cocina'],
            ['url' => 'icons/cactus.jpeg', 'titulo' => 'Dormitorio principal'],
            ['url' => 'icons/cactus.jpeg', 'titulo' => 'Baño'],
        ],
        'usuario' => 'usuario1'
    ],
    // Anuncio 2 (ID impar)
    [
        'id' => 3,
        'tipo_anuncio' => 'Alquiler',
        'tipo_vivienda' => 'Apartamento',
        'titulo' => 'Apartamento moderno junto al mar',
        'precio' => 950,
        'texto' => 'Precioso apartamento de diseño moderno a escasos metros de la playa. Totalmente amueblado y equipado. Ideal para disfrutar del mar todo el año.',
        'fecha' => '20/10/2024',
        'ciudad' => 'Alicante',
        'pais' => 'España',
        'caracteristicas' => [
            'superficie' => 85,
            'habitaciones' => 2,
            'banos' => 1,
            'planta' => 2,
            'ano_construccion' => 2018
        ],
        'foto_principal' => 'icons/cactus.jpeg',
        'fotos' => [
            ['url' => 'icons/cactus.jpeg', 'titulo' => 'Vista general'],
            ['url' => 'icons/cactus.jpeg', 'titulo' => 'Terraza con vistas'],
            ['url' => 'icons/cactus.jpeg', 'titulo' => 'Cocina americana'],
            ['url' => 'icons/cactus.jpeg', 'titulo' => 'Dormitorio'],
        ],
        'usuario' => 'usuario2'
    ]
];
?>
