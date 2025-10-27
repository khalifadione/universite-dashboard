<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    $pdo = new PDO('mysql:host=localhost;dbname=projetweb', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Erreur BDD : ' . $e->getMessage()]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['ine'], $data['matiere'], $data['note'])) {
    echo json_encode(['success' => false, 'error' => 'Données incomplètes']);
    exit;
}

// Validation simple de la note (entre 0 et 20)
if (!is_numeric($data['note']) || $data['note'] < 0 || $data['note'] > 20) {
    echo json_encode(['success' => false, 'error' => 'Note invalide']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO notes (student_ine, matiere, note) VALUES (?, ?, ?)");
    $stmt->execute([$data['ine'], $data['matiere'], $data['note']]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
