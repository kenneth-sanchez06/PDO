<?php
require_once __DIR__ . "/../config/db.php";
//consultar los registros

$query= "SELECT id, nombre, email, created_at FROM alumnos ORDER BY id DESC";
$stmt = $pdo->query($query);
$alumnos=$stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRUD Alumnos</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<h1>CRUD con PDO (Alumnos)</h1>
<a class="btn" href="create.php">+Nuevo alumno</a>
<h2>Listado</h2>
<table>
<thead>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Correo</th>
<th>Creado</th>
<th>Acciones</th>
</tr>
</thead>
<tbody>
<?php if(count($alumnos) === 0): ?>
<tr>
<td colspan="5">No hay registros</td>
</tr>
<?php else:?>
<?php foreach($alumnos as $a):?>
<tr>
<td><?= htmlspecialchars((string)$a["id"], ENT_QUOTES, "UTF-8") ?></td>
<td><?= htmlspecialchars($a["nombre"], ENT_QUOTES, "UTF-8") ?></td>
<td><?= htmlspecialchars($a["email"], ENT_QUOTES, "UTF-8") ?></td>
<td><?= htmlspecialchars((string)($a["created_at"] ?? ""), ENT_QUOTES, "UTF-8") ?></td>
<td>
    <a class="btn" href="edit.php?id=<?= (int)$a['id'] ?>">Editar</a>
    <form action="delete.php" method="post" onsubmit="return confirm('¿Quieres eliminar este registro?')">
        <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
        <button class="btn btn-danger" type="submit">Eliminar</button>
    </form>
</td>
</tr>
<?php endforeach; ?>
<?php endif;?>
</tbody>
</table>
</body>
</html>