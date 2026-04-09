<?php
// Inclusión del encabezado y menú
include 'template/encabezado.php';
include 'template/menu_superior.php';
?>

<h1 class="page-title">Contáctanos</h1>
<p class="page-subtitle">¿Tienes alguna duda o sugerencia? Déjanos un mensaje.</p>

<div class="form-container">
    <?php
    // Mostrar mensaje de éxito o error si viene desde peticion_contacto.php
    if (isset($_GET['status'])) {
        if ($_GET['status'] == 'success') {
            echo '<div class="alert alert-success">¡Tu mensaje ha sido enviado correctamente!</div>';
        } elseif ($_GET['status'] == 'error') {
            echo '<div class="alert alert-error">Ocurrió un error al enviar tu mensaje. Por favor intenta de nuevo.</div>';
        }
    }
    ?>

    <form action="procesar/peticion_contacto.php" method="POST">
        <div class="form-group">
            <label for="nombre" class="form-label">Nombre Completo</label>
            <input type="text" id="nombre" name="nombre" class="form-input" required>
        </div>

        <div class="form-group">
            <label for="correo" class="form-label">Correo Electrónico</label>
            <input type="email" id="correo" name="correo" class="form-input" required>
        </div>

        <div class="form-group">
            <label for="asunto" class="form-label">Asunto</label>
            <input type="text" id="asunto" name="asunto" class="form-input" required>
        </div>

        <div class="form-group">
            <label for="comentario" class="form-label">Comentario</label>
            <textarea id="comentario" name="comentario" class="form-textarea" required></textarea>
        </div>

        <button type="submit" class="btn">Enviar Mensaje</button>
    </form>
</div>

<?php 
// Inclusión del pie de página
include 'template/pie.php'; 
?>
