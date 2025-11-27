<?php
$db = new PDO('sqlite:database.sqlite');

$db->exec("
    CREATE TABLE IF NOT EXISTS items (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nombre TEXT NOT NULL
    );
");
?>
