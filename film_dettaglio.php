<?php

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID film non valido.');
}

$film_id = (int) $_GET['id'];

require_once 'database.php';

try {
    $pdo = Database::getInstance()->getConnection();

    $stmt = $pdo->prepare("SELECT * FROM film WHERE film_id = ?");
    $stmt->execute([$film_id]);

    $film = $stmt->fetch();

    if (!$film) {
        die('Film non trovato.');
    }

} catch (\PDOException $e) {
    die("Errore DB: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8" />
    <title>Dettaglio Film: <?php echo htmlspecialchars($film['title']); ?></title>
</head>
<body>
<h1><?php echo htmlspecialchars($film['title']); ?></h1>

<p><strong>Descrizione:</strong> <?php echo nl2br(htmlspecialchars($film['description'])); ?></p>
<p><strong>Anno di uscita:</strong> <?php echo htmlspecialchars($film['release_year']); ?></p>
<p><strong>Durata noleggio (giorni):</strong> <?php echo htmlspecialchars($film['rental_duration']); ?></p>
<p><strong>Prezzo noleggio:</strong> <?php echo htmlspecialchars($film['rental_rate']); ?> €</p>
<p><strong>ID lingua:</strong> <?php echo htmlspecialchars($film['language_id']); ?></p>

<p><a href="index.html">← Torna all'elenco film</a></p>
</body>
</html>
