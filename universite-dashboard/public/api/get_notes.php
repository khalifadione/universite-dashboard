<?php
header('Content-Type: application/json');

try {
    $pdo = new PDO('mysql:host=localhost;dbname=projetweb', 'root', '');

    $stmt = $pdo->query("SELECT n.student_ine, e.ine AS etudiant_ine, e.nom, e.prenom, n.matiere, n.note 
                         FROM notes n 
                         JOIN students e ON n.student_ine = e.ine");

    $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($notes);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
