<?php 
session_start();
$type = $_GET['type'] ?? '';

// Contenu des articles (Tu peux étoffer ces textes)
$articles = [
    'legalisation' => [
        'titre' => 'Comment légaliser vos documents au Togo ?',
        'icon' => 'fa-stamp',
        'contenu' => '
            <p class="mb-4">La légalisation est une étape cruciale pour vos dossiers de bourse internationale. Voici le parcours classique à Lomé :</p>
            <ul class="list-disc ml-6 space-y-2 mb-4">
                <li><strong>La Mairie :</strong> Pour les extraits de naissance et copies de diplômes.</li>
                <li><strong>La Préfecture :</strong> Souvent nécessaire pour certains actes administratifs.</li>
                <li><strong>Le Ministère des Affaires Étrangères :</strong> Indispensable pour les bourses vers l\'Europe ou le Canada.</li>
            </ul>
            <p class="bg-yellow-50 p-4 border-l-4 border-togo-yellow text-sm italic">Conseil : Prévoyez toujours des timbres fiscaux à l\'avance pour gagner du temps !</p>'
    ],
    'langue' => [
        'titre' => 'Test de langue (DELF/TCF) : Où passer l\'examen ?',
        'icon' => 'fa-language',
        'contenu' => '
            <p class="mb-4">Pour étudier en France, au Canada ou en Belgique, un test de langue est souvent exigé.</p>
            <h4 class="font-bold mb-2">Où aller au Togo ?</h4>
            <p class="mb-4 text-gray-700">Le centre principal est l\'<strong>Institut Français du Togo (IFT)</strong> situé à Lomé près de l\'Hôtel 2 Février.</p>
            <ul class="list-disc ml-6 space-y-2">
                <li><strong>TCF :</strong> Souvent requis pour le Canada et la procédure Campus France.</li>
                <li><strong>DELF/DALF :</strong> Diplômes valables à vie.</li>
            </ul>'
    ]
];

$article = $articles[$type] ?? null;

if (!$article) { header("Location: guide.php"); exit(); }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title><?= $article['titre'] ?> - Togo Bourse</title>
</head>
<body class="bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 py-12">
        <a href="guide.php" class="text-togo-green font-bold mb-8 inline-block">← Retour aux guides</a>
        
        <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
            <div class="w-16 h-16 bg-green-50 rounded-2xl flex items-center justify-center text-togo-green text-3xl mb-6">
                <i class="fas <?= $article['icon'] ?>"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-6"><?= $article['titre'] ?></h1>
            <div class="prose text-gray-600 leading-relaxed">
                <?= $article['contenu'] ?>
            </div>
        </div>
    </div>
</body>
</html>