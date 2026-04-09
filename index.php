<?php
// Datos principales
$pageTitle = 'Catálogo de Libros';

// Traducciones de títulos
$traducciones = [
    "The Busy Executive's Database Guide" => "La Guía de Bases de Datos del Ejecutivo Ocupado",
    "Cooking with Computers: Surreptitious Balance Sheets" => "Cocinando con Computadoras: Balances Subrepticios",
    "You Can Combat Computer Stress!" => "¡Puedes Combatir el Estrés Informático!",
    "Straight Talk About Computers" => "Hablando Claro Sobre Computadoras",
    "Silicon Valley Gastronomic Treats" => "Delicias Gastronómicas de Silicon Valley",
    "The Gourmet Microwave" => "El Microondas Gourmet",
    "The Psychology of Computer Cooking" => "La Psicología de la Cocina Informática",
    "But Is It User Friendly?" => "¿Pero Es Amigable para el Usuario?",
    "Secrets of Silicon Valley" => "Secretos de Silicon Valley",
    "Net Etiquette" => "Etiqueta en la Red",
    "Computer Phobic and Non-Phobic Individuals: Behavior Variati" => "Individuos con y sin Fobia Informática: Variabilidad",
    "Is Anger the Enemy?" => "¿Es la Ira el Enemigo?",
    "Life Without Fear" => "Vida Sin Miedo",
    "Prolonged Data Deprivation: Four Case Studies" => "Privación Prolongada de Datos: Cuatro Estudios de Caso",
    "Emotional Security: A New Algorithm" => "Seguridad Emocional: Un Nuevo Algoritmo",
    "Onions, Leeks, and Garlic: Cooking Secrets of the Mediterran" => "Cebollas, Puerros y Ajos: Secretos de Cocina del Mediterráneo",
    "Fifty Years in Buckingham Palace Kitchens" => "Cincuenta Años en las Cocinas del Palacio de Buckingham",
    "Sushi, Anyone?" => "¿Alguien Quiere Sushi?"
];

require_once 'config/conexion.php';

// Obtener valor de búsqueda (si existe)
$buscar = isset($_GET['buscar']) ? $_GET['buscar'] : '';

try {
    // Filtro por término buscado
    if ($buscar !== '') {
        $query = "SELECT t.id_titulo as id, t.titulo, t.precio, GROUP_CONCAT(CONCAT(a.nombre, ' ', a.apellido) SEPARATOR ', ') as autor 
                  FROM titulos t 
                  LEFT JOIN titulo_autor ta ON t.id_titulo = ta.id_titulo
                  LEFT JOIN autores a ON ta.id_autor = a.id_autor
                  WHERE t.titulo LIKE :b1 OR a.nombre LIKE :b2 OR a.apellido LIKE :b3
                  GROUP BY t.id_titulo, t.titulo, t.precio";
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            ':b1' => "%$buscar%", 
            ':b2' => "%$buscar%", 
            ':b3' => "%$buscar%"
        ]);
    } else {
        $query = "SELECT t.id_titulo as id, t.titulo, t.precio, GROUP_CONCAT(CONCAT(a.nombre, ' ', a.apellido) SEPARATOR ', ') as autor  
                  FROM titulos t 
                  LEFT JOIN titulo_autor ta ON t.id_titulo = ta.id_titulo
                  LEFT JOIN autores a ON ta.id_autor = a.id_autor
                  GROUP BY t.id_titulo, t.titulo, t.precio";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
    }
    
    // Obtener todos los resultados
    $libros = $stmt->fetchAll();
    
    // Total de resultados
    $totalLibros = sizeof($libros);
} catch (PDOException $e) {
    die("Error SQL: " . $e->getMessage());
}

// Cargar plantillas superiores
include 'template/encabezado.php';
include 'template/menu_superior.php';
?>

<h1 class="page-title">Nuestro Catálogo</h1>
<p class="page-subtitle">Explora nuestra selección de libros. Encontramos <?php echo $totalLibros; ?> título(s) disponibles.</p>

