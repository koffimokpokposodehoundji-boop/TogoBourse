<?php
session_start();
require_once 'config.php';

// 1. Vérification de la session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// 2. Récupération du rôle
$user_id = $_SESSION['user_id']; 
$stmt = $pdo->prepare("SELECT role, nom FROM utilisateurs WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// 3. Vérification STRICTE du rôle
if (!$user || $user['role'] !== 'admin') {
    header('Location: dashboard_etudiant.php?error=forbidden');
    exit();
}

// 4. Récupération des statistiques
$countBourses = $pdo->query("SELECT COUNT(*) FROM bourses")->fetchColumn();
$countUsers = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();

// 5. Récupération des 5 dernières bourses
$stmt = $pdo->query("SELECT * FROM bourses ORDER BY id DESC LIMIT 5");
$bourses = $stmt->fetchAll();

// 6. Récupération des visites
$queryStat = $pdo->query("SELECT valeur FROM statistiques WHERE nom_stat = 'visites_totales'");
$visites = $queryStat->fetchColumn() ?: 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | Togo Bourse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 
                        'togo-green': '#0A3C2A', 
                        'togo-yellow': '#FFCB05',
                        'togo-dark': '#051f15'
                    },
                    borderRadius: {
                        '4xl': '2rem',
                    }
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc;
        }

        .sidebar-item.active {
            background: linear-gradient(90deg, rgba(255,203,5,0.1) 0%, rgba(255,203,5,0) 100%);
            border-left: 4px solid #FFCB05;
            color: #FFCB05;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }

        .glass-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #e2e8f0;
            border-radius: 20px;
        }
    </style>
