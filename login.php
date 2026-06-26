<?php
session_start();
require_once 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        // On récupère l'utilisateur
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Vérification du mot de passe
        if ($user && password_verify($password, $user['mot_de_passe'])) {
            
            // Stockage des informations de session communes
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_role'] = $user['role']; // On stocke le rôle (ex: 'admin' ou 'etudiant')

            // --- LOGIQUE DE REDIRECTION SELON LE RÔLE ---
            if ($user['role'] === 'admin') {
                header("Location: admin-dashboard.php");
            } else {
                header("Location: dashboard_etudiant.php");
            }
            exit();
            
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Connexion | Togo Bourse</title>
    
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
                    }
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Arrière-plan animé */
        .animated-bg {
            background: linear-gradient(-45deg, #0a3c2a, #0d4d36, #1a1a1a, #051f15);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            position: fixed;
            inset: 0;
            z-index: -1;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        @supports (backdrop-filter: none) {
            .glass { background: rgba(255, 255, 255, 0.85); }
        }

        .input-group:focus-within i {
            color: #0A3C2A;
            transform: translateY(-50%) scale(1.1);
        }
        
        .btn-glow:hover {
            box-shadow: 0 0 20px rgba(10, 60, 42, 0.4);
        }

        /* Empêcher le scroll horizontal sur mobile */
        html, body { overflow-x: hidden; }
    </style>
</head>
<body class="p-4 md:p-8">

    <div class="animated-bg"></div>

    <div class="w-full max-w-md mx-auto animate__animated animate__fadeInUp">
        
        <div class="text-center mb-6 md:mb-10">
            <a href="index.php" class="inline-flex items-center gap-3 text-3xl md:text-4xl font-extrabold text-white mb-2 tracking-tighter hover:scale-105 transition-transform">
                <div class="bg-togo-yellow p-2 rounded-xl shadow-lg">
                    <i class="fas fa-graduation-cap text-togo-green text-xl md:text-2xl"></i>
                </div>
                <span>Togo <span class="text-togo-yellow">Bourse</span></span>
            </a>
            <p class="text-gray-300 font-medium opacity-80 text-sm md:text-base">Ravis de vous revoir !</p>
        </div>

        <div class="glass p-6 md:p-10 rounded-[2rem] md:rounded-[2.5rem] relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-24 h-24 md:w-32 md:h-32 bg-togo-yellow/10 rounded-full blur-3xl"></div>

            <?php if(!empty($error)): ?>
                <div class="animate__animated animate__shakeX bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl mb-6 flex items-start gap-3 text-xs md:text-sm font-semibold shadow-sm">
                    <i class="fas fa-circle-exclamation text-base mt-0.5"></i> 
                    <span><?= $error ?></span>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-5 md:space-y-7">
                <div class="space-y-2">
                    <label class="block text-[10px] md:text-xs font-black text-togo-green uppercase tracking-widest ml-1">Adresse Email</label>
                    <div class="relative input-group">
                        <i class="fas fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 transition-all duration-300"></i>
                        <input type="email" name="email" required placeholder="votre@email.tg" 
                            class="w-full pl-12 md:pl-14 pr-6 py-4 md:py-5 bg-white/50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-togo-green focus:border-togo-green outline-none transition-all duration-300 placeholder:text-gray-400 font-medium text-sm md:text-base">
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center ml-1">
                        <label class="block text-[10px] md:text-xs font-black text-togo-green uppercase tracking-widest">Mot de passe</label>
                        <a href="#" class="text-[10px] md:text-xs font-bold text-togo-green hover:underline opacity-70">Oublié ?</a>
                    </div>
                    <div class="relative input-group">
                        <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 transition-all duration-300"></i>
                        <input type="password" name="password" required placeholder="••••••••" 
                            class="w-full pl-12 md:pl-14 pr-6 py-4 md:py-5 bg-white/50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-togo-green focus:border-togo-green outline-none transition-all duration-300 font-medium text-sm md:text-base">
                    </div>
                </div>

                <div class="flex items-center gap-3 px-1">
                    <div class="relative flex items-center">
                        <input type="checkbox" id="remember" class="peer h-5 w-5 cursor-pointer appearance-none rounded-md border border-gray-300 checked:bg-togo-green transition-all shadow-sm">
                        <i class="fas fa-check absolute opacity-0 peer-checked:opacity-100 text-white text-[10px] left-1 pointer-events-none"></i>
                    </div>
                    <label for="remember" class="text-xs md:text-sm text-togo-green/80 font-bold cursor-pointer select-none">Se souvenir de moi</label>
                </div>

                <button type="submit" class="btn-glow w-full bg-togo-green text-white py-4 md:py-5 rounded-2xl font-black text-base md:text-lg hover:bg-togo-dark transition-all duration-300 transform active:scale-[0.98] shadow-xl flex items-center justify-center gap-3">
                    Se connecter <i class="fas fa-arrow-right-to-bracket"></i>
                </button>
            </form>
        </div>

        <p class="text-center mt-8 md:mt-10 text-white/90 font-medium animate__animated animate__fadeIn animate__delay-1s text-sm md:text-base">
            Nouveau sur la plateforme ? 
            <a href="register.php" class="text-togo-yellow font-black hover:underline decoration-2 underline-offset-4 ml-1">Créer un compte</a>
        </p>
    </div>

</body>
</html>