<?php 
session_start(); 
require_once 'config.php';

// Vérification de la connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Récupération sécurisée du prénom pour la personnalisation
$prenom = isset($_SESSION['user_nom']) ? explode(' ', $_SESSION['user_nom'])[0] : 'Étudiant';

// Données des guides (tu peux en ajouter d'autres ici facilement)
$guides = [
    [
        'titre' => 'Lettre de Motivation (Bourse)',
        'description' => 'Un modèle structuré pour convaincre les commissions de sélection.',
        'format' => 'pdf',
        'icon' => 'fa-file-pdf',
        'color' => 'red',
        'lien' => 'docs/lettre_motivation.docx'
    ],
    [
        'titre' => 'Curriculum Vitae (Étudiant)',
        'description' => 'Mettez en avant votre parcours académique et vos projets.',
        'format' => 'docx',
        'icon' => 'fa-file-word',
        'color' => 'blue',
        'lien' => 'docs/modele_cv.docx'
    ]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guides & Modèles - Togo Bourse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 'togo-green': '#0A3C2A', 'togo-yellow': '#FFCB05' }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-900">

    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2 text-xl font-bold text-togo-green">
                <i class="fas fa-graduation-cap"></i> Togo Bourse
            </a>
            <nav class="hidden md:flex gap-6 font-medium text-sm">
                <a href="dashboard_etudiant.php" class="hover:text-togo-green">Accueil</a>
                <a href="bourses.php" class="hover:text-togo-green">Bourses</a>
                <a href="guide.php" class="text-togo-green font-bold border-b-2 border-togo-green">Guides</a>
                <a href="profil.php" class="hover:text-togo-green">Mon Profil</a>
                <a href="index.php" class="text-red-600 font-bold hover:text-red-800 flex items-center gap-2">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </nav>
        </div>
    </header>

    <section class="bg-togo-green py-16 text-white">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-3xl md:text-4xl font-bold mb-4 uppercase tracking-tight">Réussissez votre candidature</h1>
            <p class="text-gray-300 max-w-2xl mx-auto">
                <?php echo htmlspecialchars($prenom); ?>, téléchargez nos modèles gratuits et suivez nos guides pour maximiser vos chances.
            </p>
        </div>
    </section>

    <main class="container mx-auto px-4 py-12">
        <div class="grid lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-10">
                <div>
                    <h2 class="text-2xl font-bold text-togo-green flex items-center gap-2 mb-6">
                        <i class="fas fa-file-download"></i> Modèles de documents
                    </h2>
                    
                    <div class="grid md:grid-cols-2 gap-4">
                        <?php foreach($guides as $g): ?>
                        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 group">
                            <div class="flex justify-between items-start mb-4">
                                <div class="w-12 h-12 bg-<?php echo $g['color']; ?>-50 rounded-xl flex items-center justify-center text-<?php echo $g['color']; ?>-500 text-2xl group-hover:scale-110 transition-transform">
                                    <i class="fas <?php echo $g['icon']; ?>"></i>
                                </div>
                                <span class="text-[10px] bg-green-100 text-green-700 font-bold px-2 py-1 rounded">GRATUIT</span>
                            </div>
                            <h3 class="font-bold text-lg mb-2"><?php echo $g['titre']; ?></h3>
                            <p class="text-gray-500 text-sm mb-6"><?php echo $g['description']; ?></p>
                           <div class="mt-6">
    <a href="<?php echo $g['lien']; ?>" download class="inline-flex items-center gap-2 bg-gray-50 text-togo-green px-4 py-2 rounded-xl font-bold border border-togo-green/10 hover:bg-togo-green hover:text-white transition-all duration-300">
        Télécharger le modèle <i class="fas fa-download text-sm"></i>
    </a>
