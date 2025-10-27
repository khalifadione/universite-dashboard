<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Connexion à la base de données
try {
    $pdo = new PDO('mysql:host=localhost;dbname=projetweb', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Erreur de connexion BDD: ' . $e->getMessage()]);
    exit;
}

// Récupérer les données JSON
$data = json_decode(file_get_contents('php://input'), true);

if (
    !$data || 
    !isset($data['ine'], $data['nom'], $data['prenom'], $data['annee'], $data['email'], $data['sexe'])
) {
    echo json_encode(['success' => false, 'error' => 'Données incomplètes']);
    exit;
}

try {
    // Requête de mise à jour
    $stmt = $pdo->prepare("
        UPDATE students 
        SET nom = ?, prenom = ?, annee = ?, email = ?, sexe = ? 
        WHERE ine = ?
    ");
    $stmt->execute([
        $data['nom'],
        $data['prenom'],
        $data['annee'],
        $data['email'],
        $data['sexe'],
        $data['ine']
    ]);

    // Vérifier si une ligne a été mise à jour
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Aucune ligne mise à jour']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
