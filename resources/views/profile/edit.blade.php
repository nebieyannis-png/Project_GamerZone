<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mon Profil - GamerZone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#313338] text-[#dbdee1] flex h-screen overflow-hidden font-sans">

    <!-- 1. BARRE DES SERVEURS -->
    <aside class="w-[72px] bg-[#1e1f22] flex flex-col items-center py-3 gap-2 flex-shrink-0">
        <a href="{{ route('dashboard') }}"
            class="w-12 h-12 bg-[#5865f2] rounded-2xl flex items-center justify-center text-white transition-all shadow-md overflow-hidden hover:rounded-xl"
            title="Accueil">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-cover">
        </a>
        <hr class="w-8 border-t-2 border-[#35363c] my-1">
        @foreach(Auth::user()->servers as $s)
            <a href="{{ route('servers.show', $s->id) }}"
                class="w-12 h-12 bg-[#313338] hover:bg-[#5865f2] hover:rounded-2xl rounded-[50%] flex items-center justify-center font-bold text-sm text-[#dbdee1] hover:text-white transition-all"
                title="{{ $s->server_name }}">
                {{ strtoupper(substr($s->server_name, 0, 2)) }}
            </a>
        @endforeach
        <a href="{{ route('servers.create') }}"
            class="w-12 h-12 bg-[#5865f2] rounded-2xl flex items-center justify-center text-white font-bold text-xl transition-all shadow-md"
            title="Créer un serveur">+</a>
    </aside>

    <!-- 2. CONTENU PRINCIPAL (Profil en mode sombre) -->
    <main class="flex-1 bg-[#313338] flex flex-col overflow-y-auto p-8">
        <div class="max-w-3xl w-full mx-auto space-y-6">
            
            <!-- En-tête -->
            <div class="flex items-center justify-between border-b border-[#3f4147] pb-4">
                <h1 class="text-2xl font-bold text-white">Mon Profil</h1>
                <a href="{{ route('dashboard') }}" class="text-sm text-[#949ba4] hover:text-white underline">Retour au tableau de bord</a>
            </div>

            <!-- Bloc Informations du profil -->
            <div class="bg-[#2b2d31] p-6 rounded-lg shadow-lg border border-[#1f2023]">
                <h2 class="text-lg font-semibold text-white mb-1">Informations du profil</h2>
                <p class="text-sm text-[#949ba4] mb-4">Mettez à jour les informations de votre compte et votre adresse email.</p>

                <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('patch')

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#949ba4] mb-2">Nom</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full bg-[#1e1f22] border-none rounded p-3 text-white focus:ring-2 focus:ring-[#5865f2] outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#949ba4] mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full bg-[#1e1f22] border-none rounded p-3 text-white focus:ring-2 focus:ring-[#5865f2] outline-none">
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <button type="submit" class="bg-[#5865f2] hover:bg-[#4752c4] text-white font-medium px-6 py-2.5 rounded transition">
                            Enregistrer
                        </button>

                        @if (session('status') === 'profile-updated')
                            <p class="text-sm text-green-400">Modifications enregistrées.</p>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Bloc Mot de passe -->
            <div class="bg-[#2b2d31] p-6 rounded-lg shadow-lg border border-[#1f2023]">
                <h2 class="text-lg font-semibold text-white mb-1">Mettre à jour le mot de passe</h2>
                <p class="text-sm text-[#949ba4] mb-4">Assurez-vous que votre compte utilise un mot de passe long et aléatoire pour rester sécurisé.</p>

                <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    @method('put')

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#949ba4] mb-2">Mot de passe actuel</label>
                        <input type="password" name="current_password" required
                            class="w-full bg-[#1e1f22] border-none rounded p-3 text-white focus:ring-2 focus:ring-[#5865f2] outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#949ba4] mb-2">Nouveau mot de passe</label>
                        <input type="password" name="password" required
                            class="w-full bg-[#1e1f22] border-none rounded p-3 text-white focus:ring-2 focus:ring-[#5865f2] outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#949ba4] mb-2">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full bg-[#1e1f22] border-none rounded p-3 text-white focus:ring-2 focus:ring-[#5865f2] outline-none">
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <button type="submit" class="bg-[#5865f2] hover:bg-[#4752c4] text-white font-medium px-6 py-2.5 rounded transition">
                            Sauvegarder
                        </button>

                        @if (session('status') === 'password-updated')
                            <p class="text-sm text-green-400">Mot de passe mis à jour.</p>
                        @endif
                    </div>
                </form>
            </div>

        </div>
    </main>

</body>

</html>