<?php
require_once __DIR__ . "/../config/db.php";
// Variables para mostrar errores.
$error = "";
$nombre = "";
$email = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nombre === "" || $email === "") {
        $error = "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "El correo no es válido.";
    } else {
        try {
            $sql = "INSERT INTO alumnos (nombre, email) VALUES (:nombre, :email)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":nombre" => $nombre,
                ":email" => $email,
            ]);

            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            error_log("Error al guardar alumno: " . $e->getMessage());
            $error = "No se pudo guardar. Verifica que el correo no esté registrado.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crear alumno</title>
</head>
<body>
<h1>Crear Alumno</h1>
<p><a href="index.php">&larr; Regresar</a></p>
<?php if($error): ?>
<p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<form method="POST" action="create.php">
<label for="nombre">Nombre:</label>
<input id="nombre" type="text" name="nombre" required value="<?= htmlspecialchars($nombre, ENT_QUOTES, "UTF-8") ?>"><br><br>
<label for="email">Correo:</label>
<input id="email" type="email" name="email" required value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>"><br><br>
<button type="submit">Guardar</button>
</form>
</body>
</html>