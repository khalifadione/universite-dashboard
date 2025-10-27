<?php
header('Content-Type: application/json');

// Récupérer le CNE/INE envoyé
$ine = $_GET['ine'] ?? '';

if (!$ine) {
    echo json_encode(null);
    exit;
}

try {
    $pdo = new PDO('mysql:host=localhost;dbname=etudiants;charset=utf8', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prépare et exécute la requête
    $stmt = $pdo->prepare('SELECT * FROM students WHERE ine = ?');
    $stmt->execute([$ine]);

    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode($student ?: null);
} catch (Exception $e) {
    echo json_encode(null);
}
