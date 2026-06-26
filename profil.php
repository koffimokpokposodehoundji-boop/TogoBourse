<?php 
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; 
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

function isSelected($val, $current) {
    return (string)$val === (string)$current ? 'selected' : '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Premium | Togo Bourse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 'togo-green': '#0A3C2A', 'togo-yellow': '#FFCB05', 'soft-bg': '#F8FAFC' },
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    borderRadius: { '3xl': '1.5rem', '4xl': '2rem' }
                }
            }
        }
    </script>

    <style>
        body { background-color: #059e56; overflow-x: hidden; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-reveal { opacity: 0; animation: fadeInUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .modern-input {
            transition: all 0.2s ease;
            border: 2px solid transparent;
            background: #F1F5F9;
        }

        .modern-input:focus {
            background: white;
            border-color: #0A3C2A;
            box-shadow: 0 0 0 4px rgba(10, 60, 42, 0.05);
        }

        /* Style pour les boutons de pays */
        .custom-checkbox:checked + .country-badge {
            background-color: #0A3C2A !important;
            color: white !important;
            border-color: #0A3C2A !important;
            transform: scale(1.05);
            box-shadow: 0 10px 15px -3px rgba(10, 60, 42, 0.2);
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .float-icon { animation: float 3s ease-in-out infinite; }
    </style>
</head>
<body class="font-sans antialiased text-slate-900">

    <div class="fixed top-[-10%] right-[-10%] w-[400px] h-[400px] bg-togo-yellow/10 rounded-full blur-[80px] -z-10"></div>
    <div class="fixed bottom-[-10%] left-[-10%] w-[300px] h-[300px] bg-togo-green/5 rounded-full blur-[60px] -z-10"></div>

    <header class="sticky top-0 z-50 bg-white/70 backdrop-blur-md border-b border-gray-100">
        <div class="container mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-10">
                <a href="dashboard_etudiant.php" class="flex items-center gap-2 group">
                    <div class="w-10 h-10 bg-togo-green rounded-xl flex items-center justify-center text-white group-hover:rotate-6 transition-transform">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-togo-green">Togo Bourse</span>
                </a>
            </div>

            <div class="flex items-center gap-6">
                <div class="hidden md:flex flex-col items-end">
                    <p class="text-[10px] font-black uppercase tracking-widest text-togo-green/50">Compte Étudiant</p>
                    <p class="text-sm font-bold"><?= htmlspecialchars($user['nom'] ?? 'Utilisateur') ?></p>
                </div>
                <a href="logout.php" class="w-10 h-10 flex items-center justify-center rounded-full bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all">
                    <i class="fas fa-power-off"></i>
                </a>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-6 py-12">
        <div class="max-w-6xl mx-auto">
            
            <div class="flex flex-col md:flex-row items-center gap-8 mb-12 animate-reveal">
                <div class="relative">
                    <div class="w-32 h-32 bg-togo-green rounded-4xl flex items-center justify-center text-white text-4xl font-bold shadow-2xl rotate-3">
                        <?= substr(htmlspecialchars($user['nom'] ?? 'U'), 0, 1) ?>
                    </div>
                    <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-togo-yellow rounded-2xl flex items-center justify-center border-4 border-white float-icon">
                        <i class="fas fa-pen text-xs text-togo-green"></i>
                    </div>
                </div>
                <div class="text-center md:text-left">
                    <h1 class="text-4xl font-black text-togo-green tracking-tight">Bonjour, <?= explode(' ', ($user['nom'] ?? 'Étudiant'))[0] ?> 👋</h1>
                    <p class="text-gray-500 font-medium mt-1">Personnalisez votre profil pour de meilleures opportunités.</p>
                </div>
            </div>

            <form action="update_profil.php" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 space-y-8">
                    
                    <div class="glass-card p-10 rounded-4xl animate-reveal delay-1">
                        <h2 class="text-xl font-black text-togo-green mb-8 flex items-center gap-3">
                            <span class="w-8 h-8 bg-togo-green/10 rounded-lg flex items-center justify-center"><i class="fas fa-book-open text-sm"></i></span>
                            Parcours Académique
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1 mb-2 block">Nom complet</label>
                                <input type="text" name="nom" value="<?= htmlspecialchars($user['nom'] ?? '') ?>" class="w-full p-4 modern-input rounded-2xl outline-none font-semibold">
                            </div>

                            <div>
                                <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1 mb-2 block">Série du BAC</label>
                                <select name="serie_bac" class="w-full p-4 modern-input rounded-2xl outline-none font-semibold appearance-none">
                                    <option value="">Choisir...</option>
                                    <?php foreach(['A', 'C', 'D', 'E', 'F', 'G'] as $s): ?>
                                        <option value="<?= $s ?>" <?= isSelected($s, $user['serie_bac'] ?? '') ?>>Série <?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1 mb-2 block">Dernière Moyenne</label>
                                <input type="number" step="0.01" name="moyenne" value="<?= $user['moyenne'] ?? '' ?>" class="w-full p-4 modern-input rounded-2xl outline-none font-semibold">
                            </div>

                            <div>
                                <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1 mb-2 block">Niveau actuel</label>
                                <select name="niveau" class="w-full p-4 modern-input rounded-2xl outline-none font-semibold appearance-none">
                                    <option value="bac" <?= isSelected('bac', $user['niveau'] ?? '') ?>>Bachelier</option>
                                    <option value="licence" <?= isSelected('licence', $user['niveau'] ?? '') ?>>Licence (L1, L2, L3)</option>
                                    <option value="master" <?= isSelected('master', $user['niveau'] ?? '') ?>>Master</option>
                                    <option value="doctorat" <?= isSelected('doctorat', $user['niveau'] ?? '') ?>>Doctorat</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1 mb-2 block">Domaine d'intérêt</label>
                                <select name="domaine" class="w-full p-4 modern-input rounded-2xl outline-none font-semibold appearance-none">
                                    <option value="informatique" <?= isSelected('informatique', $user['domaine'] ?? '') ?>>Informatique / Digital</option>
                                    <option value="sante" <?= isSelected('sante', $user['domaine'] ?? '') ?>>Santé / Médecine</option>
                                    <option value="droit" <?= isSelected('droit', $user['domaine'] ?? '') ?>>Droit / Sciences Po</option>
                                    <option value="economie" <?= isSelected('economie', $user['domaine'] ?? '') ?>>Économie / Gestion</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="glass-card p-10 rounded-4xl animate-reveal delay-2">
                        <h2 class="text-xl font-black text-togo-green mb-8 flex items-center gap-3">
                            <span class="w-8 h-8 bg-togo-green/10 rounded-lg flex items-center justify-center"><i class="fas fa-globe-africa text-sm"></i></span>
                            Destinations Favoris
                        </h2>
                        
                        <div class="space-y-8">
                            <?php 
                            $prefs = !empty($user['destinations_pref']) ? explode(',', strtolower($user['destinations_pref'])) : [];
                            $world_bourses = [
                                "Europe" => ["France", "Belgique", "Suisse", "Allemagne", "Russie", "Turquie", "Hongrie", "Italie"],
                                "Amérique" => ["Canada", "USA", "Brésil"],
                                "Afrique" => ["Maroc", "Sénégal", "Tunisie", "Algérie", "Afrique du Sud"],
                                "Asie & Océanie" => ["Chine", "Japon", "Corée du Sud", "Australie"]
                            ];
                            ?>

                            <?php foreach($world_bourses as $continent => $pays): ?>
                            <div>
                                <h4 class="text-xs font-black text-togo-green/40 uppercase tracking-widest mb-4 flex items-center gap-2">
                                    <?= $continent ?>
                                </h4>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    <?php foreach($pays as $p): $val = strtolower($p); ?>
                                    <label class="relative group cursor-pointer">
                                        <input type="checkbox" name="destinations[]" value="<?= $val ?>" 
                                               class="hidden custom-checkbox" <?= in_array($val, $prefs) ? 'checked' : '' ?>>
                                        <div class="country-badge flex items-center justify-center p-3 rounded-2xl bg-white border-2 border-gray-100 font-bold text-gray-500 text-xs transition-all hover:bg-slate-50">
                                            <?= $p ?>
                                        </div>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="space-y-8 animate-reveal delay-3">
                    <div class="glass-card p-8 rounded-4xl bg-togo-green !text-white shadow-xl shadow-togo-green/20">
                        <h3 class="text-lg font-bold mb-6 flex items-center gap-2">
                            <i class="fas fa-hand-holding-usd text-togo-yellow"></i> Budget souhaité
                        </h3>
                        <div class="space-y-4">
                            <label class="block p-4 rounded-2xl border-2 border-white/20 cursor-pointer has-[:checked]:bg-white has-[:checked]:text-togo-green transition-all">
                                <input type="radio" name="prise_en_charge" value="totale" class="hidden" <?= ($user['prise_en_charge'] ?? '') == 'totale' ? 'checked' : '' ?>>
                                <p class="font-black">Bourse Totale</p>
                                <p class="text-[10px] opacity-60 uppercase font-bold tracking-wider">Scolarité + Logement</p>
                            </label>
                            <label class="block p-4 rounded-2xl border-2 border-white/20 cursor-pointer has-[:checked]:bg-white has-[:checked]:text-togo-green transition-all">
                                <input type="radio" name="prise_en_charge" value="partielle" class="hidden" <?= ($user['prise_en_charge'] ?? '') == 'partielle' ? 'checked' : '' ?>>
                                <p class="font-black">Exonération</p>
                                <p class="text-[10px] opacity-60 uppercase font-bold tracking-wider">Réduction des frais</p>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-togo-yellow text-togo-green p-6 rounded-4xl font-black text-lg shadow-xl shadow-togo-yellow/20 hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3">
                        Enregistrer le profil <i class="fas fa-arrow-right"></i>
                    </button>

                    <div class="p-8 bg-blue-50/50 rounded-4xl border border-blue-100 backdrop-blur-sm">
                        <div class="flex gap-4">
                            <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center text-white shrink-0">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div>
                                <p class="text-blue-900 text-sm font-bold mb-1">Algorithme de matching</p>
                                <p class="text-blue-700/70 text-xs leading-relaxed font-medium">
                                    En complétant ces données, notre système filtrera automatiquement les bourses en Allemagne, Canada et 20+ autres pays.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <footer class="py-12 text-center text-gray-400 font-bold text-xs uppercase tracking-[0.3em]">
        &copy; 2026 Togo Bourse • 
    </footer>

</body>
</html>