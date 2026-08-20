<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>
        Créer un salon - {{ $server->name }}
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>


<body class="bg-[#313338] text-[#dbdee1]
    flex h-screen overflow-hidden font-sans">


    <!-- ========================= -->
    <!-- BARRE DES SERVEURS -->
    <!-- ========================= -->

    <aside class="w-[72px] bg-[#1e1f22]
        flex flex-col items-center
        py-3 gap-2 flex-shrink-0">

        <!-- Accueil -->

        <a href="{{ route('dashboard') }}" class="w-12 h-12
            bg-[#5865f2]
            rounded-2xl
            flex items-center justify-center
            text-white transition-all
            shadow-md overflow-hidden
            hover:rounded-xl" title="Accueil">

            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-cover">

        </a>


        <hr class="w-8 border-t-2
            border-[#35363c] my-1">


        <!-- Serveurs -->

        @foreach(Auth::user()->servers as $s)

            <a href="{{ route('servers.show', $s->id) }}" class="w-12 h-12
                    {{ $s->id == $server->id
            ? 'bg-[#5865f2] rounded-2xl'
            : 'bg-[#313338] hover:bg-[#5865f2] hover:rounded-2xl rounded-[50%]'
                    }}
                    flex items-center justify-center
                    font-bold text-sm
                    text-[#dbdee1]
                    hover:text-white
                    transition-all overflow-hidden" title="{{ $s->name }}">

                @if($s->image)

                    <img src="{{ asset('storage/' . $s->image) }}" alt="{{ $s->name }}" class="w-full h-full object-cover">

                @else

                    {{ strtoupper(substr($s->name, 0, 2)) }}

                @endif

            </a>

        @endforeach

    </aside>


    <!-- ========================= -->
    <!-- FORMULAIRE -->
    <!-- ========================= -->

    <main class="flex-1 bg-[#313338]
        flex flex-col items-center
        justify-center p-6">


        <div class="bg-[#2b2d31]
            p-8 rounded-lg
            w-full max-w-md
            shadow-2xl
            border border-[#1f2023]">


            <h1 class="text-2xl font-bold
                mb-2 text-white">

                Créer un salon textuel

            </h1>


            <p class="text-[#949ba4]
                text-sm mb-6">

                Dans le serveur :

                <span class="text-white font-semibold">

                    {{ $server->name }}

                </span>

            </p>


            <!-- ========================= -->
            <!-- ERREURS -->
            <!-- ========================= -->

            @if ($errors->any())

                <div class="bg-red-500/20
                        border border-red-500
                        text-red-500
                        p-3 rounded mb-4
                        text-sm">

                    <ul class="list-disc list-inside">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <!-- ========================= -->
            <!-- MESSAGE SUCCÈS -->
            <!-- ========================= -->

            @if(session('success'))

                <div class="bg-green-500/20
                        border border-green-500
                        text-green-400
                        p-3 rounded mb-4
                        text-sm">

                    {{ session('success') }}

                </div>

            @endif


            <!-- ========================= -->
            <!-- FORMULAIRE -->
            <!-- ========================= -->

            <form action="{{ route('salons.store', $server->id) }}" method="POST">

                @csrf


                <div class="mb-4">

                    <label class="block
                        text-xs font-bold
                        uppercase
                        text-[#949ba4]
                        mb-2">

                        Nom du salon

                    </label>


                    <div class="flex items-center
                        bg-[#1e1f22]
                        rounded px-3 py-1">


                        <span class="text-[#949ba4]
                            text-lg mr-2">

                            #

                        </span>


                        <!-- IMPORTANT :
                             nom_salon et non name -->

                        <input type="text" name="nom_salon" required maxlength="255" placeholder="nouveau-salon" class="w-full
                            bg-transparent
                            border-none
                            text-white
                            focus:outline-none
                            focus:ring-0
                            py-2 text-sm">

                    </div>

                </div>


                <!-- ========================= -->
                <!-- BOUTONS -->
                <!-- ========================= -->

                <div class="flex items-center
                    justify-between mt-6">


                    <a href="{{ route('servers.show', $server->id) }}" class="text-white
                        text-sm hover:underline">

                        Annuler

                    </a>


                    <button type="submit" class="bg-[#5865f2]
                        hover:bg-[#4752c4]
                        text-white font-medium
                        px-6 py-2.5
                        rounded transition">

                        Créer le salon

                    </button>

                </div>

            </form>

        </div>

    </main>

</body>

</html>