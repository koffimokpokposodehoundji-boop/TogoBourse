<?php 
require_once 'config.php'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Togo Bourse | L'Excellence Académique</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'togo-green': '#0A3C2A',
                        'togo-yellow': '#FFCB05',
                        'togo-dark': '#051f15',
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            scroll-behavior: smooth;
        }

        /* Background Animé Ultra-Moderne */
        .hero-pattern {
            background: linear-gradient(-45deg, #0a3c2a, #0d4d36, #051f15, #0a3c2a);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            position: relative;
            overflow: hidden;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .hero-pattern::before {
            content: "";
            absolute: inset-0;
            background-image: url("https://www.transparenttextures.com/patterns/cubes.png");
            opacity: 0.2;
            pointer-events: none;
        }

        /* Glassmorphism Premium */
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        /* Effets sur les cartes de service */
        .service-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .service-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px -12px rgba(10, 60, 42, 0.15);
            border-color: #FFCB05;
        }

        .text-glow {
            text-shadow: 0 0 15px rgba(255, 203, 5, 0.3);
        }

        /* Scrollbar Personnalisée */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #0a3c2a; border-radius: 10px; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 overflow-x-hidden">

    <nav class="fixed top-0 w-full z-[100] transition-all duration-300 px-6 py-4" id="mainNav">
        <div class="container mx-auto flex justify-between items-center bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl px-6 py-3">
            <div class="flex items-center gap-2 text-2xl font-extrabold text-white tracking-tighter">
                <i class="fas fa-graduation-cap text-togo-yellow animate-bounce"></i>
                <span>Togo <span class="text-togo-yellow">Bourse</span></span>
            </div>
            <div class="flex items-center gap-6">
                <a href="login.php" class="text-white/80 font-bold hover:text-togo-yellow transition-all text-sm uppercase tracking-widest">Connexion</a>
                <a href="register.php" class="bg-togo-yellow text-togo-green px-6 py-2 rounded-xl font-black hover:scale-105 transition active:scale-95 shadow-lg">S'inscrire</a>
            </div>
        </div>
    </nav>

    <section class="hero-pattern min-h-screen flex items-center justify-center text-white relative px-6 pt-20">
        <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-togo-yellow/10 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-green-400/10 rounded-full blur-[150px]"></div>

        <div class="container mx-auto flex flex-col items-center text-center space-y-10 relative z-10">
            
            <div class="inline-block px-6 py-2 rounded-full bg-togo-yellow/20 border border-togo-yellow/30 text-togo-yellow text-xs font-black uppercase tracking-[0.3em] animate__animated animate__fadeInDown">
                Portail N°1 des Bourses au Togo
            </div>

            <h1 class="text-5xl md:text-8xl font-extrabold leading-[0.9] max-w-5xl tracking-tighter animate__animated animate__zoomIn">
                Débloquez votre <br> <span class="text-togo-yellow text-glow italic">Potentiel</span> d'Excellence.
            </h1>

            <p class="text-xl text-gray-300 max-w-2xl leading-relaxed font-light opacity-90 animate__animated animate__fadeInUp animate__delay-1s">
                Accédez à des opportunités d'études internationales vérifiées. Ne laissez plus le financement freiner vos ambitions académiques.
            </p>

            <div class="flex flex-col sm:flex-row gap-6 pt-6 animate__animated animate__fadeInUp animate__delay-1s">
                <a href="register.php" class="group bg-togo-yellow text-togo-green px-12 py-5 rounded-2xl font-black text-2xl hover:shadow-[0_0_40px_rgba(255,203,5,0.4)] transition-all flex items-center">
                    S'inscrire gratuitement 
                    <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform"></i>
                </a>
            </div>

            <p class="text-sm text-gray-400 font-medium animate__animated animate__fadeIn">
                Déjà membre ? <a href="login.php" class="text-togo-yellow hover:underline font-bold transition-all">Connectez-vous ici</a>
            </p>
        </div>

        <div class="hidden lg:block absolute bottom-20 left-20 glass-card p-5 rounded-[2rem] animate-float border-white/20">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-togo-yellow rounded-full flex items-center justify-center text-togo-green">
                    <i class="fas fa-check"></i>
                </div>
                <p class="text-sm font-bold tracking-tight text-white/90">Bourses Vérifiées 2026</p>
            </div>
        </div>
        
        <div class="hidden lg:block absolute top-1/3 right-10 glass-card p-5 rounded-[2rem] animate-float [animation-delay:2s] border-white/20">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white">
                    <i class="fas fa-users"></i>
                </div>
                <p class="text-sm font-bold tracking-tight text-white/90">Communauté Active</p>
            </div>
        </div>
    </section>

    <section class="py-32 bg-white relative">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-20" data-aos="fade-up">
                <h2 class="text-4xl md:text-5xl font-black text-togo-green mb-6 tracking-tight">Pour obtenir plus d'informations et postuler</h2>
                <div class="h-1.5 w-24 bg-togo-yellow mx-auto rounded-full"></div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-10">
                <div class="service-card p-10 bg-green-200 border border-gray-100 rounded-[3rem] text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-20 h-20 bg-togo-green rounded-3xl flex items-center justify-center text-togo-yellow text-4xl mb-8 mx-auto shadow-xl shadow-togo-green/20">
                        <i class="fas fa-filter"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-togo-green mb-4">Filtrage Intelligent</h3>
                    <p class="text-gray-500 font-medium leading-relaxed italic">Trouvez des bourses qui correspondent exactement à votre moyenne et domaine d'étude.</p>
                </div>

                <div class="service-card p-10 bg-yellow-200 border border-gray-100 rounded-[3rem] text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 bg-togo-yellow rounded-3xl flex items-center justify-center text-togo-green text-4xl mb-8 mx-auto shadow-xl shadow-togo-yellow/20">
                        <i class="fas fa-bell animate-swing"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-togo-green mb-4">Alertes Instantanées</h3>
                    <p class="text-gray-500 font-medium leading-relaxed italic">Soyez informé dès qu'une nouvelle opportunité en Slovaquie ou en Italie est publiée.</p>
                </div>

                <div class="service-card p-10 bg-red-300 border border-gray-100 rounded-[3rem] text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-20 h-20 bg-togo-green rounded-3xl flex items-center justify-center text-white text-4xl mb-8 mx-auto shadow-xl shadow-togo-green/20">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-togo-green mb-4">Accompagnement</h3>
                    <p class="text-gray-500 font-medium leading-relaxed italic">Accédez à nos guides exclusifs pour réussir votre lettre de motivation et vos dossiers.</p>
                </div>
            </div>

            <div class="mt-24 text-center" data-aos="zoom-in">
                <a href="register.php" class="inline-block relative overflow-hidden group bg-togo-green text-white px-16 py-6 rounded-2xl font-black text-xl shadow-2xl transition-all hover:bg-togo-dark active:scale-95">
                    <span class="relative z-10">Rejoindre la plateforme maintenant</span>
                    <div class="absolute inset-0 bg-togo-yellow translate-y-full group-hover:translate-y-0 transition-transform duration-300 -z-0"></div>
                </a>
            </div>
        </div>
    </section>

    <footer class="bg-togo-dark py-12 text-center text-white/40 font-bold text-sm uppercase tracking-widest">
        &copy; 2026 Togo Bourse • Tous droits réservés
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-out-expo'
        });

        // Gestion du scroll nav
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                nav.classList.add('py-2');
                nav.children[0].classList.replace('bg-white/5', 'bg-togo-green/90');
                nav.children[0].classList.add('shadow-2xl');
            } else {
                nav.classList.remove('py-2');
                nav.children[0].classList.replace('bg-togo-green/90', 'bg-white/5');
                nav.children[0].classList.remove('shadow-2xl');
            }
        });
    </script>
</body>
</html>