</head>
<body class="custom-scrollbar">

    <div class="flex min-h-screen">
        <aside class="w-72 bg-togo-green text-white hidden lg:flex flex-col sticky top-0 h-screen shadow-2xl">
            <div class="p-8">
                <div class="flex items-center gap-3 mb-12">
                    <div class="bg-togo-yellow p-2 rounded-xl shadow-lg shadow-yellow-500/20">
                        <i class="fas fa-shield-halved text-togo-green text-xl"></i>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight">Togo<span class="text-togo-yellow">Admin</span></span>
                </div>

                <nav class="space-y-2">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-white/40 font-bold mb-4 ml-2">Menu Principal</p>
                    
                    <a href="admin-dashboard.php" class="sidebar-item active flex items-center gap-3 p-4 rounded-xl transition-all duration-300">
                        <i class="fas fa-chart-pie"></i>
                        <span class="font-semibold">Tableau de bord</span>
                    </a>

                    <a href="ajouter.php" class="sidebar-item flex items-center gap-3 p-4 rounded-xl hover:bg-white/5 transition-all group">
                        <i class="fas fa-plus-circle group-hover:text-togo-yellow transition-colors"></i>
                        <span class="font-semibold text-white/70 group-hover:text-white">Ajouter une bourse</span>
                    </a>

                    

                    <a href="utilisateurs.php" class="sidebar-item flex items-center gap-3 p-4 rounded-xl hover:bg-white/5 transition-all group">
                        <i class="fas fa-users-gear group-hover:text-togo-yellow transition-colors"></i>
                        <span class="font-semibold text-white/70 group-hover:text-white">Utilisateurs</span>
                    </a>
                </nav>
            </div>

            <div class="mt-auto p-8">
                <div class="bg-white/5 rounded-2xl p-4 mb-6">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                        <span class="text-xs font-medium text-white/60">Système opérationnel</span>
                    </div>
                    <p class="text-[10px] text-white/40 leading-relaxed italic">Dernière mise à jour : <?php echo date('H:i'); ?></p>
                </div>
                
                <a href="dashboard_etudiant.php" class="flex items-center justify-center gap-2 w-full py-3 px-4 bg-togo-yellow text-togo-green rounded-xl font-bold hover:scale-[1.02] transition-transform shadow-lg shadow-yellow-500/10">
                    <i class="fas fa-arrow-left text-sm"></i>
                    Site Étudiant
                </a>
            </div>
        </aside>

        <main class="flex-1 min-w-0">
            <header class="glass-header sticky top-0 z-30 px-8 py-5 border-b border-gray-100 flex justify-between items-center">
                <div class="flex items-center gap-4 lg:hidden">
                    <button class="text-togo-green text-2xl"><i class="fas fa-bars"></i></button>
                    <span class="font-bold">Admin</span>
                </div>

                <div class="hidden md:flex bg-gray-100/50 rounded-full px-4 py-2 items-center gap-3 w-96 border border-gray-200/50">
                    <i class="fas fa-search text-gray-400 text-sm"></i>
                    <input type="text" placeholder="Rechercher une bourse..." class="bg-transparent border-none outline-none text-sm w-full font-medium">
                </div>

                <div class="flex items-center gap-6">
                    <div class="relative group">
                        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center font-bold text-togo-green cursor-pointer ring-2 ring-togo-yellow/30 ring-offset-2 overflow-hidden shadow-sm">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['nom']) ?>&background=0A3C2A&color=fff" alt="Avatar">
                        </div>
                    </div>
                    <a href="logout.php" class="w-10 h-10 flex items-center justify-center rounded-xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all duration-300">
                        <i class="fas fa-power-off"></i>
                    </a>
                </div>
            </header>

            <div class="p-8 max-w-7xl mx-auto">
                <div class="mb-10 animate__animated animate__fadeIn">
                    <h1 class="text-4xl font-extrabold text-togo-dark tracking-tight mb-2">Bonjour, <?= htmlspecialchars($user['nom']) ?> 👋</h1>
                    <p class="text-gray-500 font-medium">Voici ce qu'il se passe sur <span class="text-togo-green font-bold">Togo Bourse</span> aujourd'hui.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                    <div class="stat-card bg-white p-8 rounded-4xl border border-gray-100 shadow-sm transition-all duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-14 h-14 bg-togo-green/10 rounded-2xl flex items-center justify-center text-togo-green text-2xl">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <span class="text-green-500 bg-green-50 px-2 py-1 rounded-lg text-[10px] font-bold">+12%</span>
                        </div>
                        <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">Bourses Actives</p>
                        <h3 class="text-4xl font-black text-togo-dark"><?= $countBourses ?></h3>
                    </div>

                    <div class="stat-card bg-white p-8 rounded-4xl border border-gray-100 shadow-sm transition-all duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-2xl">
                                <i class="fas fa-users"></i>
                            </div>
                            <span class="text-blue-500 bg-blue-50 px-2 py-1 rounded-lg text-[10px] font-bold">Nouveau</span>
                        </div>
                        <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">Étudiants Inscrits</p>
                        <h3 class="text-4xl font-black text-togo-dark"><?= $countUsers ?></h3>
                    </div>

                    <div class="stat-card bg-white p-8 rounded-4xl border border-gray-100 shadow-sm transition-all duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-14 h-14 bg-togo-yellow/10 rounded-2xl flex items-center justify-center text-togo-yellow text-2xl">
                                <i class="fas fa-bolt-lightning"></i>
                            </div>
                            <span class="text-togo-green bg-togo-yellow/20 px-2 py-1 rounded-lg text-[10px] font-bold">Live</span>
                        </div>
                        <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">Trafic Total</p>
                        <h3 class="text-4xl font-black text-togo-dark"><?= $visites ?></h3>
                    </div>
                </div>

                <div class="bg-white rounded-4xl border border-gray-100 shadow-sm overflow-hidden animate__animated animate__fadeInUp">
                    <div class="p-8 border-b border-gray-50 flex flex-wrap justify-between items-center gap-4">
                        <div>
                            <h2 class="text-xl font-extrabold text-togo-dark">Dernières Publications</h2>
                            <p class="text-sm text-gray-400 font-medium">Les bourses récemment ajoutées au catalogue.</p>
                        </div>
                        <a href="ajouter.php" class="bg-togo-dark text-white px-6 py-3 rounded-2xl font-bold text-sm hover:bg-togo-green transition-colors flex items-center gap-2">
                            <i class="fas fa-plus text-xs"></i> Nouvelle Bourse
                        </a>
                    </div>
                    
                    <div class="overflow-x-auto custom-scrollbar">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50/50 text-gray-400 text-[11px] uppercase tracking-[0.15em] font-black">
                                <tr>
                                    <th class="px-8 py-5">Bourse & Organisation</th>
                                    <th class="px-8 py-5">Statut</th>
                                    <th class="px-8 py-5">Date Limite</th>
                                    <th class="px-8 py-5 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php foreach($bourses as $b): ?>
                                <tr class="hover:bg-gray-50/80 transition-all duration-200 group">
                                    <td class="px-8 py-6">
                                        <div class="flex flex-col">
                                            <span class="font-bold text-togo-dark group-hover:text-togo-green transition-colors leading-tight mb-1">
                                                <?= htmlspecialchars_decode($b['titre']) ?>
                                            </span>
                                            <span class="text-xs text-gray-400 flex items-center gap-1">
                                                <i class="fas fa-building text-[10px]"></i> <?= htmlspecialchars($b['organisation']) ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <?php 
                                            $today = date('Y-m-d');
                                            $isExpired = ($b['date_limite'] < $today);
                                        ?>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider <?= $isExpired ? 'bg-red-50 text-red-500' : 'bg-green-50 text-green-600' ?>">
                                            <span class="w-1.5 h-1.5 rounded-full <?= $isExpired ? 'bg-red-500' : 'bg-green-600' ?>"></span>
                                            <?= $isExpired ? 'Expiré' : 'Ouvert' ?>
                                        </span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-2 text-sm font-bold text-gray-600 uppercase italic">
                                            <i class="far fa-calendar-alt text-gray-300"></i>
                                            <?= date('d M Y', strtotime($b['date_limite'])) ?>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="flex justify-center items-center gap-3">
                                            <a href="modifier.php?id=<?= $b['id'] ?>" class="w-9 h-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-500 hover:bg-togo-green hover:text-white transition-all shadow-sm">
                                                <i class="fas fa-pen-to-square text-xs"></i>
                                            </a>
                                            <a href="supprimer.php?id=<?= $b['id'] ?>" 
                                               class="w-9 h-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-500 hover:bg-red-500 hover:text-white transition-all shadow-sm"
                                               onclick="return confirm('Attention ! Supprimer cette bourse ?')">
                                                <i class="fas fa-trash-can text-xs"></i>
                                            </a>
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