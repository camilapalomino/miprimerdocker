<?php
require "../db.php";

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $id = $_GET["id"];
    $item = $db->query("SELECT * FROM items WHERE id=$id")->fetch(PDO::FETCH_ASSOC);
?>
<form method="POST">
    <input type="hidden" name="id" value="<?= $item['id'] ?>">
    <input type="text" name="nombre" value="<?= $item['nombre'] ?>" required>
    <button>Actualizar</button>
</form>

<?php
} else {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];

    $stmt = $db->prepare("UPDATE items SET nombre=:n WHERE id=:id");
    $stmt->execute(["n" => $nombre, "id" => $id]);

    header("Location: index.php");
}
