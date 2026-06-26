<?php 
session_start();
require_once 'config.php';

// 1. Vérification de la session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// 2. Récupération de la bourse via l'URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM bourses WHERE id = ?");
$stmt->execute([$id]);
$bourse = $stmt->fetch();

if (!$bourse) { 
    header('Location: bourses.php'); 
    exit(); 
}

// 3. Récupération des informations de l'étudiant connecté
$user_id = $_SESSION['user_id']; 
$uStmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$uStmt->execute([$user_id]);
$user = $uStmt->fetch();

// 4. Calcul dynamique de la compatibilité
$score = 0;

// CORRECTION ICI : Récupération propre de la moyenne de la BDD
// Si 'moyenne_requise' est vide en BDD, on met 10.00 par défaut
$moyenne_requise = (float)($bourse['moyenne_min'] ?? 10.00);
$moyenne_user = (float)($user['moyenne'] ?? 0.00);

$moyenne_ok = ($moyenne_user >= $moyenne_requise);
if($moyenne_ok) $score += 50;

// Vérification du domaine
$domaine_user = strtolower(trim($user['domaine'] ?? ''));
$domaine_bourse = strtolower(trim($bourse['domaine_eligible'] ?? 'tous'));
$domaine_ok = ($domaine_bourse == 'tous' || $domaine_bourse == 'tous domaines' || $domaine_user == $domaine_bourse);
if($domaine_ok) $score += 50;

// Calcul des jours restants
$date_limite = strtotime($bourse['date_limite']);
$maintenant = time();
$diff_secondes = $date_limite - $maintenant;
$jours_restants = ceil($diff_secondes / 86400);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($bourse['titre']) ?> - Togo Bourse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-900">

    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2 text-xl font-bold text-emerald-900">
                <i class="fas fa-graduation-cap text-emerald-700"></i> Togo Bourse
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm font-medium text-gray-600"><?= htmlspecialchars($user['nom'] ?? 'Étudiant') ?></span>
                <div class="w-10 h-10 bg-emerald-900 text-white rounded-full flex items-center justify-center font-bold">
                    <?= strtoupper(substr($user['nom'] ?? 'E', 0, 1)) ?>
                </div>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8">
        <nav class="flex text-sm text-gray-500 mb-6 italic">
            <a href="index.php" class="hover:text-emerald-700">Accueil</a> <span class="mx-2">/</span> 
            <a href="bourses.php" class="hover:text-emerald-700">Bourses</a> <span class="mx-2">/</span> 
            <span class="text-emerald-900 font-bold"><?= htmlspecialchars($bourse['titre']) ?></span>
        </nav>

        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
                    <h1 class="text-3xl font-bold text-emerald-900 mb-2"><?= htmlspecialchars($bourse['titre']) ?></h1>
                    <p class="text-gray-500 mb-6"><?= htmlspecialchars($bourse['organisation'] ?? $bourse['pays']) ?></p>
                    
                    <div class="mb-6">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Difficulté</p>
                        <div class="flex text-yellow-400">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <i class="<?= $i <= ($bourse['difficulte'] ?? 3) ? 'fas' : 'far' ?> fa-star"></i>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4 py-6 border-y border-gray-50 text-center">
                        <div>
                            <i class="fas fa-map-marker-alt text-emerald-700 mb-2"></i>
                            <p class="text-xs text-gray-400 uppercase">Pays</p>
                            <p class="font-bold"><?= htmlspecialchars($bourse['pays']) ?></p>
                        </div>
                        <div>
                            <i class="fas fa-user-graduate text-emerald-700 mb-2"></i>
                            <p class="text-xs text-gray-400 uppercase">Niveau</p>
                            <p class="font-bold"><?= htmlspecialchars($bourse['niveau'] ?? 'Tous niveaux') ?></p>
                        </div>
                        <div>
                            <i class="fas fa-calendar-alt text-red-500 mb-2"></i>
                            <p class="text-xs text-gray-400 uppercase">Échéance</p>
                            <p class="font-bold text-red-600"><?= date('d M Y', strtotime($bourse['date_limite'])) ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
                    <h2 class="text-2xl font-bold text-emerald-900 mb-4">Description de la bourse</h2>
                    <div class="text-gray-600 leading-relaxed mb-8">
                        <?= nl2br(htmlspecialchars($bourse['description'])) ?>
                    </div>

                    <h2 class="text-xl font-bold text-emerald-900 mb-4">Critères d'éligibilité</h2>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-gray-600">
                            <i class="fas <?= $moyenne_ok ? 'fa-check-circle text-emerald-500' : 'fa-times-circle text-red-500' ?>"></i>
                            Avoir obtenu une moyenne minimale de <span class="font-bold text-emerald-900"><?= number_format($moyenne_requise, 2) ?>/20</span>.
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <i class="fas fa-check-circle text-emerald-500"></i>
                            Être de nationalité Togolaise.
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <i class="fas <?= $domaine_ok ? 'fa-check-circle text-emerald-500' : 'fa-times-circle text-red-500' ?>"></i>
                            Domaines acceptés : <?= htmlspecialchars($bourse['domaine_eligible'] ?? 'Tous domaines') ?>.
                        </li>
                    </ul>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white p-6 rounded-2xl border-2 border-red-50 shadow-xl">
                    <div class="flex items-center gap-2 text-red-600 font-bold mb-4">
                        <i class="fas fa-fire"></i>
                        <span>
                            <?php if($jours_restants > 0): ?> Plus que <?= $jours_restants ?> jours !
                            <?php elseif($jours_restants == 0): ?> Dernier jour !
                            <?php else: ?> Inscriptions closes <?php endif; ?>
                        </span>
                    </div>
                    <a href="<?= htmlspecialchars($bourse['lien_officiel'] ?? '#') ?>" target="_blank" class="block w-full bg-emerald-900 text-white text-center py-4 rounded-xl font-bold hover:bg-emerald-800 transition shadow-lg">
                        Postuler maintenant <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                    </a>
                </div>

                <div class="bg-blue-50 p-6 rounded-2xl border border-blue-100 shadow-sm">
                    <h3 class="font-bold text-blue-900 mb-4 flex items-center gap-2">
                        <i class="fas fa-robot"></i> Analyse du profil
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center bg-white p-3 rounded-lg border border-blue-100">
                            <span class="text-xs text-gray-500">Ta moyenne (<?= number_format($moyenne_user, 2) ?>)</span>
                            <span class="<?= $moyenne_ok ? 'text-green-600' : 'text-red-500' ?> text-xs font-bold">
                                <i class="fas <?= $moyenne_ok ? 'fa-check-circle' : 'fa-times-circle' ?>"></i> <?= $moyenne_ok ? 'OK' : 'Insuffisant' ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center bg-white p-3 rounded-lg border border-blue-100">
                            <span class="text-xs text-gray-500">Ton domaine (<?= htmlspecialchars($user['domaine']) ?>)</span>
                            <span class="<?= $domaine_ok ? 'text-green-600' : 'text-red-500' ?> text-xs font-bold">
                                <i class="fas <?= $domaine_ok ? 'fa-check-circle' : 'fa-times-circle' ?>"></i> <?= $domaine_ok ? 'OK' : 'Inadapté' ?>
                            </span>
                        </div>
                        <div class="<?= $score >= 100 ? 'bg-emerald-600' : 'bg-blue-600' ?> text-white p-4 rounded-xl mt-4 text-center">
                            <p class="text-[10px] uppercase tracking-widest opacity-80 mb-1">Score de compatibilité</p>
                            <p class="text-3xl font-black"><?= $score ?>%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>