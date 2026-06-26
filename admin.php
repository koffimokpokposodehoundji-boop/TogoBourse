<?php 
session_start();
require_once 'config.php';

// 1. Vérification : Est-ce que l'utilisateur est connecté ?
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// 2. Récupération des infos de l'utilisateur pour vérifier son rôle
$user_id = $_SESSION['user_id']; 
$stmt = $pdo->prepare("SELECT role FROM utilisateurs WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// 3. Vérification du rôle : Si ce n'est pas un admin, on le dégage
// Assure-toi d'avoir une colonne 'role' dans ta table 'utilisateurs'
if (!$user || $user['role'] !== 'admin') {
    // Redirection vers le dashboard étudiant avec un message d'erreur
    header('Location: dashboard_etudiant.php?error=access_denied');
    exit();
}

// Si le code arrive ici, c'est que l'utilisateur est bien admin
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panel Administration - Togo Bourse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex">
        <div class="w-64 h-screen bg-emerald-900 text-white p-6 sticky top-0">
            <h2 class="text-2xl font-bold mb-8">Admin Togo Bourse</h2>
            <nav class="space-y-4">
                <a href="#" class="block p-3 bg-emerald-800 rounded-lg"><i class="fas fa-home mr-2"></i> Dashboard</a>
                <a href="#" class="block p-3 hover:bg-emerald-800 rounded-lg"><i class="fas fa-graduation-cap mr-2"></i> Gérer Bourses</a>
                <a href="#" class="block p-3 hover:bg-emerald-800 rounded-lg"><i class="fas fa-users mr-2"></i> Utilisateurs</a>
                <a href="logout.php" class="block p-3 hover:bg-red-700 rounded-lg mt-10"><i class="fas fa-sign-out-alt mr-2"></i> Déconnexion</a>
            </nav>
        </div>

        <main class="flex-1 p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Bienvenue, Administrateur</h1>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-emerald-500">
                    <p class="text-gray-500 text-sm uppercase">Total Bourses</p>
                    <p class="text-2xl font-bold">24</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
                    <p class="text-gray-500 text-sm uppercase">Candidatures</p>
                    <p class="text-2xl font-bold">156</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-500">
                    <p class="text-gray-500 text-sm uppercase">Alertes</p>
                    <p class="text-2xl font-bold">3</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>