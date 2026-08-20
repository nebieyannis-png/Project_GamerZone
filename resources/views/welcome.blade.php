<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>GamerZone - Le Hub Social Gaming</title>

    <!-- Logo dans l'onglet du navigateur -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'gamer-dark': '#07090E',
                        'gamer-card': '#0D111A',
                        'gamer-green': '#22C55E',
                        'gamer-blurple': '#6366F1',
                    },
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #07090E;
            overflow-x: hidden;
            position: relative;
        }

        #particles-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }

        .glass-card {
            background: rgba(13, 17, 26, 0.8);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
        }
    </style>
</head>

<body class="antialiased text-gray-300 font-sans flex flex-col min-h-screen">

    <canvas id="particles-canvas"></canvas>

    <!-- En-tête (Navigation) -->
    <header class="bg-[#07090E]/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-800/60">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <!-- Logo et Nom -->
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo GamerZone"
                    class="w-10 h-10 rounded-full shadow-lg border-2 border-gamer-green object-cover">
                <span class="text-2xl font-bold text-white tracking-tight">Gamer<span
                        class="text-gamer-green">Zone</span></span>
            </div>

            <!-- Liens de navigation retirés pour épurer la barre -->

            <!-- Boutons d'authentification -->
            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="bg-gamer-blurple hover:bg-indigo-600 text-white px-5 py-2.5 rounded-lg font-semibold text-sm transition duration-150 shadow-md">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-gray-300 hover:text-white font-medium px-4 py-2 rounded-lg text-sm transition duration-150">
                            Connexion
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="bg-gamer-green hover:bg-green-600 text-gray-950 font-bold px-5 py-2.5 rounded-lg text-sm transition duration-150 shadow-lg shadow-gamer-green/20">
                                S'inscrire
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>
    </header>

    <!-- Section Hero -->
    <main class="flex-grow flex items-center justify-center py-20 px-6 relative z-10">
        <div class="max-w-4xl text-center flex flex-col items-center">

            <div
                class="inline-flex items-center gap-2 bg-gamer-green/10 text-gamer-green text-xs font-semibold px-4 py-1.5 rounded-full mb-8 border border-gamer-green/20 backdrop-blur-sm">
                <span class="w-2 h-2 bg-gamer-green rounded-full animate-ping"></span>
                <span>Plateforme de jeux & salons en ligne active</span>
            </div>

            <h1 class="text-4xl sm:text-6xl md:text-7xl font-black text-white leading-tight tracking-tight mb-6">
                Discute, joue et connecte-toi avec <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-gamer-green to-emerald-400">ta
                    communauté</span>
            </h1>

            <p class="text-lg md:text-xl text-gray-400 max-w-2xl mx-auto mb-10 leading-relaxed">
                GamerZone t'offre des salons textuels fluides, une gestion de serveurs sur-mesure et un espace pensé par
                et pour les passionnés de jeux vidéo.
            </p>

            <div class="flex flex-col sm:flex-row items-center gap-4 justify-center w-full sm:w-auto">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                        class="w-full sm:w-auto bg-gamer-green hover:bg-green-600 text-gray-950 font-bold text-base px-8 py-4 rounded-xl transition duration-150 shadow-xl shadow-gamer-green/25 text-center">
                        Créer mon compte gratuitement
                    </a>
                @endif
                <a href="{{ route('login') }}"
                    class="w-full sm:w-auto glass-card hover:bg-gray-800/50 text-white font-semibold text-base px-8 py-4 rounded-xl transition duration-150 text-center">
                    Se connecter
                </a>
            </div>

            <div
                class="mt-16 glass-card rounded-2xl p-6 md:p-8 w-full max-w-3xl text-left border border-white/10 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="space-y-2">
                    <h3 class="text-xl font-bold text-white flex items-center gap-2">
                        <span> Prêt à lancer ton serveur ?</span>
                    </h3>
                    <p class="text-sm text-gray-400">Rejoins l'aventure, configure tes salons et invite tes amis en
                        quelques clics.</p>
                </div>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                        class="whitespace-nowrap bg-gamer-blurple hover:bg-indigo-600 text-white font-semibold text-sm px-6 py-3 rounded-xl transition shadow-md">
                        Commencer &rarr;
                    </a>
                @endif
            </div>

        </div>
    </main>

    <!-- Pied de page -->
    <footer class="bg-[#07090E] text-gray-500 py-8 border-t border-gray-800/60 relative z-10">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-6 h-6 rounded-full">
                <span class="font-bold text-gray-300">GamerZone</span> &copy; {{ date('Y') }} — Tous droits réservés.
            </div>
        </div>
    </footer>

    <!-- Script Particules -->
    <script>
        const canvas = document.getElementById('particles-canvas');
        const ctx = canvas.getContext('2d');

        let particlesArray;

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 2 + 1;
                this.speedX = (Math.random() - 0.5) * 0.6;
                this.speedY = (Math.random() - 0.5) * 0.6;
                this.color = Math.random() > 0.5 ? 'rgba(34, 197, 94, 0.5)' : 'rgba(99, 102, 241, 0.5)';
            }
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                if (this.x > canvas.width) this.x = 0;
                else if (this.x < 0) this.x = canvas.width;
                if (this.y > canvas.height) this.y = 0;
                else if (this.y < 0) this.y = canvas.height;
            }
            draw() {
                ctx.fillStyle = this.color;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        function initParticles() {
            particlesArray = [];
            let numberOfParticles = (canvas.width * canvas.height) / 15000;
            for (let i = 0; i < numberOfParticles; i++) {
                particlesArray.push(new Particle());
            }
        }

        function animateParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            for (let i = 0; i < particlesArray.length; i++) {
                particlesArray[i].update();
                particlesArray[i].draw();

                for (let j = i; j < particlesArray.length; j++) {
                    let dx = particlesArray[i].x - particlesArray[j].x;
                    let dy = particlesArray[i].y - particlesArray[j].y;
                    let distance = Math.sqrt(dx * dx + dy * dy);

                    if (distance < 110) {
                        ctx.strokeStyle = `rgba(99, 102, 241, ${0.15 - distance / 700})`;
                        ctx.lineWidth = 0.5;
                        ctx.beginPath();
                        ctx.moveTo(particlesArray[i].x, particlesArray[i].y);
                        ctx.lineTo(particlesArray[j].x, particlesArray[j].y);
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(animateParticles);
        }

        initParticles();
        animateParticles();
    </script>
</body>

</html>