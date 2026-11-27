<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("Método no permitido.");
}

require_once __DIR__ . "/../config/db.php";
$id = (int)($_POST["id"] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    exit("ID inválido.");
}

$sql = "DELETE FROM alumnos WHERE id = :id";
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":id" => $id]);
} catch (PDOException $e) {
    error_log("Error al eliminar alumno: " . $e->getMessage());
    http_response_code(500);
    exit("No se pudo eliminar el alumno.");
}

header("Location: index.php");
exit;