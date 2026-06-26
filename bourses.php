<?php 
session_start();
require_once 'config.php'; 

// 1. Protection
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Récupération du mode d'affichage
$view_mode = isset($_GET['view']) ? $_GET['view'] : 'matching';

// 3. Récupération complète du profil utilisateur pour le filtrage
$u_stmt = $pdo->prepare("SELECT niveau, domaine, moyenne FROM utilisateurs WHERE id = ?");
$u_stmt->execute([$user_id]);
$user = $u_stmt->fetch();

// --- CORRECTION CRUCIALE : Initialisation des variables pour éviter les crashs ---
$u_domaine = $user['domaine'] ?? 'tous';
$u_niveau  = $user['niveau'] ?? 'Tous niveaux';
$u_moyenne = $user['moyenne'] ?? 0;

// 4. Logique de requête adaptée aux filtres de la base de données
if ($view_mode === 'all') {
    // Affiche tout ce qui n'est pas expiré
    $sql = "SELECT * FROM bourses WHERE date_limite >= CURDATE() ORDER BY date_limite ASC";
    $query = $pdo->prepare($sql);
    $query->execute();
} else {
    // Algorithme de matching précis (Domaine, Niveau et Moyenne)
    $sql = "SELECT * FROM bourses 
            WHERE (domaine = :domaine OR domaine = 'tous') 
            AND (niveau = :niveau OR niveau = 'Tous niveaux')
            AND moyenne_min <= :moyenne
            AND date_limite >= CURDATE()
            ORDER BY date_limite ASC";

    $query = $pdo->prepare($sql);
    $query->execute([
        'domaine' => $u_domaine,
        'niveau'  => $u_niveau,
        'moyenne' => $u_moyenne
    ]);
}

$bourses = $query->fetchAll();
$count_matching = count($bourses); 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue des Bourses | Togo Bourse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 
                        'togo-green': '#0A3C2A', 
                        'togo-yellow': '#FFCB05',
                        'accent-gray': '#F3F4F6'
                    },
                    borderRadius: { '3xl': '1.5rem', '4xl': '2rem' }
                }
            }
        }
    </script>
    <style>
        .search-shadow { box-shadow: 0 10px 40px -10px rgba(10, 60, 42, 0.1); }
        .sidebar-sticky { top: 120px; }
        .custom-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230A3C2A'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='C19 9l-7 7-7-7'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 1rem center; background-size: 1rem; }
    </style>
