<?php
session_start();
require_once 'config.php';

if (isset($_SESSION['user_id']) && isset($_POST['states'])) {
    $states = $_POST['states']; // Chaîne comme "1,0,1,0"
    $stmt = $pdo->prepare("UPDATE utilisateurs SET checklist_visa = ? WHERE id = ?");
    $stmt->execute([$states, $_SESSION['user_id']]);
}
?>