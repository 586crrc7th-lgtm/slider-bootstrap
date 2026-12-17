<?php
header('Content-Type: application/json');
$url = getenv('DATABASE_URL');
$p = parse_url($url);
$dsn = "pgsql:host=".$p['host'].";port=".($p['port']??5432).";dbname=".ltrim($p['path'],'/');
$pdo = new PDO($dsn, $p['user'], $p['pass']);
$pdo->exec("CREATE TABLE IF NOT EXISTS imagenes (id SERIAL PRIMARY KEY, titulo VARCHAR(100), descripcion TEXT, ruta TEXT)");
$count = $pdo->query("SELECT COUNT(*) FROM imagenes")->fetchColumn();
if ($count == 0) {
  $pdo->exec("INSERT INTO imagenes (titulo, descripcion, ruta) VALUES ('Imagen 1','Primera imagen','https://picsum.photos/id/1015/1200/600'),('Imagen 2','Segunda imagen','https://picsum.photos/id/1016/1200/600'),('Imagen 3','Tercera imagen','https://picsum.photos/id/1018/1200/600')");
}
$stmt = $pdo->query("SELECT titulo, descripcion, ruta FROM imagenes ORDER BY id");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
