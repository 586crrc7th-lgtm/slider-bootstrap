<?php
header('Content-Type: application/json');
$pdo = new PDO("pgsql:host=localhost;dbname=slider_db", "postgres", "cre4tive12");
$stmt = $pdo->query("SELECT titulo, descripcion, ruta FROM imagenes ORDER BY id");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>