</div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <h2 class="text-2xl font-bold text-togo-green flex items-center gap-2 mb-6">
                        <i class="fas fa-lightbulb"></i> Conseils & Astuces
                    </h2>
                    <div class="space-y-4">
                        <article class="bg-white p-4 rounded-2xl border border-gray-100 flex gap-4 items-center hover:border-togo-yellow transition cursor-pointer shadow-sm">
                            <div class="hidden sm:block w-20 h-20 bg-togo-green/10 rounded-xl flex items-center justify-center text-togo-green shrink-0">
                                <i class="fas fa-stamp text-3xl"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-togo-green">Comment légaliser vos documents au Togo ?</h4>
                                <p class="text-sm text-gray-500 line-clamp-1 italic">Mairie, Préfecture, Ministère... On vous explique tout le parcours administratif à Lomé.</p>
                                 <a href="article.php?type=legalisation" class="text-xs text-togo-yellow font-bold uppercase mt-2 inline-block hover:underline">
    Lire l'article &rarr; </a>
                            </div>
                        </article>

                        <article class="bg-white p-4 rounded-2xl border border-gray-100 flex gap-4 items-center hover:border-togo-yellow transition cursor-pointer shadow-sm">
                            <div class="hidden sm:block w-20 h-20 bg-togo-green/10 rounded-xl flex items-center justify-center text-togo-green shrink-0">
                                <i class="fas fa-language text-3xl"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-togo-green">Test de langue (DELF/TCF) : Où passer l'examen ?</h4>
                                <p class="text-sm text-gray-500 line-clamp-1 italic">Les centres agréés au Togo et les dates de sessions pour 2026.</p>
                               


<a href="article.php?type=langue" class="text-xs text-togo-yellow font-bold uppercase mt-2 inline-block hover:underline">
    Lire l'article &rarr;
</a>
                            </div>
                        </article>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-togo-green rounded-3xl p-8 text-white relative overflow-hidden group shadow-lg">
                    <div class="relative z-10">
                        <h3 class="font-bold mb-3 text-xl text-togo-yellow">Besoin d'aide ?</h3>
                        <p class="text-sm text-gray-300 mb-8 leading-relaxed">Notre équipe basée à Lomé vous accompagne dans la relecture de vos dossiers et lettres de motivation.</p>
                        <a href="https://wa.me/22870782133" class="block w-full text-center bg-white text-togo-green py-4 rounded-2xl font-black hover:bg-togo-yellow transition-all shadow-lg">
    Prendre rendez-vous
</a>
                    </div>
                    <i class="fas fa-paper-plane absolute -bottom-6 -right-6 text-9xl text-white/5 transform -rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                    <h3 class="font-bold text-togo-green mb-4 flex items-center gap-2">
                        <i class="fas fa-info-circle text-togo-yellow"></i> Information
                    </h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Tous les modèles proposés sont conformes aux standards académiques internationaux. Assurez-vous de les personnaliser avec vos propres informations.
                    </p>
                </div>
            </div>

        </div>

        <div id="appointmentModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-[100] flex items-center justify-center p-4">
    <div class="bg-white rounded-[32px] p-8 max-w-md w-full shadow-2xl">
        <h3 class="text-2xl font-black text-togo-green mb-4">Besoin d'aide ?</h3>
        <p class="text-sm text-gray-500 mb-6">Laisse ton message et notre équipe à Lomé te recontactera.</p>
        
        <form action="send_appointment.php" method="POST" class="space-y-4">
            <input type="text" placeholder="Sujet (ex: Relecture CV)" class="w-full p-4 bg-accent-gray/50 rounded-2xl border-none font-bold" required>
            <textarea placeholder="Ton message..." class="w-full p-4 bg-accent-gray/50 rounded-2xl border-none font-bold h-32" required></textarea>
            
            <div class="flex gap-3">
                <button type="button" onclick="closeModal()" class="flex-1 py-4 font-bold text-gray-400">Annuler</button>
                <button type="submit" class="flex-1 bg-togo-green text-white py-4 rounded-2xl font-bold shadow-lg shadow-togo-green/20">Envoyer</button>
            </div>
        </form>
    </div>
</div>
    </main>

    <footer class="bg-white py-10 text-center text-gray-400 text-sm border-t border-gray-100 mt-12">
        <p>&copy; 2026 Togo Bourse - Réalisé par <strong>SODEHOUNDJI Koffi Mokpokpo</strong> (IAEC)</p>
    </footer>

    <script>function openModal() {
    document.getElementById('appointmentModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('appointmentModal').classList.add('hidden');
}

// Fermer si on clique à côté de la modal
window.onclick = function(event) {
    let modal = document.getElementById('appointmentModal');
    if (event.target == modal) closeModal();
}</script>

</body>
</html>