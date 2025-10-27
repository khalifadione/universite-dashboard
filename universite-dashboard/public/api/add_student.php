<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=projetweb', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Récupération des données JSON
        $data = json_decode(file_get_contents("php://input"), true);

        $ine = trim($data['ine']);
        $nom = trim($data['nom']);
        $prenom = trim($data['prenom']);
        $annee = trim($data['annee']);
        $email = trim($data['email']);
        $sexe = trim($data['sexe']);

        // Vérification minimale
        if (!$ine || !$nom || !$prenom || !$annee || !$email || !$sexe) {
            http_response_code(400);
            echo json_encode(['error' => 'Champs requis manquants']);
            exit;
        }

        // Insertion en base
        $stmt = $pdo->prepare("INSERT INTO students (ine, nom, prenom, annee, email, sexe) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$ine, $nom, $prenom, $annee, $email, $sexe]);

        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Erreur serveur: ' . $e->getMessage()]);
    }
}
