<?php
// Requerir conexión a la base de datos (subiendo un nivel de carpeta)
require_once '../config/conexion.php';

// Verificar que la petición sea POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recibir y sanear datos
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $correo = htmlspecialchars(trim($_POST['correo']));
    $asunto = htmlspecialchars(trim($_POST['asunto']));
    $comentario = htmlspecialchars(trim($_POST['comentario']));
    
    try {
        // Preparar sentencia SQL (Uso de prepared statements obligatorio para evitar Inyección SQL)
        $query = "INSERT INTO contacto (nombre, correo, asunto, comentario) VALUES (:nombre, :correo, :asunto, :comentario)";
        $stmt = $pdo->prepare($query);
        
        // Ejecutar sentencia pasando parámetros
        $resultado = $stmt->execute([
            ':nombre' => $nombre,
            ':correo' => $correo,
            ':asunto' => $asunto,
            ':comentario' => $comentario
        ]);
        
        // Redirigir con estado de éxito o error
        if ($resultado) {
            header("Location: ../contacto.php?status=success");
        } else {
            header("Location: ../contacto.php?status=error");
        }
        exit();
        
    } catch (PDOException $e) {
        // En producción sería ideal no mostrar el error crudo, pero por motivos del proyecto:
        // header("Location: ../contacto.php?status=error");
        die("Error al procesar el contacto: " . $e->getMessage());
    }
    
} else {
    // Si acceden directamente al archivo sin POST, redirigir al formulario
    header("Location: ../contacto.php");
    exit();
}
?>
