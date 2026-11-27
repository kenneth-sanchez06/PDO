<?php
require_once __DIR__ . "/../config/db.php";

// Tomar el ID desde la URL.
$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    exit("ID inválido.");
}

$sql = "SELECT id, nombre, email FROM alumnos WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([":id" => $id]);
$alumno = $stmt->fetch();
if (!$alumno) {
    http_response_code(404);
    exit("Alumno no encontrado.");
}

$error = "";
$nombre = $alumno["nombre"];
$email = $alumno["email"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nombre === "" || $email === "") {
        $error = "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "El correo no es válido.";
    } else {
        try {
            $sql = "UPDATE alumnos SET nombre = :nombre, email = :email WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":nombre" => $nombre,
                ":email" => $email,
                ":id" => $id,
            ]);

            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            error_log("Error al actualizar alumno: " . $e->getMessage());
            $error = "No se pudo actualizar. Verifica que el correo no esté registrado.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar</title>
</head>
<body>
<h1>Editar alumno</h1>
<p><a href="index.php">&larr; Regresar</a></p>
<?php if ($error !== ""): ?>
<p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<form method="post" action="edit.php?id=<?= $id ?>">
<label for="nombre">Nombre:</label>
<input id="nombre" type="text" name="nombre" required value="<?= htmlspecialchars($nombre, ENT_QUOTES, "UTF-8") ?>"><br><br>
<label for="email">Correo:</label>
<input id="email" type="email" name="email" required value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>"><br><br>
<button type="submit">Actualizar</button>
</form>
</body>
</html>