</head>
<body class="bg-[#FBFBFD] font-sans antialiased">

    <header class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
        <div class="container mx-auto px-6 h-20 flex items-center justify-between">
            <a href="dashboard_etudiant.php" class="text-2xl font-black text-togo-green tracking-tighter flex items-center gap-2">
                <div class="w-10 h-10 bg-togo-yellow rounded-xl flex items-center justify-center rotate-3 shadow-lg shadow-togo-yellow/20">
                    <i class="fas fa-graduation-cap text-togo-green"></i>
                </div>
                <span>Togo <span class="text-togo-yellow">Bourse</span></span>
            </a>
            <div class="flex items-center gap-8 text-sm font-bold">
                <nav class="hidden md:flex items-center gap-8 text-gray-500 uppercase tracking-widest text-[11px]">
                    <a href="dashboard_etudiant.php" class="hover:text-togo-green transition">Accueil</a>
                    <a href="bourses.php" class="text-togo-green border-b-2 border-togo-yellow pb-1">Bourses</a>
                    <a href="guide.php" class="hover:text-togo-green transition">Guides</a>
                </nav>
                <div class="h-8 w-[1px] bg-gray-100 hidden md:block"></div>
                <a href="profil.php" class="bg-togo-green text-white px-5 py-2.5 rounded-xl font-bold flex items-center gap-2 hover:bg-black transition">
                    <i class="far fa-user-circle"></i> Profil
                </a>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-6 py-12">
        
        <div class="bg-white p-4 rounded-[32px] search-shadow border border-gray-100 mb-12 flex flex-col md:flex-row justify-between items-center gap-4 transition-all focus-within:ring-2 focus-within:ring-togo-green/10">
            <div class="relative flex-1 w-full">
                <i class="fas fa-search absolute left-6 top-1/2 -translate-y-1/2 text-togo-green/30"></i>
                <input type="text" id="searchInput" placeholder="Rechercher une destination, un domaine ou une école..." 
                       class="w-full pl-16 pr-6 py-4 rounded-2xl border-none bg-accent-gray/50 focus:bg-white text-togo-green font-medium outline-none transition-all">
            </div>
            <div class="flex items-center gap-3 px-6 py-4 bg-togo-green rounded-2xl text-white shadow-xl shadow-togo-green/20">
                <i class="fas fa-sparkles text-togo-yellow animate-pulse"></i>
                <span class="text-sm font-black uppercase tracking-tighter">
                    <span id="matchCount"><?= $count_matching ?></span> <?= $view_mode === 'all' ? 'Bourses disponibles' : 'Opportunités trouvées' ?>
                </span>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-12">
            <aside class="w-full lg:w-1/4">
                <div class="bg-white p-8 rounded-[35px] border border-gray-100 sticky sidebar-sticky shadow-sm">
                    <h3 class="font-black text-togo-green text-xl mb-8 flex items-center gap-3">
                        <i class="fas fa-filter text-togo-yellow"></i> Affiner
                    </h3>
                    
                    <div class="space-y-8">
                        <div class="flex flex-col gap-2">
                            <label class="text-[11px] font-black text-gray-400 uppercase tracking-[0.2em]">Mode d'affichage</label>
                            <a href="bourses.php?view=matching" class="flex items-center justify-between p-4 rounded-2xl text-sm font-bold transition-all <?= $view_mode != 'all' ? 'bg-togo-green text-white shadow-lg shadow-togo-green/20' : 'bg-accent-gray/50 text-togo-green hover:bg-gray-200' ?>">
                                <span>Pour moi</span>
                                <i class="fas fa-magic"></i>
                            </a>
                            <a href="bourses.php?view=all" class="flex items-center justify-between p-4 rounded-2xl text-sm font-bold transition-all <?= $view_mode == 'all' ? 'bg-togo-green text-white shadow-lg shadow-togo-green/20' : 'bg-accent-gray/50 text-togo-green hover:bg-gray-200' ?>">
                                <span>Tout voir</span>
                                <i class="fas fa-globe"></i>
                            </a>
                        </div>

                        <div class="space-y-3">
                            <label class="text-[11px] font-black text-gray-400 uppercase tracking-[0.2em]">Pays de destination</label>
                            <select id="filterCountry" class="custom-select w-full p-4 bg-accent-gray/50 rounded-2xl border-none text-sm font-bold text-togo-green focus:ring-2 focus:ring-togo-yellow transition-all">
                                <option value="">Toutes les destinations</option>
                                <?php
                                $countries = $pdo->query("SELECT DISTINCT pays FROM bourses ORDER BY pays")->fetchAll(PDO::FETCH_COLUMN);
                                foreach($countries as $country): ?>
                                    <option value="<?= htmlspecialchars($country) ?>"><?= htmlspecialchars($country) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="p-5 bg-togo-green/5 rounded-2xl border border-togo-green/10">
                            <p class="text-xs font-bold text-togo-green leading-relaxed">
                                <i class="fas fa-info-circle mr-1 text-togo-yellow"></i> 
                                <?php if($view_mode === 'all'): ?>
                                    Vous voyez l'intégralité du catalogue, y compris les offres hors profil.
                                <?php else: ?>
                                    Filtre actif : <b><?= htmlspecialchars($u_domaine) ?></b> (Moyenne : <?= $u_moyenne ?>/20).
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="flex-1 grid md:grid-cols-2 gap-8" id="boursesGrid">
                <?php if ($count_matching > 0): ?>
                    <?php foreach($bourses as $bourse): ?>
                    <?php 
                        // Calcul d'éligibilité pour marquage visuel
                        $is_eligible = ($bourse['moyenne_min'] <= $u_moyenne && 
                                       ($bourse['domaine'] == $u_domaine || $bourse['domaine'] == 'tous'));
                    ?>
                    <div class="bourse-card bg-white rounded-[40px] overflow-hidden border border-gray-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 group relative" 
                         data-title="<?= strtolower(htmlspecialchars($bourse['titre'])) ?>" 
                         data-country="<?= strtolower(htmlspecialchars($bourse['pays'])) ?>"
                         data-org="<?= strtolower(htmlspecialchars($bourse['organisation'])) ?>">
                        
                        <?php if($view_mode == 'all' && !$is_eligible): ?>
                            <div class="absolute top-4 right-4 bg-red-500 text-white text-[9px] font-black px-3 py-1 rounded-full z-10 shadow-lg border border-white/20">
                                <i class="fas fa-exclamation-triangle mr-1"></i> NON ÉLIGIBLE
                            </div>
                        <?php endif; ?>

                        <div class="h-44 bg-accent-gray relative overflow-hidden">
                            <?php 
                            // --- ADAPTATION ICI ---
                            // On utilise directement image_url car il contient "uploads/..."
                            if (!empty($bourse['image_url'])): ?>
                                <img src="<?= $bourse['image_url'] ?>" alt="<?= htmlspecialchars($bourse['titre']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-togo-green/5 to-transparent">
                                    <i class="fas fa-university text-togo-green/10 text-[100px] group-hover:scale-110 transition-transform duration-700"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="absolute top-6 left-6 flex flex-col gap-2">
                                <span class="bg-white/90 backdrop-blur px-4 py-1.5 rounded-xl text-[10px] font-black text-togo-green shadow-sm uppercase tracking-widest border border-gray-100">
                                    <?= htmlspecialchars($bourse['niveau']) ?>
                                </span>
                            </div>

                            <div class="absolute top-6 right-6 bg-togo-green/90 backdrop-blur px-4 py-1.5 rounded-xl text-white text-[10px] flex items-center gap-1.5 shadow-lg border border-white/10">
                                <?php 
                                // Sécurité si difficulte n'existe pas en base
                                $diff_val = isset($bourse['difficulte']) ? $bourse['difficulte'] : 3;
                                for($i=1; $i<=3; $i++): ?>
                                    <i class="<?= $i <= ($diff_val / 1.6) ? 'fas' : 'far' ?> fa-star text-togo-yellow"></i>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="p-8">
                            <h3 class="font-black text-2xl text-togo-green leading-tight mb-3 group-hover:text-togo-yellow transition-colors">
                                <?= htmlspecialchars_decode($bourse['titre']) ?>
                            </h3>
                            <p class="text-sm text-gray-400 font-bold mb-8 italic flex items-center gap-2">
                                <span class="w-2 h-2 bg-togo-yellow rounded-full"></span>
                                <?= htmlspecialchars($bourse['organisation']) ?>
                            </p>
                            
                            <div class="grid grid-cols-2 gap-4 mb-8">
                                <div class="bg-accent-gray/50 p-3 rounded-2xl">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-tighter">Destination</p>
                                    <p class="text-sm font-bold text-togo-green"><i class="fas fa-map-marker-alt text-togo-yellow mr-1"></i> <?= htmlspecialchars($bourse['pays']) ?></p>
                                </div>
                                <div class="bg-accent-gray/50 p-3 rounded-2xl">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-tighter">Moyenne Min.</p>
                                    <p class="text-sm font-bold text-togo-green"><?= number_format($bourse['moyenne_min'], 2) ?> / 20</p>
                                </div>
                            </div>

                            <?php 
                                $diff = strtotime($bourse['date_limite']) - time();
                                $days = ceil($diff / (60 * 60 * 24));
                                if($days <= 15 && $days > 0): 
                            ?>
                                <div class="mb-6 flex items-center gap-2 text-[11px] font-black text-red-600 bg-red-50 py-2 px-4 rounded-xl border border-red-100 animate-pulse">
                                    <i class="fas fa-clock"></i> Clôture dans <?= $days ?> jours !
                                </div>
                            <?php endif; ?>
                            
                            <a href="details-bourse.php?id=<?= $bourse['id'] ?>" class="block w-full text-center bg-togo-green text-white py-5 rounded-[24px] font-black hover:bg-black transition-all shadow-xl shadow-togo-green/10">
                                Détails & Candidature
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full py-20 text-center">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-search text-gray-200 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-togo-green mb-2">Aucune bourse trouvée</h3>
                        <p class="text-gray-400 text-sm">Réessayez en mode "Tout voir" ou ajustez votre profil.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="py-12 border-t border-gray-100 text-center">
        <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.4em]">© 2026 Togo Bourse • Réalisé par SODEHOUNDJI Koffi Mokpokpo (IAEC)</p>
    </footer>

    <script>
        const searchInput = document.getElementById('searchInput');
        const filterCountry = document.getElementById('filterCountry');
        const cards = document.getElementsByClassName('bourse-card');
        const matchCountDisplay = document.getElementById('matchCount');

        function filterBourses() {
            const searchValue = searchInput.value.toLowerCase().trim();
            const countryValue = filterCountry.value.toLowerCase().trim();
            let visibleCount = 0;

            Array.from(cards).forEach(card => {
                const title = card.getAttribute('data-title');
                const country = card.getAttribute('data-country');
                const org = card.getAttribute('data-org');

                const matchesSearch = title.includes(searchValue) || country.includes(searchValue) || org.includes(searchValue);
                const matchesCountry = countryValue === "" || country === countryValue;

                if (matchesSearch && matchesCountry) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            matchCountDisplay.innerText = visibleCount;
        }

        searchInput.addEventListener('input', filterBourses);
        filterCountry.addEventListener('change', filterBourses);
    </script>
</body>
</html>