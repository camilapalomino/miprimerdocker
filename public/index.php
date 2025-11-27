<?php
require "../db.php";

$items = $db->query("SELECT * FROM items")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD PHP</title>
</head>
<body>
    <h1>Lista de Items</h1>

    <form action="create.php" method="POST">
        <input type="text" name="nombre" placeholder="Nuevo nombre" required>
        <button type="submit">Crear</button>
    </form>

    <ul>
    <?php foreach ($items as $item): ?>
        <li>
            <?= $item["id"] ?> - <?= $item["nombre"] ?>
            <a href="update.php?id=<?= $item['id'] ?>">Editar</a>
            <a href="delete.php?id=<?= $item['id'] ?>">Eliminar</a>
        </li>
    <?php endforeach; ?>
    </ul>
</body>
</html>
