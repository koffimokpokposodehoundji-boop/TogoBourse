<?php
require_once 'config.php';

// Augmenter le compteur de 1 à chaque chargement de page
$sql = "UPDATE statistiques SET valeur = valeur + 1 WHERE nom_stat = 'visites_totales'";
$pdo->query($sql);
?>