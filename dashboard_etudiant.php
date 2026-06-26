<?php 
require_once 'config.php'; 
include 'counter.php';

// On récupère les 3 bourses les plus récentes
$query = $pdo->query("SELECT * FROM bourses ORDER BY id DESC LIMIT 3");
$bourses = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Togo Bourse - Excellence & Opportunités</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'togo-green': '#0A3C2A',
                        'togo-yellow': '#FFCB05',
                        'soft-gray': '#F8F9FA'
                    },
                    borderRadius: {
                        '4xl': '2rem',
                        '5xl': '3rem',
                    }
                }
            }
        }
    </script>
    
    <style>
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        .hero-float { animation: float 6s ease-in-out infinite; }
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .hero-gradient {
            background: radial-gradient(circle at top right, #165d44, #0A3C2A);
        }
        .card-hover:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px -12px rgba(10, 60, 42, 0.15);
        }
    </style>
</head>
<body class="bg-white font-sans antialiased text-gray-900">

    <header class="fixed top-0 w-full bg-white/90 backdrop-blur-lg z-50 border-b border-gray-100/50 transition-all">
        <div class="container mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3 text-2xl font-black text-togo-green tracking-tighter">
                <div class="w-10 h-10 bg-togo-yellow rounded-xl flex items-center justify-center rotate-3 shadow-lg shadow-togo-yellow/20">
                    <i class="fas fa-graduation-cap text-togo-green"></i>
                </div>
                <span>Togo <span class="text-togo-yellow">Bourse</span></span>
            </div>
            
            <nav class="hidden md:flex items-center gap-10 font-bold text-gray-500 uppercase text-xs tracking-widest">
                <a href="index.php" class="text-togo-green border-b-2 border-togo-yellow pb-1">Accueil</a>
                <a href="bourses.php" class="hover:text-togo-green transition">Bourses</a>
                <a href="guide.php" class="hover:text-togo-green transition">Guides</a>
                <a href="index.php" class="text-red-500 flex items-center gap-2 hover:scale-105 transition">
                    <i class="fas fa-power-off"></i> Déconnexion
                </a>
            </nav>
            
            <a href="profil.php" class="hidden sm:flex items-center gap-2 bg-togo-green text-white px-7 py-3 rounded-2xl font-bold shadow-xl shadow-togo-green/20 hover:bg-black transition-all">
                <i class="far fa-user-circle text-lg"></i> Mon Profil
            </a>
        </div>
    </header>

    <section class="pt-40 pb-24 hero-gradient rounded-b-[80px] text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-togo-yellow/10 rounded-full blur-[120px] -mr-48 -mt-48"></div>
        
        <div class="container mx-auto px-6 flex flex-col lg:flex-row items-center gap-16">
            <div class="lg:w-3/5 space-y-10 text-center lg:text-left z-10">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 text-togo-yellow text-xs font-black uppercase tracking-widest">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-togo-yellow opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-togo-yellow"></span>
                    </span>
                    Portail Étudiant 
                </div>
                
                <h1 class="text-5xl md:text-7xl font-black leading-[1] tracking-tight">
                    Propulsez votre <br>
                    <span class="text-togo-yellow">avenir académique.</span>
                </h1>
                
                <p class="text-xl text-gray-300 max-w-2xl leading-relaxed font-medium">
                    Togo Bourse centralise, vérifie et filtre les meilleures opportunités internationales pour la jeunesse togolaise.
                </p>
                
                <div class="flex flex-wrap justify-center lg:justify-start gap-5">
                    <a href="bourses.php" class="bg-togo-yellow text-togo-green px-10 py-5 rounded-3xl font-black text-lg hover:scale-105 transition shadow-2xl shadow-togo-yellow/30">
                        Explorer les bourses
                    </a>
                    <a href="guide.php" class="glass px-10 py-5 rounded-3xl font-black text-lg hover:bg-white/10 transition">
                        Comment postuler ?
                    </a>
                </div>
            </div>
            
            <div class="lg:w-2/5 w-full hero-float">
                <div class="relative p-2 bg-white/5 border border-white/10 rounded-[50px] backdrop-blur-sm shadow-2xl overflow-hidden group">
                    <div class="aspect-[4/5] bg-deep-dark rounded-[40px] flex flex-col items-center justify-center p-8 text-center relative overflow-hidden">
                        <i class="fas fa-university text-togo-yellow/20 text-[180px] absolute -bottom-10 -right-10 rotate-12"></i>
                        <div class="relative z-10">
                             <div class="w-24 h-24 bg-togo-yellow rounded-3xl flex items-center justify-center text-togo-green text-4xl mb-6 mx-auto shadow-2xl">
                                <i class="fas fa-globe-africa"></i>
                             </div>
                             <h4 class="text-2xl font-black mb-2">ETUDIANT</h4>
                             <p class="text-white/60 font-medium italic">Accès direct aux bourses d'excellence du Togo vers le monde.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-28 container mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-8">
            <div class="max-w-2xl">
                <h2 class="text-4xl md:text-5xl font-black text-togo-green tracking-tight mb-4">Dernières Opportunités</h2>
                <div class="h-2 w-20 bg-togo-yellow rounded-full mb-6"></div>
                <p class="text-gray-500 text-lg font-bold">Ne manquez pas les programmes clôturant prochainement.</p>
            </div>
            <a href="bourses.php" class="group bg-soft-gray px-8 py-4 rounded-2xl font-black text-togo-green hover:bg-togo-yellow transition-all flex items-center gap-3">
                Catalogue complet <i class="fas fa-arrow-right group-hover:translate-x-2 transition"></i>
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-12">
            <?php foreach($bourses as $bourse): ?>
            <div class="group card-hover bg-white rounded-[45px] border border-gray-100 p-3 transition-all duration-500 shadow-sm">
                
                <div class="aspect-video bg-togo-green/5 rounded-[35px] overflow-hidden relative flex items-center justify-center">
                    <?php if(!empty($bourse['image_url']) && file_exists($bourse['image_url'])): ?>
                        <img src="<?= htmlspecialchars($bourse['image_url']) ?>" alt="<?= htmlspecialchars($bourse['titre']) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-togo-green/20 to-transparent"></div>
                        <i class="fas fa-graduation-cap text-togo-green/10 text-7xl group-hover:scale-110 transition-transform duration-500"></i>
                    <?php endif; ?>
                    
                    <span class="absolute top-5 left-5 bg-white/90 backdrop-blur px-4 py-1.5 rounded-2xl text-[10px] font-black text-togo-green uppercase tracking-widest shadow-sm">
                        <?= htmlspecialchars($bourse['niveau_requis'] ?? 'Tous niveaux') ?>
                    </span>
                </div>
                
                <div class="p-8">
                    <h3 class="text-2xl font-black text-togo-green mb-3 leading-snug group-hover:text-togo-yellow transition line-clamp-2">
                        <?= htmlspecialchars($bourse['titre']) ?>
                    </h3>
                    <p class="text-sm text-gray-400 font-bold mb-8 uppercase tracking-tighter italic">
                        <i class="far fa-building mr-2"></i> <?= htmlspecialchars($bourse['organisation']) ?>
                    </p>
                    
                    <div class="flex justify-between items-center py-5 border-t border-gray-50 text-[13px] font-black text-gray-700">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-togo-yellow"></i>
                            <?= htmlspecialchars($bourse['pays_destination'] ?? 'International') ?>
                        </span>
                        <span class="text-red-500 bg-red-50 px-3 py-1 rounded-lg italic">
                            <i class="far fa-clock mr-1"></i> <?= date('d M Y', strtotime($bourse['date_limite'])) ?>
                        </span>
                    </div>
                    
                    <a href="details-bourse.php?id=<?= $bourse['id'] ?>" class="block w-full text-center bg-togo-green text-white py-5 rounded-[24px] font-black mt-4 hover:bg-black transition-all shadow-xl shadow-togo-green/10">
                        Consulter l'offre
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="bg-togo-green py-32 rounded-[80px] my-10 mx-4 overflow-hidden relative">
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-togo-yellow opacity-5 blur-[100px]"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-24">
                <h2 class="text-4xl md:text-5xl font-black text-white mb-6 tracking-tight">Pourquoi nous faire confiance ?</h2>
                <p class="text-togo-yellow font-bold uppercase tracking-[0.3em] text-sm">Le standard d'excellence IAEC</p>
            </div>

            <div class="grid md:grid-cols-3 gap-16">
                <div class="group text-center space-y-6">
                    <div class="w-24 h-24 bg-white/10 text-togo-yellow rounded-[40px] flex items-center justify-center text-4xl mx-auto border border-white/5 group-hover:rotate-6 transition-transform">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h4 class="text-2xl font-black text-white">Zéro Arnaque</h4>
                    <p class="text-gray-400 text-base leading-relaxed font-medium">Chaque lien est testé manuellement par nos équipes basées à Lomé avant publication.</p>
                </div>
                
                <div class="group text-center space-y-6">
                    <div class="w-24 h-24 bg-togo-yellow text-togo-green rounded-[40px] flex items-center justify-center text-4xl mx-auto shadow-2xl shadow-togo-yellow/20 group-hover:-rotate-6 transition-transform">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h4 class="text-2xl font-black text-white">Rapidité</h4>
                    <p class="text-gray-400 text-base leading-relaxed font-medium">Soyez les premiers informés des nouvelles bourses grâce à nos alertes instantanées.</p>
                </div>

                <div class="group text-center space-y-6">
                    <div class="w-24 h-24 bg-white/10 text-blue-400 rounded-[40px] flex items-center justify-center text-4xl mx-auto border border-white/5 group-hover:rotate-6 transition-transform">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h4 class="text-2xl font-black text-white">IA Matching</h4>
                    <p class="text-gray-400 text-base leading-relaxed font-medium">Un algorithme intelligent qui sélectionne les offres selon votre moyenne et domaine.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-16 text-center">
        <div class="flex flex-col items-center gap-6">
            <div class="flex items-center gap-4 text-gray-300">
                <div class="h-[1px] w-12 bg-gray-200"></div>
                <i class="fas fa-graduation-cap"></i>
                <div class="h-[1px] w-12 bg-gray-200"></div>
            </div>
            <p class="text-xs font-black text-gray-400 uppercase tracking-[0.4em]">
                © 2026 Togo Bourse — Projet d'Étude par <span class="text-togo-green">SODEHOUNDJI Koffi Mokpokpo</span>
            </p>
        </div>
    </footer>

</body>
</html>