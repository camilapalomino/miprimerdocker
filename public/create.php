<?php
require "../db.php";

$nombre = $_POST["nombre"];
$stmt = $db->prepare("INSERT INTO items (nombre) VALUES (:n)");
$stmt->execute(["n" => $nombre]);

header("Location: index.php");
