<?php
session_start();
require_once 'config.php';

// Sécurité : Vérifier si l'utilisateur est bien connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    
    // Récupération et assainissement des données simples
    $nom = htmlspecialchars($_POST['nom']);
    $serie_bac = htmlspecialchars($_POST['serie_bac']);
    $moyenne = floatval($_POST['moyenne']);
    $niveau = htmlspecialchars($_POST['niveau']);
    $domaine = htmlspecialchars($_POST['domaine']);
    $prise_en_charge = htmlspecialchars($_POST['prise_en_charge']);

    // Gestion des destinations (Checkbox)
    // On transforme le tableau en chaîne de caractères séparée par des virgules
    $destinations_pref = "";
    if (isset($_POST['destinations']) && is_array($_POST['destinations'])) {
        $destinations_pref = implode(',', array_map('htmlspecialchars', $_POST['destinations']));
    }

    // Mise à jour complète dans la base de données
    $sql = "UPDATE utilisateurs SET 
            nom = ?, 
            serie_bac = ?, 
            moyenne = ?, 
            niveau = ?, 
            domaine = ?, 
            destinations_pref = ?, 
            prise_en_charge = ? 
            WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);

    try {
        if ($stmt->execute([
            $nom, 
            $serie_bac, 
            $moyenne, 
            $niveau, 
            $domaine, 
            $destinations_pref, 
            $prise_en_charge, 
            $user_id
        ])) {
            // Mise à jour de la session si le nom a changé
            $_SESSION['user_nom'] = $nom;
            header("Location: profil.php?status=success");
        } else {
            header("Location: profil.php?status=error");
        }
    } catch (PDOException $e) {
        // En cas d'erreur SQL (ex: colonne manquante)
        header("Location: profil.php?status=error");
    }
    exit();
}