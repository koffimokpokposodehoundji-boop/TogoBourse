<?php
session_start();
require_once 'config.php';


// 2. Récupération du rôle
$user_id = $_SESSION['user_id']; 
$stmt = $pdo->prepare("SELECT role FROM utilisateurs WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// DEBUG : Décommente la ligne suivante si tu es bloqué pour voir ce qui cloche
// var_dump($user); die(); 

// 3. Vérification STRICTE du rôle
if (!$user || $user['role'] !== 'admin') {
    // Si l'utilisateur n'est pas admin, redirection immédiate
    header('Location: dashboard_etudiant.php?error=forbidden');
    exit();
}


$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Nettoyage des données
    $titre = htmlspecialchars($_POST['titre']);
    $organisation = htmlspecialchars($_POST['organisation']);
    $pays = htmlspecialchars($_POST['pays']);
    $type_financement = $_POST['type_financement']; 
    $date_limite = $_POST['date_limite'];
    $niveau = htmlspecialchars($_POST['niveau']);
    $domaine = htmlspecialchars($_POST['domaine']); 
    $moyenne_min = $_POST['moyenne_min'];           
    $description = htmlspecialchars($_POST['description']);
    $lien = htmlspecialchars($_POST['lien_officiel']);
    $difficulte = (int)$_POST['difficulte'];

    // --- LOGIQUE D'UPLOAD D'IMAGE ---
    // On initialise avec le chemin complet vers l'image par défaut
    $image_path_for_db = "uploads/default_bourse.png"; 
    
    if (isset($_FILES['image_bourse']) && $_FILES['image_bourse']['error'] == 0) {
        $target_dir = "uploads/";
        
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = $_FILES['image_bourse']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($file_ext, $allowed_ext)) {
            // Génération d'un nom unique
            $unique_name = time() . '_' . bin2hex(random_bytes(4)) . '.' . $file_ext;
            $target_file = $target_dir . $unique_name;

            if (move_uploaded_file($_FILES['image_bourse']['tmp_name'], $target_file)) {
                // ON ENREGISTRE LE CHEMIN COMPLET DANS LA VARIABLE
                $image_path_for_db = $target_file; 
            }
        }
    }

    // --- INSERTION EN BASE DE DONNÉES ---
    try {
        // Changement du nom de la colonne vers image_url
        $sql = "INSERT INTO bourses (titre, organisation, pays, type_financement, date_limite, niveau, domaine, moyenne_min, description, lien_officiel, difficulte, image_url) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $titre, $organisation, $pays, $type_financement, $date_limite, 
            $niveau, $domaine, $moyenne_min, $description, $lien, $difficulte, $image_path_for_db
        ]);

        $message = "
        <div class='bg-green-100 text-green-700 p-4 rounded-xl mb-6 shadow-sm border border-green-200 flex items-center gap-3 animate-bounce'>
            <i class='fas fa-check-circle text-xl'></i>
            <div>
                <p class='font-bold'>Félicitations !</p>
                <p class='text-sm'>La bourse \"$titre\" est désormais en ligne avec son visuel.</p>
            </div>
        </div>";
    } catch (PDOException $e) {
        $message = "
        <div class='bg-red-100 text-red-700 p-4 rounded-xl mb-6 border border-red-200'>
            <p class='font-bold'><i class='fas fa-exclamation-triangle'></i> Erreur SQL</p>
            <p class='text-xs'>" . $e->getMessage() . "</p>
        </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Bourse - Admin Togo Bourse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 
                        'togo-green': '#0A3C2A', 
                        'togo-yellow': '#FFCB05' 
                    },
                    borderRadius: { '3xl': '1.5rem' }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-gray-900 antialiased">

    <div class="flex min-h-screen">
        <aside class="w-72 bg-togo-green p-8 text-white hidden lg:flex flex-col shadow-2xl">
            <div class="mb-12">
                <a href="dashboard_etudiant.php" class="text-2xl font-black tracking-tighter flex items-center gap-3">
                    <div class="w-10 h-10 bg-togo-yellow rounded-xl flex items-center justify-center rotate-3">
                        <i class="fas fa-graduation-cap text-togo-green"></i>
                    </div>
                    <span>Togo <span class="text-togo-yellow">Bourse</span></span>
                </a>
            </div>

            <nav class="space-y-2 flex-1">
                <p class="text-[10px] font-bold text-white/40 uppercase tracking-[0.2em] mb-4">Menu Principal</p>
                <a href="admin-dashboard.php" class="flex items-center gap-3 p-4 rounded-2xl hover:bg-white/10 transition group">
                    <i class="fas fa-chart-pie opacity-50 group-hover:opacity-100"></i> Tableau de bord
                </a>
                <a href="admin-add.php" class="flex items-center gap-3 p-4 rounded-2xl bg-togo-yellow text-togo-green font-bold shadow-lg shadow-togo-yellow/20">
                    <i class="fas fa-plus-circle"></i> Ajouter une bourse
                </a>
                <div class="h-[1px] bg-white/10 my-6"></div>
                <a href="dashboard_etudiant.php" class="flex items-center gap-3 p-4 rounded-2xl hover:bg-white/10 transition group">
                    <i class="fas fa-external-link-alt opacity-50 group-hover:opacity-100"></i> Voir le site
                </a>
            </nav>

            <div class="bg-white/5 p-6 rounded-3xl border border-white/10">
                <p class="text-xs text-white/60 leading-relaxed">Connecté en tant qu'administrateur. Toutes les modifications sont instantanées.</p>
            </div>
        </aside>

        <main class="flex-1 p-6 lg:p-12">
            <header class="flex justify-between items-center mb-12">
                <div>
                    <h1 class="text-4xl font-black text-togo-green tracking-tight">Nouvelle Opportunité</h1>
                    <p class="text-gray-500 font-medium">Remplissez les détails pour publier une nouvelle bourse.</p>
                </div>
                <div class="flex items-center gap-4 bg-white p-2 pr-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-togo-green rounded-xl flex items-center justify-center text-white font-bold text-xl">
                        <?= strtoupper(substr($_SESSION['user_id'] ?? 'A', 0, 1)) ?>
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-sm font-bold text-togo-green">Administrateur</p>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">En ligne</p>
                    </div>
                </div>
            </header>

            <div class="max-w-4xl">
                <?= $message ?>

                <form action="" method="POST" enctype="multipart/form-data" class="bg-white p-10 rounded-[40px] shadow-sm border border-gray-100 grid md:grid-cols-2 gap-8">
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Titre de la bourse</label>
                        <input type="text" name="titre" required placeholder="ex: Bourse d'Excellence Eiffel 2026" 
                            class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-4 focus:ring-togo-green/5 focus:bg-white transition-all font-bold text-togo-green">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Visuel / Logo de l'offre</label>
                        <div class="relative group h-48">
                            <label for="imageInput" class="flex flex-col items-center justify-center w-full h-full border-2 border-dashed border-gray-200 rounded-[30px] cursor-pointer bg-gray-50 group-hover:bg-white group-hover:border-togo-green/30 transition-all overflow-hidden">
                                
                                <img id="imagePreview" src="#" alt="Aperçu" class="hidden w-full h-full object-cover absolute inset-0 z-10">
                                
                                <div id="uploadPlaceholder" class="flex flex-col items-center justify-center pt-5 pb-6 z-0">
                                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-300 mb-3 group-hover:text-togo-green transition-colors"></i>
                                    <p class="text-sm text-gray-400 font-medium">Glissez un fichier ou <span class="text-togo-green font-bold">parcourez</span></p>
                                    <p class="text-[10px] text-gray-300 mt-1 uppercase font-bold">PNG, JPG, WebP (Max 2MB)</p>
                                </div>
                                <input type="file" name="image_bourse" id="imageInput" class="hidden" accept="image/*" onchange="previewImage(event)" />
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Organisation</label>
                        <input type="text" name="organisation" required placeholder="ex: Gouvernement Français"
                            class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-4 focus:ring-togo-green/5 focus:bg-white transition-all font-bold text-togo-green">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Pays de destination</label>
                        <input type="text" name="pays" required placeholder="ex: France"
                            class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-4 focus:ring-togo-green/5 focus:bg-white transition-all font-bold text-togo-green">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Type de financement</label>
                        <select name="type_financement" required class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-4 focus:ring-togo-green/5 focus:bg-white transition-all font-bold text-togo-green appearance-none">
                            <option value="Total">💰 Entièrement financée (Total)</option>
                            <option value="Partiel">💸 Partiellement financée (Partiel)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Date de clôture</label>
                        <input type="date" name="date_limite" required
                            class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-4 focus:ring-togo-green/5 focus:bg-white transition-all font-bold text-togo-green">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Domaine d'études</label>
                        <select name="domaine" required class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-4 focus:ring-togo-green/5 focus:bg-white transition-all font-bold text-togo-green appearance-none">
                            <option value="tous">🌍 Tous domaines</option>
                            <option value="informatique">💻 Informatique / IA</option>
                            <option value="sante">🏥 Santé / Médecine</option>
                            <option value="economie">📊 Économie / Finance</option>
                            <option value="droit">⚖️ Droit / Sciences Po</option>
                            <option value="ingenierie">🛠️ Ingénierie</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Moyenne min. (/20)</label>
                        <input type="number" step="0.01" name="moyenne_min" required placeholder="ex: 12.50"
                               class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-4 focus:ring-togo-green/5 focus:bg-white transition-all font-bold text-togo-green">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Niveau d'accès</label>
                        <select name="niveau" required class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-4 focus:ring-togo-green/5 focus:bg-white transition-all font-bold text-togo-green appearance-none">
                            <option value="Tous niveaux">Tous niveaux</option>
                            <option value="Bachelier">Bachelier</option>
                            <option value="Licence">Licence</option>
                            <option value="Master">Master</option>
                            <option value="Doctorat">Doctorat</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Difficulté d'obtention</label>
                        <input type="range" name="difficulte" min="1" max="5" value="3" 
                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-togo-yellow mt-4">
                        <div class="flex justify-between text-[10px] font-bold text-gray-400 mt-2 px-1 uppercase tracking-tighter">
                            <span>Facile</span>
                            <span>Moyen</span>
                            <span>Élite</span>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Lien vers le site officiel</label>
                        <input type="url" name="lien_officiel" required placeholder="https://www.exemple.com/bourse"
                            class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:ring-4 focus:ring-togo-green/5 focus:bg-white transition-all font-bold text-togo-green">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Description & Critères d'éligibilité</label>
                        <textarea name="description" rows="5" required placeholder="Détaillez les conditions, les bénéfices et les pièces à fournir..."
                            class="w-full p-6 bg-gray-50 border border-gray-100 rounded-[30px] outline-none focus:ring-4 focus:ring-togo-green/5 focus:bg-white transition-all font-medium text-gray-600 leading-relaxed"></textarea>
                    </div>

                    <div class="md:col-span-2 pt-4">
                        <button type="submit" class="w-full bg-togo-green text-white py-5 rounded-2xl font-black text-lg hover:bg-black transition-all shadow-xl shadow-togo-green/20 flex items-center justify-center gap-3">
                            <i class="fas fa-paper-plane"></i> Publier l'Opportunité
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('imagePreview');
            const placeholder = document.getElementById('uploadPlaceholder');
            output.src = reader.result;
            output.classList.remove('hidden');
            placeholder.classList.add('opacity-0'); // Cache le texte d'upload
        };
        reader.readAsDataURL(event.target.files[0]);
    }
    </script>
</body>
</html>