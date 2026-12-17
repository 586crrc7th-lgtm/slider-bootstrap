<?php
header('Content-Type: application/json');
$url = getenv('DATABASE_URL');
$p = parse_url($url);
$dsn = "pgsql:host=".$p['host'].";port=".($p['port']??5432).";dbname=".ltrim($p['path'],'/');
$pdo = new PDO($dsn, $p['user'], $p['pass']);
$pdo->exec("CREATE TABLE IF NOT EXISTS imagenes (id SERIAL PRIMARY KEY, titulo VARCHAR(100), descripcion TEXT, ruta TEXT)");
$datos = [
 ['Lionel Messi','Futbolista argentino','https://upload.wikimedia.org/wikipedia/commons/thumb/1/18/Lionel-Messi-Argentina-2022-FIFA-World-Cup_sharpness.jpg/800px-Lionel-Messi-Argentina-2022-FIFA-World-Cup_sharpness.jpg'],
 ['Khvicha Kvaratskhelia','Futbolista georgiano del PSG','https://upload.wikimedia.org/wikipedia/commons/thumb/4/4a/Kvaratskhelia_asse_psg_2425.png/800px-Kvaratskhelia_asse_psg_2425.png'],
 ['Marc Márquez','Piloto español de MotoGP','https://upload.wikimedia.org/wikipedia/commons/thumb/a/a7/Marc_Marquez_at_the_2026_Spanish_Grand_Prix_%28cropped%29.jpg/800px-Marc_Marquez_at_the_2026_Spanish_Grand_Prix_%28cropped%29.jpg']
];
$pdo->exec("DELETE FROM imagenes");
$stmt = $pdo->prepare("INSERT INTO imagenes (titulo, descripcion, ruta) VALUES (?, ?, ?)");
foreach ($datos as $d) { $stmt->execute($d); }
$stmt = $pdo->query("SELECT titulo, descripcion, ruta FROM imagenes ORDER BY id");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
