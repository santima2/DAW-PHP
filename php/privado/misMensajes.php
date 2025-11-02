<?php
session_start();

$title = "Mis Mensajes";
$css_file = "misMensajes";
$base_url = "./";

require_once("cabecera.inc.php");
require_once("inicio.inc.php");

// Datos ficticios de mensajes
$mensajes_recibidos = [
    [
        'tipo' => 'Consulta',
        'texto' => '¿Está disponible esta propiedad?',
        'fecha' => '10/10/2025',
        'usuario' => 'usuario123'
    ],
    [
        'tipo' => 'Oferta',
        'texto' => 'Me interesa visitar el piso',
        'fecha' => '08/10/2025',
        'usuario' => 'comprador456'
    ],
    [
        'tipo' => 'Más información',
        'texto' => '¿Incluye plaza de garaje?',
        'fecha' => '05/10/2025',
        'usuario' => 'interesado789'
    ]
];

$mensajes_enviados = [
    [
        'tipo' => 'Respuesta',
        'texto' => 'Sí, la propiedad está disponible',
        'fecha' => '10/10/2025',
        'destinatario' => 'vendedor789'
    ],
    [
        'tipo' => 'Consulta',
        'texto' => '¿Cuál es el precio final?',
        'fecha' => '09/10/2025',
        'destinatario' => 'interesado321'
    ],
    [
        'tipo' => 'Solicitar cita',
        'texto' => 'Me gustaría visitarlo este fin de semana',
        'fecha' => '07/10/2025',
        'destinatario' => 'propietario555'
    ]
];
?>

<div class="mensajes-main">
    <h1 style="text-align: center; font-size: 2rem; margin-bottom: 2rem; color: #2c3e50;">Mis Mensajes</h1>
    
    <h2 class="mensajes-titulo">Mensajes Recibidos</h2>
    <table class="mensajes-tabla">
        <thead class="mensajes-thead">
            <tr>
                <th scope="col">Tipo</th>
                <th scope="col">Texto</th>
                <th scope="col">Fecha</th>
                <th scope="col">De</th>
            </tr>
        </thead>
        <tbody class="mensajes-tbody">
            <?php foreach($mensajes_recibidos as $mensaje): ?>
            <tr>
                <td><?php echo htmlspecialchars($mensaje['tipo']); ?></td>
                <td><?php echo htmlspecialchars($mensaje['texto']); ?></td>
                <td><?php echo htmlspecialchars($mensaje['fecha']); ?></td>
                <td><?php echo htmlspecialchars($mensaje['usuario']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2 class="mensajes-titulo">Mensajes Enviados</h2>
    <table class="mensajes-tabla">
        <thead class="mensajes-thead">
            <tr>
                <th scope="col">Tipo</th>
                <th scope="col">Texto</th>
                <th scope="col">Fecha</th>
                <th scope="col">Para</th>
            </tr>
        </thead>
        <tbody class="mensajes-tbody">
            <?php foreach($mensajes_enviados as $mensaje): ?>
            <tr>
                <td><?php echo htmlspecialchars($mensaje['tipo']); ?></td>
                <td><?php echo htmlspecialchars($mensaje['texto']); ?></td>
                <td><?php echo htmlspecialchars($mensaje['fecha']); ?></td>
                <td><?php echo htmlspecialchars($mensaje['destinatario']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
require_once("pie.inc.php");
?>
