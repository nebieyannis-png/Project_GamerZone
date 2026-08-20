<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <title>Accueil - GamerZone</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body class="bg-[#313338]
             text-[#dbdee1]
             flex
             h-screen
             font-sans
             overflow-hidden">


    @php

        /*
        |--------------------------------------------------------------------------
        | SERVEURS DE L'UTILISATEUR
        |--------------------------------------------------------------------------
        */

        $myServers = Auth::user()
            ->servers()
            ->latest()
            ->get();


        /*
        |--------------------------------------------------------------------------
        | TOUS LES SERVEURS
        |--------------------------------------------------------------------------
        */

        $allServers = \App\Models\Server::with('user')
            ->latest()
            ->get();


        /*
        |--------------------------------------------------------------------------
        | UTILISATEURS
        |--------------------------------------------------------------------------
        */

        $allUsers = \App\Models\User::latest()->get();

    @endphp



    <!-- ========================================================= -->
    <!-- BARRE DES SERVEURS -->
    <!-- ========================================================= -->

    <aside class="w-[72px]
              bg-[#1e1f22]
              flex
              flex-col
              items-center
              py-3
              gap-2
              flex-shrink-0
              justify-between">


        <div class="flex
                flex-col
                items-center
                gap-2
                w-full">


            <!-- LOGO -->

            <a href="{{ route('dashboard') }}" class="w-12
                  h-12
                  bg-[#5865f2]
                  rounded-2xl
                  flex
                  items-center
                  justify-center
                  overflow-hidden
                  hover:rounded-xl
                  transition-all" title="Accueil">

                <img src="{{ asset('images/logo.png') }}" alt="GamerZone" class="w-full
                        h-full
                        object-cover">

            </a>


            <hr class="w-8
                   border-t-2
                   border-[#35363c]
                   my-1">



            <!-- ================================================= -->
            <!-- SERVEURS DE L'UTILISATEUR -->
            <!-- ================================================= -->

            @foreach($myServers as $server)

                <a href="{{ route('servers.show', $server->id) }}" class="w-12
                          h-12
                          bg-[#313338]
                          hover:bg-[#5865f2]
                          rounded-[50%]
                          hover:rounded-2xl
                          flex
                          items-center
                          justify-center
                          transition-all
                          text-sm
                          font-bold
                          text-white
                          overflow-hidden" title="{{ $server->name }}">


                    @if($server->image)

                        <img src="{{ asset('storage/' . $server->image) }}" alt="{{ $server->name }}" class="w-full
                                        h-full
                                        object-cover">

                    @else

                        {{ strtoupper(substr($server->name, 0, 2)) }}

                    @endif

                </a>

            @endforeach



            <!-- ================================================= -->
            <!-- CRÉER UN SERVEUR -->
            <!-- ================================================= -->

            <a href="{{ route('servers.create') }}" class="w-12
                  h-12
                  bg-[#313338]
                  hover:bg-[#23a55a]
                  rounded-[50%]
                  hover:rounded-2xl
                  flex
                  items-center
                  justify-center
                  text-[#23a55a]
                  hover:text-white
                  font-bold
                  text-xl
                  transition-all" title="Créer un serveur">

                +

            </a>

        </div>



        <!-- ================================================= -->
        <!-- DÉCONNEXION -->
        <!-- ================================================= -->

        <div class="flex
                flex-col
                items-center
                w-full
                px-2">


            <form action="{{ route('logout') }}" method="POST" class="w-full">

                @csrf

                <button type="submit" class="w-full
                           h-10
                           bg-transparent
                           hover:bg-[#ed4245]/10
                           text-[#949ba4]
                           hover:text-[#ed4245]
                           rounded-md
                           flex
                           items-center
                           justify-center" title="Se déconnecter">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 013-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>

                    </svg>

                </button>

            </form>

        </div>

    </aside>



    <!-- ========================================================= -->
    <!-- CONTENU PRINCIPAL -->
    <!-- ========================================================= -->

    <main class="flex-1
             p-6
             overflow-y-auto
             flex
             flex-col
             gap-6">



        <!-- ===================================================== -->
        <!-- MESSAGES -->
        <!-- ===================================================== -->

        @if(session('success'))

            <div class="bg-[#23a55a]
                        text-white
                        px-4
                        py-3
                        rounded-lg">

                {{ session('success') }}

            </div>

        @endif


        @if(session('error'))

            <div class="bg-[#ed4245]
                        text-white
                        px-4
                        py-3
                        rounded-lg">

                {{ session('error') }}

            </div>

        @endif


        @if(session('info'))

            <div class="bg-[#5865f2]
                        text-white
                        px-4
                        py-3
                        rounded-lg">

                {{ session('info') }}

            </div>

        @endif



        <!-- ===================================================== -->
        <!-- BIENVENUE -->
        <!-- ===================================================== -->

        <section class="bg-[#2b2d31]
                    p-8
                    rounded-lg
                    w-full
                    text-center
                    shadow-xl
                    border
                    border-[#1f2023]">


            <h1 class="text-3xl
                   font-bold
                   text-white
                   mb-2">

                Bienvenue,
                {{ Auth::user()->name }} !

            </h1>


            <p class="text-[#949ba4]
                  text-base
                  mb-6">

                Sélectionne un serveur dans la barre de gauche
                ou découvre les communautés GamerZone.

            </p>


            <a href="{{ route('servers.create') }}" class="inline-block
                  bg-[#5865f2]
                  hover:bg-[#4752c4]
                  text-white
                  px-7
                  py-3
                  rounded
                  transition">

                Créer un serveur

            </a>

        </section>



        <!-- ===================================================== -->
        <!-- DÉCOUVRIR LES SERVEURS -->
        <!-- ===================================================== -->

        <section class="bg-[#2b2d31]
                    p-6
                    rounded-lg
                    w-full
                    shadow-xl
                    border
                    border-[#1f2023]">


            <div class="flex
                    items-center
                    justify-between
                    mb-6">


                <div>

                    <h2 class="text-2xl
                           font-bold
                           text-white">

                        Découvrir les serveurs

                    </h2>


                    <p class="text-[#949ba4]
                          text-sm
                          mt-1">

                        Rejoins les communautés créées
                        par d'autres utilisateurs ou administrateurs.

                    </p>

                </div>


                <div class="bg-[#1e1f22]
                        px-3
                        py-2
                        rounded-lg
                        text-sm
                        text-[#949ba4]">

                    {{ $allServers->count() }} serveur(s)

                </div>

            </div>



            @if($allServers->count() > 0)


                <div class="grid
                            grid-cols-1
                            md:grid-cols-2
                            lg:grid-cols-3
                            gap-4">


                    @foreach($allServers as $server)


                        @php

                            $isMember = $myServers
                                ->contains('id', $server->id);

                        @endphp



                        <!-- SERVEUR -->

                        <div class="bg-[#1e1f22]
                                        rounded-xl
                                        p-4
                                        border
                                        border-[#35363c]
                                        hover:border-[#5865f2]
                                        transition">


                            <!-- IMAGE + NOM -->

                            <div class="flex
                                            items-center
                                            gap-3
                                            mb-4">


                                <div class="w-14
                                                h-14
                                                rounded-xl
                                                bg-[#5865f2]
                                                flex
                                                items-center
                                                justify-center
                                                overflow-hidden
                                                flex-shrink-0
                                                text-white
                                                font-bold">


                                    @if($server->image)

                                        <img src="{{ asset('storage/' . $server->image) }}" alt="{{ $server->name }}" class="w-full
                                                            h-full
                                                            object-cover">

                                    @else

                                        {{ strtoupper(substr($server->name, 0, 2)) }}

                                    @endif

                                </div>


                                <div class="min-w-0">

                                    <h3 class="text-white
                                                   font-bold
                                                   text-lg
                                                   truncate">

                                        {{ $server->name }}

                                    </h3>


                                    <p class="text-[#949ba4]
                                                  text-sm
                                                  truncate">

                                        Créé par :

                                        {{ $server->user->name ?? 'Utilisateur' }}

                                    </p>

                                </div>

                            </div>



                            <!-- DESCRIPTION -->

                            <div class="text-[#949ba4]
                                            text-xs
                                            mb-4">

                                Communauté GamerZone

                            </div>



                            <!-- ACTION -->

                            @if($isMember)


                                <a href="{{ route('servers.show', $server->id) }}" class="block
                                                  w-full
                                                  text-center
                                                  bg-[#3f4147]
                                                  hover:bg-[#4f5158]
                                                  text-white
                                                  py-2.5
                                                  rounded-lg
                                                  font-medium
                                                  transition">

                                    Ouvrir le serveur

                                </a>


                            @else


                                <form action="{{ route('servers.join', $server->id) }}" method="POST">

                                    @csrf

                                    <button type="submit" class="w-full
                                                           bg-[#5865f2]
                                                           hover:bg-[#4752c4]
                                                           text-white
                                                           py-2.5
                                                           rounded-lg
                                                           font-medium
                                                           transition">

                                        Rejoindre

                                    </button>

                                </form>


                            @endif

                        </div>

                    @endforeach

                </div>


            @else


                <div class="bg-[#1e1f22]
                            rounded-lg
                            p-10
                            text-center">

                    <div class="text-4xl mb-3">
                        🎮
                    </div>

                    <p class="text-white
                              font-semibold">

                        Aucun serveur disponible

                    </p>

                    <p class="text-[#949ba4]
                              text-sm
                              mt-1">

                        Crée le premier serveur GamerZone.

                    </p>

                </div>


            @endif

        </section>



        <!-- ===================================================== -->
        <!-- ADMINISTRATION -->
        <!-- ===================================================== -->

        @if(Auth::user()->role === 'admin')


            <section class="bg-[#2b2d31]
                            p-6
                            rounded-lg
                            w-full
                            shadow-xl
                            border
                            border-[#1f2023]">


                <h2 class="text-2xl
                           font-bold
                           text-white
                           mb-6">

                    Panneau d'administration

                </h2>



                <!-- TABLE UTILISATEURS -->

                <div class="overflow-x-auto">


                    <table class="w-full
                                  text-left">


                        <thead>

                            <tr class="border-b
                                       border-[#3f4147]">

                                <th class="p-4
                                           text-[#949ba4]
                                           text-sm">

                                    NOM

                                </th>


                                <th class="p-4
                                           text-[#949ba4]
                                           text-sm">

                                    EMAIL

                                </th>


                                <th class="p-4
                                           text-[#949ba4]
                                           text-sm">

                                    RÔLE

                                </th>


                                <th class="p-4
                                           text-[#949ba4]
                                           text-sm">

                                    ACTION

                                </th>

                            </tr>

                        </thead>



                        <tbody>


                            @foreach($allUsers as $user)


                                <tr class="border-b
                                               border-[#3f4147]/50
                                               hover:bg-[#35373c]/30">


                                    <!-- NOM -->

                                    <td class="p-4
                                                   text-white
                                                   font-semibold">

                                        {{ $user->name }}

                                    </td>


                                    <!-- EMAIL -->

                                    <td class="p-4
                                                   text-[#949ba4]">

                                        {{ $user->email }}

                                    </td>


                                    <!-- ROLE -->

                                    <td class="p-4">


                                        @if($user->role === 'admin')

                                            <span class="bg-red-500/20
                                                                 text-red-400
                                                                 px-3
                                                                 py-2
                                                                 rounded-lg
                                                                 text-sm
                                                                 font-bold">

                                                admin

                                            </span>

                                        @elseif($user->role === 'creator')

                                            <span class="bg-purple-500/20
                                                                 text-purple-400
                                                                 px-3
                                                                 py-2
                                                                 rounded-lg
                                                                 text-sm
                                                                 font-bold">

                                                creator

                                            </span>

                                        @else

                                            <span class="bg-blue-500/20
                                                                 text-blue-400
                                                                 px-3
                                                                 py-2
                                                                 rounded-lg
                                                                 text-sm
                                                                 font-bold">

                                                member

                                            </span>

                                        @endif

                                    </td>


                                    <!-- ACTION -->

                                    <td class="p-4">


                                        @if($user->id !== Auth::id())


                                            <form action="{{ route('admin.users.updateRole', $user->id) }}" method="POST" class="flex
                                                                 items-center
                                                                 gap-2">

                                                @csrf

                                                @method('PATCH')


                                                <select name="role" class="bg-[#1e1f22]
                                                                       border
                                                                       border-[#3f4147]
                                                                       text-white
                                                                       rounded-lg
                                                                       px-3
                                                                       py-2
                                                                       outline-none">

                                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>

                                                        Admin

                                                    </option>


                                                    <option value="creator" {{ $user->role === 'creator' ? 'selected' : '' }}>

                                                        Creator

                                                    </option>


                                                    <option value="member" {{ $user->role === 'member' ? 'selected' : '' }}>

                                                        Member

                                                    </option>

                                                </select>


                                                <button type="submit" class="bg-[#5865f2]
                                                                       hover:bg-[#4752c4]
                                                                       text-white
                                                                       px-4
                                                                       py-2
                                                                       rounded-lg
                                                                       font-medium">

                                                    OK

                                                </button>

                                            </form>


                                        @else


                                            <span class="text-[#949ba4]
                                                                 text-sm">

                                                Vous

                                            </span>


                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </section>



            <!-- ================================================= -->
            <!-- SERVEURS ADMIN -->
            <!-- ================================================= -->

            <section class="bg-[#2b2d31]
                            p-6
                            rounded-lg
                            w-full
                            shadow-xl
                            border
                            border-[#1f2023]">


                <div class="flex
                            justify-between
                            items-center
                            mb-6">


                    <h2 class="text-2xl
                               font-bold
                               text-white">

                        Serveurs créés

                    </h2>


                    <span class="bg-[#5865f2]
                                 text-white
                                 px-3
                                 py-1.5
                                 rounded-lg
                                 text-sm">

                        {{ $allServers->count() }}

                    </span>

                </div>



                @foreach($allServers as $server)


                    <div class="flex
                                    items-center
                                    justify-between
                                    bg-[#1e1f22]
                                    p-4
                                    rounded-lg
                                    mb-3">


                        <div class="flex
                                        items-center
                                        gap-3">


                            <div class="w-12
                                            h-12
                                            rounded-xl
                                            bg-[#5865f2]
                                            flex
                                            items-center
                                            justify-center
                                            text-white
                                            font-bold
                                            overflow-hidden">


                                @if($server->image)

                                    <img src="{{ asset('storage/' . $server->image) }}" class="w-full
                                                        h-full
                                                        object-cover">

                                @else

                                    {{ strtoupper(substr($server->name, 0, 2)) }}

                                @endif

                            </div>


                            <div>

                                <p class="text-white
                                              font-semibold">

                                    {{ $server->name }}

                                </p>


                                <p class="text-[#949ba4]
                                              text-sm">

                                    Créé par
                                    {{ $server->user->name ?? 'Utilisateur' }}

                                </p>

                            </div>

                        </div>



                        <div class="flex
                                        gap-2">


                            <a href="{{ route('servers.show', $server->id) }}" class="bg-[#5865f2]
                                          hover:bg-[#4752c4]
                                          text-white
                                          px-4
                                          py-2
                                          rounded-lg
                                          text-sm">

                                Ouvrir

                            </a>


                            @if(Route::has('admin.servers.delete'))

                                <form action="{{ route('admin.servers.delete', $server->id) }}" method="POST"
                                    onsubmit="return confirm('Supprimer ce serveur ?');">

                                    @csrf

                                    @method('DELETE')

                                    <button type="submit" class="bg-[#ed4245]
                                                           hover:bg-[#c03537]
                                                           text-white
                                                           px-4
                                                           py-2
                                                           rounded-lg
                                                           text-sm">

                                        Supprimer

                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                @endforeach

            </section>


        @endif


    </main>

</body>

</html>