<?php
session_start();
require_once 'config.php';

// 1. Vérification de la session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// 2. Vérification STRICTE du rôle Admin
$user_id = $_SESSION['user_id']; 
$stmt = $pdo->prepare("SELECT role, nom FROM utilisateurs WHERE id = ?");
$stmt->execute([$user_id]);
$current_user = $stmt->fetch();

if (!$current_user || $current_user['role'] !== 'admin') {
    header('Location: dashboard_etudiant.php?error=forbidden');
    exit();
}

// 3. Logique de suppression
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    if ($delete_id != $_SESSION['user_id']) {
        $del = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
        $del->execute([$delete_id]);
        header("Location: utilisateurs.php?msg=deleted");
        exit();
    }
}

// 4. Récupération des utilisateurs (Correction de la syntaxe SQL ici)
// On utilise "AS created_at" pour que le reste du code HTML n'ait pas besoin d'être modifié
$stmt = $pdo->query("SELECT id, nom, email, role, date_inscription AS created_at FROM utilisateurs ORDER BY date_inscription DESC");
$utilisateurs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Utilisateurs | Togo Bourse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 
                        'togo-green': '#0A3C2A', 
                        'togo-yellow': '#FFCB05',
                        'togo-dark': '#051f15'
                    },
                    borderRadius: { '4xl': '2rem' }
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .glass-header { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
        .sidebar-item.active { background: linear-gradient(90deg, rgba(255,203,5,0.1) 0%, rgba(255,203,5,0) 100%); border-left: 4px solid #FFCB05; color: #FFCB05; }
    </style>
</head>
<body>

    <div class="flex min-h-screen">
        <aside class="w-72 bg-togo-green text-white hidden lg:flex flex-col sticky top-0 h-screen shadow-2xl">
            <div class="p-8">
                <div class="flex items-center gap-3 mb-12">
                    <div class="bg-togo-yellow p-2 rounded-xl shadow-lg">
                        <i class="fas fa-shield-halved text-togo-green text-xl"></i>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight">Togo<span class="text-togo-yellow">Admin</span></span>
                </div>

                <nav class="space-y-2">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-white/40 font-bold mb-4 ml-2">Menu Principal</p>
                    <a href="admin-dashboard.php" class="sidebar-item flex items-center gap-3 p-4 rounded-xl hover:bg-white/5 transition-all group">
                        <i class="fas fa-chart-pie"></i>
                        <span class="font-semibold text-white/70 group-hover:text-white">Tableau de bord</span>
                    </a>
                    <a href="ajouter.php" class="sidebar-item flex items-center gap-3 p-4 rounded-xl hover:bg-white/5 transition-all group">
                        <i class="fas fa-plus-circle"></i>
                        <span class="font-semibold text-white/70 group-hover:text-white">Ajouter une bourse</span>
                    </a>
                    <a href="bourses.php" class="sidebar-item flex items-center gap-3 p-4 rounded-xl hover:bg-white/5 transition-all group">
                        <i class="fas fa-list-check"></i>
                        <span class="font-semibold text-white/70 group-hover:text-white">Gérer les bourses</span>
                    </a>
                    <a href="utilisateurs.php" class="sidebar-item active flex items-center gap-3 p-4 rounded-xl transition-all">
                        <i class="fas fa-users-gear text-togo-yellow"></i>
                        <span class="font-semibold">Utilisateurs</span>
                    </a>
                </nav>
            </div>
            
            <div class="mt-auto p-8">
                <a href="dashboard_etudiant.php" class="flex items-center justify-center gap-2 w-full py-3 px-4 bg-togo-yellow text-togo-green rounded-xl font-bold shadow-lg shadow-yellow-500/10">
                    <i class="fas fa-arrow-left text-sm"></i> Site Étudiant
                </a>
            </div>
        </aside>

        <main class="flex-1 min-w-0">
            <header class="glass-header sticky top-0 z-30 px-8 py-5 border-b border-gray-100 flex justify-between items-center">
                <h1 class="text-xl font-bold text-togo-dark">Gestion des Comptes</h1>
                <div class="flex items-center gap-4">
                    <span class="text-xs font-bold text-gray-400 bg-gray-100 px-3 py-1 rounded-full"><?= count($utilisateurs) ?> inscrits</span>
                    <div class="w-10 h-10 bg-togo-green rounded-full flex items-center justify-center text-white font-bold">
                        <?= strtoupper(substr($current_user['nom'], 0, 1)) ?>
                    </div>
                </div>
            </header>

            <div class="p-8 max-w-7xl mx-auto">
                <div class="mb-10">
                    <h2 class="text-3xl font-extrabold text-togo-dark tracking-tight">Liste des Utilisateurs</h2>
                    <p class="text-gray-500 font-medium">Contrôlez les accès et gérez les membres de la plateforme.</p>
                </div>

                <div class="bg-white rounded-4xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50/50 text-gray-400 text-[11px] uppercase tracking-[0.15em] font-black">
                                <tr>
                                    <th class="px-8 py-5">Utilisateur</th>
                                    <th class="px-8 py-5">Rôle</th>
                                    <th class="px-8 py-5">Inscrit le</th>
                                    <th class="px-8 py-5 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php foreach($utilisateurs as $u): ?>
                                <tr class="hover:bg-gray-50/80 transition-all duration-200">
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center text-togo-green font-bold shadow-sm">
                                                <?= strtoupper(substr($u['nom'], 0, 1)) ?>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="font-bold text-togo-dark"><?= htmlspecialchars($u['nom']) ?></span>
                                                <span class="text-xs text-gray-400"><?= htmlspecialchars($u['email']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider <?= $u['role'] === 'admin' ? 'bg-purple-50 text-purple-600' : 'bg-blue-50 text-blue-600' ?>">
                                            <i class="fas <?= $u['role'] === 'admin' ? 'fa-user-shield' : 'fa-user-graduate' ?> mr-1"></i>
                                            <?= $u['role'] ?>
                                        </span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="flex flex-col text-sm">
                                            <span class="font-bold text-gray-600"><?= date('d/m/Y', strtotime($u['created_at'])) ?></span>
                                            <span class="text-[10px] text-gray-400 tracking-tight">à <?= date('H:i', strtotime($u['created_at'])) ?></span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="flex justify-center items-center gap-3">
                                            <?php if($u['id'] != $_SESSION['user_id']): ?>
                                                <a href="utilisateurs.php?delete_id=<?= $u['id'] ?>" 
                                                   class="w-9 h-9 flex items-center justify-center rounded-xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm"
                                                   onclick="return confirm('Supprimer définitivement cet utilisateur ?')">
                                                    <i class="fas fa-trash-can text-xs"></i>
                                                </a>
                                            <?php else: ?>
                                                <span class="px-3 py-1 bg-gray-100 text-gray-400 rounded-lg text-[10px] font-bold uppercase">Vous</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>