<!-- Formulario buscador -->
<div style="max-width: 600px; margin: 0 auto 3rem auto; text-align: center;">
    <form action="index.php" method="GET" style="display: flex; gap: 10px; justify-content: center;">
        <input type="text" id="searchInput" name="buscar" class="form-input" placeholder="Buscar por título o autor..." value="<?php echo htmlspecialchars($buscar); ?>" style="max-width: 400px;" oninput="filtrarLibros(this.value)" autocomplete="off">
        <button type="submit" class="btn" style="width: auto;">Buscar libro</button>
        <?php if ($buscar !== ''): ?>
            <a href="index.php" class="btn" style="width: auto; background-color: var(--text-muted);">Limpiar</a>
        <?php endif; ?>
    </form>
</div>

<div class="grid-container" id="booksGrid">
    <?php if ($totalLibros > 0): ?>
        <?php foreach ($libros as $libro): ?>
            <article class="card book-card">
                <div class="card-img-wrapper" style="position: relative; background: var(--border);">
                    <!-- Portada genérica (data-titulo usado por JS) -->
                    <img src="https://placehold.co/300x400/E5E7EB/4F46E5?text=<?php echo urlencode($libro['titulo']); ?>" 
                         data-titulo="<?php echo htmlspecialchars($libro['titulo']); ?>" 
                         alt="Portada de <?php echo htmlspecialchars($libro['titulo']); ?>" 
                         class="card-img book-cover">
                </div>
                <div class="card-body">
                    <?php 
                    $tituloReal = $libro['titulo'];
                    $tituloTraducido = isset($traducciones[$tituloReal]) ? $traducciones[$tituloReal] : $tituloReal;
                    ?>
                    <h2 class="card-title"><?php echo htmlspecialchars($tituloTraducido); ?></h2>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem; font-style: italic;">
                        O.T.: <?php echo htmlspecialchars($tituloReal); ?>
                    </p>
                    <p class="card-author">Por: <?php echo htmlspecialchars($libro['autor'] ? $libro['autor'] : 'Anónimo'); ?></p>
                    <p class="card-price">$<?php echo number_format((float)$libro['precio'], 2); ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No hay libros disponibles en este momento.</p>
    <?php endif; ?>
</div>

<script>
// Filtrado de libros sin recargar la página
function filtrarLibros(texto) {
    const query = texto.toLowerCase().trim();
    const cards = document.querySelectorAll('.book-card');
    let encontrados = 0;

    cards.forEach(card => {
        // Verificar texto interior
        const contenido = card.innerText.toLowerCase();
        
        if (contenido.includes(query)) {
            card.style.display = 'flex';
            encontrados++;
        } else {
            card.style.display = 'none';
        }
    });

    // Actualizar conteo dinámico
    const subtitle = document.querySelector('.page-subtitle');
    if (subtitle) {
        subtitle.innerText = `Explora nuestra selección de libros. Encontramos ${encontrados} título(s) disponibles en vivo.`;
    }
}

// Carga asíncrona de portadas usando Google Books API
document.addEventListener("DOMContentLoaded", () => {
    const covers = document.querySelectorAll('.book-cover');
    covers.forEach(img => {
        const title = img.getAttribute('data-titulo');
        if (title) {
            fetch(`https://www.googleapis.com/books/v1/volumes?q=intitle:${encodeURIComponent(title)}&maxResults=1`)
                .then(response => response.json())
                .then(data => {
                    if (data.items && data.items.length > 0) {
                        const volumeInfo = data.items[0].volumeInfo;
                        if (volumeInfo.imageLinks && volumeInfo.imageLinks.thumbnail) {
                            // Insertar carátula
                            img.src = volumeInfo.imageLinks.thumbnail.replace('zoom=1', 'zoom=2');
                        }
                    }
                })
                .catch(err => console.error("Error Google API:", err));
        }
    });
});
</script>

<?php 
// Cargar pie de página
include 'template/pie.php'; 
?>
