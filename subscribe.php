<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);
    
    // On l'ajoute à une table "abonnements" (à créer en SQL)
    $stmt = $pdo->prepare("INSERT INTO abonnements (email) VALUES (?)");
    if ($stmt->execute([$email])) {
        echo "<script>alert('Merci ! Vous recevrez nos prochaines alertes.'); window.location.href='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>S'abonner aux alertes - Togo Bourse</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-3xl shadow-xl max-w-md w-full border border-gray-100">
        <h2 class="text-2xl font-bold text-[#0A3C2A] mb-4">Alerte Bourses 🔔</h2>
        <p class="text-gray-500 mb-6 text-sm">Entrez votre email pour être prévenu dès qu'une nouvelle bourse est publiée.</p>
        
        <form action="" method="POST" class="space-y-4">
            <input type="email" name="email" required placeholder="votre@email.com" 
                   class="w-full p-3 bg-gray-50 border rounded-xl outline-none focus:ring-2 focus:ring-[#0A3C2A]">
            <button type="submit" class="w-full bg-[#0A3C2A] text-white py-3 rounded-xl font-bold">
                M'abonner aux notifications
            </button>
        </form>
    </div>
</body>
</html>