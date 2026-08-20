<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GamerZone - Connexion</title>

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
                        'discord-blurple': '#5865F2',
                        'discord-dark': '#36393F',
                        'discord-darker': '#2F3136',
                        'discord-text': '#B9BBBE',
                        'discord-white': '#FFFFFF',
                        'gamer-green': '#22C55E',
                    },
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="antialiased text-discord-text font-sans bg-discord-dark flex flex-col min-h-screen">

    <!-- En-tête -->
    <header class="bg-[#202225] shadow-md sticky top-0 z-50">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="/" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo GamerZone" class="w-10 h-10 rounded-full shadow-lg border-2 border-gamer-green object-cover">
                    <span class="text-2xl font-bold text-gamer-green tracking-tight">GamerZone</span>
                </a>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('register') }}" class="bg-gamer-green hover:bg-green-600 text-white px-5 py-2.5 rounded-md font-semibold text-sm transition duration-150 shadow-md">
                    Créer un compte
                </a>
            </div>
        </nav>
    </header>

    <!-- Formulaire de connexion -->
    <main class="flex-grow flex items-center justify-center py-12 px-6">
        <div class="w-full max-w-md bg-discord-darker shadow-2xl rounded-xl border border-[#202225] p-8">
            
            <div class="flex flex-col items-center mb-6">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-16 h-16 rounded-full shadow-lg border-2 border-gamer-green object-cover mb-3">
                <h2 class="text-2xl font-bold text-discord-white">Bon retour parmi nous !</h2>
                <p class="text-sm text-discord-text mt-1">Connecte-toi pour retrouver tes serveurs.</p>
            </div>

            <!-- Messages d'erreur ou de statut -->
            @if (session('status'))
                <div class="mb-4 text-sm font-medium text-gamer-green text-center">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block font-medium text-sm text-discord-text mb-1">Adresse Email</label>
                    <input id="email" class="block w-full bg-[#202225] border border-transparent focus:border-discord-blurple focus:ring-discord-blurple text-white rounded-md shadow-sm px-4 py-3 text-sm outline-none transition" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
                    @error('email')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password avec option Oeil -->
                <div class="mb-4">
                    <label for="password" class="block font-medium text-sm text-discord-text mb-1">Mot de passe</label>
                    <div class="relative" x-data="{ showPassword: false }">
                        <input id="password" :type="showPassword ? 'text' : 'password'" class="block w-full bg-[#202225] border border-transparent focus:border-discord-blurple focus:ring-discord-blurple text-white rounded-md shadow-sm px-4 py-3 text-sm outline-none transition pr-12" name="password" required autocomplete="current-password" />
                        
                        <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-4 flex items-center text-discord-text hover:text-white focus:outline-none">
                            <!-- Œil fermé -->
                            <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                            <!-- Œil ouvert -->
                            <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between mb-6">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded bg-[#202225] border-transparent text-discord-blurple shadow-sm focus:ring-discord-blurple" name="remember">
                        <span class="ms-2 text-sm text-discord-text">Se souvenir de moi</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-discord-blurple hover:underline" href="{{ route('password.request') }}">
                            Mot de passe oublié ?
                        </a>
                    @endif
                </div>

                <!-- Bouton de Soumission -->
                <button type="submit" class="w-full bg-discord-blurple hover:bg-indigo-600 text-white font-bold py-3 px-4 rounded-md transition duration-150 shadow-lg text-center">
                    Se connecter
                </button>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#202225] text-discord-text py-6 text-center text-sm">
        &copy; {{ date('Y') }} GamerZone. Tous droits réservés.
    </footer>

</body>
</html>