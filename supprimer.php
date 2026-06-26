<?php
session_start();
require_once 'config.php';

// Sécurité : Vérifier si l'id est présent
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = (int)$_GET['id'];

    try {
        // 1. (Optionnel) Récupérer le nom de l'image pour la supprimer du dossier uploads
        $stmtImg = $pdo->prepare("SELECT image FROM bourses WHERE id = ?");
        $stmtImg->execute([$id]);
        $bourse = $stmtImg->fetch();
        
        if ($bourse && $bourse['image'] != 'default_bourse.png') {
            @unlink("uploads/" . $bourse['image']);
        }

        // 2. Supprimer la bourse de la base de données
        $query = $pdo->prepare("DELETE FROM bourses WHERE id = ?");
        $query->execute([$id]);

        // Redirection vers le dashboard avec un message de succès
        header("Location: admin-dashboard.php?msg=deleted");
        exit();

    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
} else {
    header("Location: admin-dashboard.php");
    exit();
}