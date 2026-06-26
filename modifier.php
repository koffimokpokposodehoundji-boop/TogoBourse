<?php 
session_start();
require_once 'config.php'; 

// 1. Vérification de l'ID
if (!isset($_GET['id'])) {
    header('Location: admin-dashboard.php');
    exit();
}

$id = $_GET['id'];

// 2. Récupération des données actuelles
$stmt = $pdo->prepare("SELECT * FROM bourses WHERE id = ?");
$stmt->execute([$id]);
$bourse = $stmt->fetch();

if (!$bourse) { 
    die("Bourse introuvable."); 
}

// 3. Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $organisation = $_POST['organisation'];
    $pays = $_POST['pays'];
    $date_limite = $_POST['date_limite'];
    $moyenne_min = $_POST['moyenne_min'];
    $description = $_POST['description'];
    $lien_officiel = $_POST['lien_officiel'];
    $domaine = $_POST['domaine'];
    $niveau = $_POST['niveau'];
    $difficulte = $_POST['difficulte'];
    
    // Gestion de l'image (Logique URL complète)
    // On récupère l'ancienne valeur pour ne pas la perdre
    $image_url = $bourse['image_url']; 

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $new_name = uniqid('bourse_', true) . "." . $ext;
            $destination = 'uploads/' . $new_name;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                // Suppression physique de l'ancienne image si elle existe et n'est pas l'image par défaut
                if (!empty($bourse['image_url']) && strpos($bourse['image_url'], 'default_bourse.png') === false) {
                    $old_path = $bourse['image_url'];
                    if (file_exists($old_path)) {
                        unlink($old_path);
                    }
                }
                $image_url = $destination; 
            }
        }
    }

    // --- CORRECTION : Mise à jour des deux colonnes image_url ET image pour éviter les conflits ---
    $sql = "UPDATE bourses SET 
            titre = ?, organisation = ?, pays = ?, date_limite = ?, 
            moyenne_min = ?, description = ?, lien_officiel = ?, 
            image_url = ?, image = ?, domaine = ?, niveau = ?, difficulte = ? 
            WHERE id = ?";
    
    $update = $pdo->prepare($sql);
    try {
        $update->execute([
            $titre, $organisation, $pays, $date_limite, 
            $moyenne_min, $description, $lien_officiel, 
            $image_url, $image_url, // On met la même valeur dans les deux colonnes
            $domaine, $niveau, $difficulte, $id
        ]);
        header('Location: admin-dashboard.php?update_success=1');
        exit();
    } catch (PDOException $e) {
        $erreur = "Erreur SQL : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Bourse - Togo Bourse Admin</title>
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
<body class="bg-[#FBFBFD] p-4 md:p-12 font-sans">

    <div class="max-w-4xl mx-auto bg-white p-8 md:p-12 rounded-[40px] shadow-sm border border-gray-100">
        <div class="flex items-center gap-4 mb-10">
            <a href="admin-dashboard.php" class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-400 hover:text-togo-green transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-3xl font-black text-togo-green tracking-tighter">Modifier l'opportunité</h1>
        </div>

        <?php if(isset($erreur)): ?>
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 font-bold rounded-r-xl">
                <?= $erreur ?>
            </div>
        <?php endif; ?>

        <form action="modifier.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data" class="space-y-8">
            
            <div class="bg-accent-gray/30 p-6 rounded-3xl border border-dashed border-gray-200">
                <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-4">Visuel de la bourse</label>
                <div class="flex flex-col md:flex-row items-center gap-6">
                    <div class="relative group">
                        <?php 
                            // Priorité à image_url, sinon image, sinon défaut
                            $img_path = !empty($bourse['image_url']) ? $bourse['image_url'] : 
                                       (!empty($bourse['image']) ? $bourse['image'] : 'uploads/default_bourse.png');
                        ?>
                        <img src="<?= $img_path ?>" class="w-32 h-32 object-cover rounded-[2rem] border-4 border-white shadow-lg" id="preview">
                        <div class="absolute inset-0 bg-black/40 rounded-[2rem] opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                             <i class="fas fa-sync-alt text-white"></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="image" id="imgInput" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-black file:bg-togo-green file:text-white hover:file:bg-black transition cursor-pointer">
                        <p class="text-[10px] text-gray-400 mt-2 font-bold uppercase italic">Laissez vide pour conserver l'image actuelle</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase text-gray-400 ml-2">Titre du programme</label>
                    <input type="text" name="titre" value="<?= htmlspecialchars($bourse['titre']) ?>" required class="w-full p-4 rounded-2xl border-none bg-gray-50 focus:ring-2 focus:ring-togo-green font-bold text-togo-green outline-none">
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase text-gray-400 ml-2">Organisation / Université</label>
                    <input type="text" name="organisation" value="<?= htmlspecialchars($bourse['organisation']) ?>" required class="w-full p-4 rounded-2xl border-none bg-gray-50 focus:ring-2 focus:ring-togo-green font-bold text-togo-green outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase text-gray-400 ml-2">Pays</label>
                    <input type="text" name="pays" value="<?= htmlspecialchars($bourse['pays']) ?>" required class="w-full p-4 rounded-2xl border-none bg-gray-50 focus:ring-2 focus:ring-togo-green font-bold text-togo-green outline-none">
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase text-gray-400 ml-2">Date Limite</label>
                    <input type="date" name="date_limite" value="<?= $bourse['date_limite'] ?>" required class="w-full p-4 rounded-2xl border-none bg-gray-50 focus:ring-2 focus:ring-togo-green font-bold text-togo-green outline-none">
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase text-gray-400 ml-2">Moyenne Min. (/20)</label>
                    <input type="number" step="0.01" name="moyenne_min" value="<?= $bourse['moyenne_min'] ?>" required class="w-full p-4 rounded-2xl border-none bg-gray-50 focus:ring-2 focus:ring-togo-green font-bold text-togo-green outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase text-gray-400 ml-2">Domaine d'études</label>
                    <select name="domaine" class="w-full p-4 rounded-2xl border-none bg-gray-50 focus:ring-2 focus:ring-togo-green font-bold text-togo-green outline-none appearance-none">
                        <option value="tous" <?= $bourse['domaine'] == 'tous' ? 'selected' : '' ?>>Tous les domaines</option>
                        <option value="Informatique" <?= $bourse['domaine'] == 'Informatique' ? 'selected' : '' ?>>Informatique</option>
                        <option value="Médecine" <?= $bourse['domaine'] == 'Médecine' ? 'selected' : '' ?>>Médecine</option>
                        <option value="Droit" <?= $bourse['domaine'] == 'Droit' ? 'selected' : '' ?>>Droit</option>
                        <option value="Économie" <?= $bourse['domaine'] == 'Économie' ? 'selected' : '' ?>>Économie</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase text-gray-400 ml-2">Niveau requis</label>
                    <select name="niveau" class="w-full p-4 rounded-2xl border-none bg-gray-50 focus:ring-2 focus:ring-togo-green font-bold text-togo-green outline-none appearance-none">
                        <option value="Tous niveaux" <?= $bourse['niveau'] == 'Tous niveaux' ? 'selected' : '' ?>>Tous niveaux</option>
                        <option value="Licence" <?= $bourse['niveau'] == 'Licence' ? 'selected' : '' ?>>Licence</option>
                        <option value="Master" <?= $bourse['niveau'] == 'Master' ? 'selected' : '' ?>>Master</option>
                        <option value="Doctorat" <?= $bourse['niveau'] == 'Doctorat' ? 'selected' : '' ?>>Doctorat</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase text-gray-400 ml-2">Difficulté (Étoiles)</label>
                    <select name="difficulte" class="w-full p-4 rounded-2xl border-none bg-gray-50 focus:ring-2 focus:ring-togo-green font-bold text-togo-green outline-none appearance-none">
                        <option value="1" <?= $bourse['difficulte'] == 1 ? 'selected' : '' ?>>1 - Très accessible</option>
                        <option value="2" <?= $bourse['difficulte'] == 2 ? 'selected' : '' ?>>2 - Modérée</option>
                        <option value="3" <?= $bourse['difficulte'] == 3 ? 'selected' : '' ?>>3 - Sélective</option>
                        <option value="4" <?= $bourse['difficulte'] == 4 ? 'selected' : '' ?>>4 - Très sélective</option>
                        <option value="5" <?= $bourse['difficulte'] == 5 ? 'selected' : '' ?>>5 - Excellence</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[11px] font-black uppercase text-gray-400 ml-2">Lien Officiel vers la candidature</label>
                <input type="url" name="lien_officiel" value="<?= htmlspecialchars($bourse['lien_officiel']) ?>" required class="w-full p-4 rounded-2xl border-none bg-gray-50 focus:ring-2 focus:ring-togo-green font-bold text-togo-green outline-none">
            </div>

            <div class="space-y-2">
                <label class="text-[11px] font-black uppercase text-gray-400 ml-2">Description détaillée</label>
                <textarea name="description" rows="6" required class="w-full p-6 rounded-[2rem] border-none bg-gray-50 focus:ring-2 focus:ring-togo-green font-medium text-togo-green outline-none"><?= htmlspecialchars($bourse['description']) ?></textarea>
            </div>

            <div class="flex flex-col md:flex-row gap-4 pt-4">
                <button type="submit" class="flex-[2] bg-togo-green text-white font-black py-5 rounded-2xl shadow-xl shadow-togo-green/20 hover:bg-black transition-all transform hover:-translate-y-1">
                    Enregistrer les modifications
                </button>
                <a href="admin-dashboard.php" class="flex-1 bg-white text-gray-400 font-black py-5 rounded-2xl border border-gray-100 text-center hover:bg-gray-50 transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>

    <script>
        const imgInput = document.getElementById('imgInput');
        const preview = document.getElementById('preview');
        
        imgInput.onchange = evt => {
            const [file] = imgInput.files
            if (file) {
                preview.src = URL.createObjectURL(file)
            }
        }
    </script>

</body>
</html>