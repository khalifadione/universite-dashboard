<?php
header('Content-Type: application/json');
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['ine'], $data['matiere'], $data['note'])) {
    echo json_encode(['success' => false, 'error' => 'Données incomplètes']);
    exit;
}

try {
    $pdo = new PDO('mysql:host=localhost;dbname=projetweb', 'root', '');
    $stmt = $pdo->prepare("UPDATE notes SET note = ? WHERE student_ine = ? AND matiere = ?");
    $stmt->execute([$data['note'], $data['ine'], $data['matiere']]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}




