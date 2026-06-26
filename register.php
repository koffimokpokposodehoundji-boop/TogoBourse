<?php
session_start();
require_once 'config.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $moyenne = floatval($_POST['moyenne']);
    $domaine = htmlspecialchars($_POST['domaine']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {
        $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $check->execute([$email]);
        
        if ($check->fetch()) {
            $error = "Cet email est déjà utilisé.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, moyenne, domaine) VALUES (?, ?, ?, ?, ?)");
            if ($insert->execute([$nom, $email, $hashed_password, $moyenne, $domaine])) {
                $success = "Inscription réussie !";
            } else {
                $error = "Une erreur est survenue lors de l'inscription.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | Togo Bourse</title>
    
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
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            overflow-x: hidden;
        }

        .animated-bg {
            background: linear-gradient(-45deg, #0a3c2a, #0d4d36, #1a1a1a, #051f15);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            height: 100vh;
            width: 100vw;
            position: fixed;
            top: 0;
            left: 0;
            z-index: -1;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.6);
        }

        .input-field {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-group:focus-within .input-field {
            background: white !important;
            border-color: #0A3C2A !important;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(10, 60, 42, 0.1);
        }

        .btn-glow {
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .btn-glow:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(10, 60, 42, 0.4);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #FFCB05; border-radius: 10px; }
    </style>
</head>
<body class="flex items-center justify-center p-4 py-12 min-h-screen">

    <div class="animated-bg"></div>

    <div class="max-w-2xl w-full animate__animated animate__fadeInUp relative z-10">
        
        <div class="text-center mb-10">
            <a href="index.php" class="inline-flex flex-col items-center group">
                <div class="bg-togo-yellow p-4 rounded-[2rem] shadow-2xl group-hover:rotate-6 transition-transform duration-500 mb-4">
                    <i class="fas fa-graduation-cap text-togo-green text-3xl"></i>
                </div>
                <h1 class="text-4xl font-extrabold text-white tracking-tighter">
                    Togo <span class="text-togo-yellow">Bourse</span>
                </h1>
            </a>
            <p class="text-gray-300 font-medium mt-4 opacity-80 tracking-wide uppercase text-xs">Création de profil académique</p>
        </div>

        <div class="glass p-8 md:p-12 rounded-[3rem] relative overflow-hidden">
            <div class="absolute -top-12 -left-12 w-40 h-40 bg-togo-yellow/10 rounded-full blur-3xl"></div>

            <?php if($error): ?>
                <div class="animate__animated animate__shakeX bg-red-50 border-l-4 border-red-500 text-red-700 p-5 rounded-2xl mb-8 flex items-center gap-4 text-sm font-bold">
                    <i class="fas fa-circle-exclamation text-xl"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="animate__animated animate__fadeInDown bg-green-50 border-l-4 border-green-500 text-green-700 p-5 rounded-2xl mb-8 flex items-center gap-4 text-sm font-bold">
                    <i class="fas fa-check-circle text-xl"></i> 
                    <div class="flex-1"><?= $success ?></div>
                    <a href="login.php" class="bg-green-600 text-white px-4 py-2 rounded-xl hover:bg-green-700 transition">Connexion</a>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="grid md:grid-cols-2 gap-x-8 gap-y-6">
                
                <div class="md:col-span-2 space-y-2 input-group">
                    <label class="block text-[10px] font-black text-togo-green uppercase tracking-[0.2em] ml-2">Nom complet</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-6 top-1/2 -translate-y-1/2 text-gray-400 transition-all duration-300"></i>
                        <input type="text" name="nom" required placeholder="Ex: Koffi Mokpokpo" 
                            class="input-field w-full pl-16 pr-8 py-4 bg-gray-50/50 border border-gray-100 rounded-[1.5rem] outline-none font-semibold text-togo-green">
                    </div>
                </div>

                <div class="md:col-span-2 space-y-2 input-group">
                    <label class="block text-[10px] font-black text-togo-green uppercase tracking-[0.2em] ml-2">Adresse Email Professionnelle</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-6 top-1/2 -translate-y-1/2 text-gray-400 transition-all duration-300"></i>
                        <input type="email" name="email" required placeholder="votre@email.tg" 
                            class="input-field w-full pl-16 pr-8 py-4 bg-gray-50/50 border border-gray-100 rounded-[1.5rem] outline-none font-semibold text-togo-green">
                    </div>
                </div>

                <div class="space-y-2 input-group">
                    <label class="block text-[10px] font-black text-togo-green uppercase tracking-[0.2em] ml-2">Moyenne Générale (/20)</label>
                    <div class="relative">
                        <i class="fas fa-chart-line absolute left-6 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="number" step="0.01" name="moyenne" required placeholder="15.50" 
                            class="input-field w-full pl-16 pr-8 py-4 bg-gray-50/50 border border-gray-100 rounded-[1.5rem] outline-none font-bold text-togo-green">
                    </div>
                </div>

                <div class="space-y-2 input-group">
                    <label class="block text-[10px] font-black text-togo-green uppercase tracking-[0.2em] ml-2">Domaine d'expertise</label>
                    <div class="relative">
                        <i class="fas fa-microscope absolute left-6 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <select name="domaine" class="input-field w-full pl-16 pr-8 py-4 bg-gray-50/50 border border-gray-100 rounded-[1.5rem] outline-none font-bold text-togo-green appearance-none cursor-pointer">
                            <option value="informatique">Informatique / IT</option>
                            <option value="gestion">Gestion / Économie</option>
                            <option value="medecine">Médecine</option>
                            <option value="droit">Droit / Sc. Politiques</option>
                            <option value="ingenierie">Ingénierie</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-2 input-group">
                    <label class="block text-[10px] font-black text-togo-green uppercase tracking-[0.2em] ml-2">Mot de passe</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-6 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" name="password" required placeholder="••••••••" 
                            class="input-field w-full pl-16 pr-8 py-4 bg-gray-50/50 border border-gray-100 rounded-[1.5rem] outline-none font-bold text-togo-green">
                    </div>
                </div>

                <div class="space-y-2 input-group">
                    <label class="block text-[10px] font-black text-togo-green uppercase tracking-[0.2em] ml-2">Confirmation</label>
                    <div class="relative">
                        <i class="fas fa-shield-check absolute left-6 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" name="confirm_password" required placeholder="••••••••" 
                            class="input-field w-full pl-16 pr-8 py-4 bg-gray-50/50 border border-gray-100 rounded-[1.5rem] outline-none font-bold text-togo-green">
                    </div>
                </div>

                <div class="md:col-span-2 pt-6">
                    <button type="submit" class="btn-glow w-full bg-togo-green text-white py-5 rounded-[1.5rem] font-black text-lg shadow-2xl flex items-center justify-center gap-4 group">
                        <span>Finaliser l'inscription</span>
                        <i class="fas fa-user-plus text-togo-yellow group-hover:scale-110 transition-transform"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="text-center mt-10 animate__animated animate__fadeIn animate__delay-1s">
            <p class="text-white/60 font-medium text-sm">
                Déjà membre de la communauté ? 
                <a href="login.php" class="text-togo-yellow font-black ml-2 hover:underline decoration-2 underline-offset-8">Se connecter</a>
            </p>
        </div>
    </div>

</body>
</html>