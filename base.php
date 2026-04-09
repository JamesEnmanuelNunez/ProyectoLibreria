<?php
// Configurar título y requerir conexión
$pageTitle = 'Página Base';
// require_once 'config/conexion.php'; // Habilitar si necesita conectar a BBDD

// Lógica PHP aquí...

// 1. Incluir el encabezado (Head)
include 'template/encabezado.php';

// 2. Incluir el menú de navegación
include 'template/menu_superior.php';
?>

<!-- 3. Contenido Central de la Página -->
<div class="grid-container" style="min-height: 50vh; text-align: center; display: block; padding-top: 2rem;">
    <h1 class="page-title">Página Base</h1>
    <p class="page-subtitle">Este es el archivo base.php. Copia este archivo para crear nuevas secciones (como oferta.php o tiendas.php).</p>
</div>

<?php 
// 4. Incluir el pie de página
include 'template/pie.php'; 
?>
