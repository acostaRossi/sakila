<?php

header('Content-Type: application/json');

require_once 'database.php';

try {
    $pdo = Database::getInstance()->getConnection();

    // Query per selezionare dati da film
    $stmt = $pdo->query("SELECT film_id, title, description, release_year, language_id, rental_duration, rental_rate FROM film");

    $films = $stmt->fetchAll();

    // Aggiungo il link al titolo
    foreach ($films as &$film) {
        $film['title'] = '<a href="film_dettaglio.php?id=' . $film['film_id'] . '">' . htmlspecialchars($film['title']) . '</a>';
    }

    // Prepariamo il formato JSON per DataTables
    // DataTables si aspetta almeno un array chiamato "data"
    echo json_encode(['data' => $films]);

} catch (\PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
