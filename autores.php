<?php
// Datos de página y conexión
$pageTitle = 'Nuestros Autores';
require_once 'config/conexion.php';

try {
    // Consulta de autores agrupados con sus obras
    $query = "SELECT a.*, GROUP_CONCAT(t.titulo SEPARATOR '|||') as libros
              FROM autores a
              LEFT JOIN titulo_autor ta ON a.id_autor = ta.id_autor
              LEFT JOIN titulos t ON ta.id_titulo = t.id_titulo
              GROUP BY a.id_autor
              ORDER BY a.nombre ASC";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    
    $autores = $stmt->fetchAll();
    // Conteo total
    $totalAutores = count($autores);
} catch (PDOException $e) {
    die("Error SQL: " . $e->getMessage());
}

// Carga de plantillas
include 'template/encabezado.php';
include 'template/menu_superior.php';
?>

<h1 class="page-title">Autores Destacados</h1>
<p class="page-subtitle">Conoce a las mentes detrás de nuestra colección. Tenemos <?php echo $totalAutores; ?> autor(es) registrados.</p>

<div class="grid-container">
    <?php if ($totalAutores > 0): ?>
        <?php foreach ($autores as $autor): ?>
            <article class="card">
                <div class="card-body">
                    <h2 class="card-title"><?php echo htmlspecialchars($autor['nombre'] . ' ' . $autor['apellido']); ?></h2>
                    <p class="card-author">Ubicación: <?php echo htmlspecialchars($autor['ciudad'] . ', ' . $autor['pais']); ?></p>
                    <p style="margin-top: 1rem; color: var(--text-main);">
                        <strong>Teléfono:</strong> <?php echo htmlspecialchars($autor['telefono']); ?><br>
                        <strong>Dirección:</strong> <?php echo htmlspecialchars($autor['direccion']); ?>
                    </p>
                    
                    <?php 
                    // Separar obras publicadas en array
                    $librosArray = $autor['libros'] ? explode('|||', $autor['libros']) : [];
                    ?>
                    <details style="margin-top: 1.5rem; background: var(--bg); padding: 0.8rem; border-radius: 8px;">
                        <summary style="cursor: pointer; color: var(--primary); font-weight: bold; list-style-position: inside;">
                            Ver libros publicados (<?php echo count($librosArray); ?>)
                        </summary>
                        <ul style="margin-top: 0.8rem; margin-left: 1.5rem; color: var(--text-main); font-size: 0.95rem; line-height: 1.6;">
                            <?php if (count($librosArray) > 0): ?>
                                <?php foreach($librosArray as $libro): ?>
                                    <li><?php echo htmlspecialchars($libro); ?></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li style="color: var(--text-muted);">Sin publicaciones registradas.</li>
                            <?php endif; ?>
                        </ul>
                    </details>
                </div>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No hay autores disponibles en este momento.</p>
    <?php endif; ?>
</div>

<?php 
// Cargar pie de página
include 'template/pie.php'; 
?>
