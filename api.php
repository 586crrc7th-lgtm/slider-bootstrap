<?php
header('Content-Type: application/json');
$url = getenv('DATABASE_URL');
$p = parse_url($url);
$dsn = "pgsql:host=".$p['host'].";port=".($p['port']??5432).";dbname=".ltrim($p['path'],'/');
$pdo = new PDO($dsn, $p['user'], $p['pass']);
$pdo->exec("CREATE TABLE IF NOT EXISTS imagenes (id SERIAL PRIMARY KEY, titulo VARCHAR(100), descripcion TEXT, ruta TEXT)");
$datos = [
 ['Lionel Messi','Futbolista argentino','https://commons.wikimedia.org/wiki/Special:FilePath/Lionel-Messi-Argentina-2022-FIFA-World-Cup_sharpness.jpg?width=800'],
 ['Khvicha Kvaratskhelia','Futbolista georgiano del PSG','https://commons.wikimedia.org/wiki/Special:FilePath/Kvaratskhelia_asse_psg_2425.png?width=800'],
 ['Marc Márquez','Piloto español de MotoGP','https://commons.wikimedia.org/wiki/Special:FilePath/Marc_Marquez_at_the_2026_Spanish_Grand_Prix_(cropped).jpg?width=800']
];
$pdo->exec("DELETE FROM imagenes");
$stmt = $pdo->prepare("INSERT INTO imagenes (titulo, descripcion, ruta) VALUES (?, ?, ?)");
foreach ($datos as $d) { $stmt->execute($d); }
$stmt = $pdo->query("SELECT titulo, descripcion, ruta FROM imagenes ORDER BY id");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
