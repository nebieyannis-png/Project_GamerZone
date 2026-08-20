<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>{{ $server->name }} - GamerZone</title>

    <!-- LOGO DU SITE / FAVICON -->
    <link rel="icon"
          type="image/png"
          href="{{ asset('images/logo.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>

    @vite(['resources/js/app.js'])

</head>


<body class="bg-[#313338]
             text-[#dbdee1]
             flex
             h-screen
             font-sans
             overflow-hidden">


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


        <!-- ========================= -->
        <!-- ACCUEIL -->
        <!-- ========================= -->

        <a href="{{ route('dashboard') }}"
           class="w-12
                  h-12
                  bg-[#5865f2]
                  rounded-2xl
                  flex
                  items-center
                  justify-center
                  overflow-hidden
                  hover:rounded-xl
                  transition-all"
           title="Accueil">

            <img src="{{ asset('images/logo.png') }}"
                 alt="GamerZone"
                 class="w-full
                        h-full
                        object-cover">

        </a>


        <hr class="w-8
                   border-t-2
                   border-[#35363c]
                   my-1">



        <!-- ========================= -->
        <!-- SERVEURS -->
        <!-- ========================= -->

        @foreach(Auth::user()->servers as $s)


            <a href="{{ route('servers.show', $s->id) }}"
               class="w-12
                      h-12
                      flex
                      items-center
                      justify-center
                      transition-all
                      text-sm
                      font-bold
                      text-white
                      overflow-hidden

                      {{ $s->id == $server->id
                          ? 'bg-[#5865f2] rounded-2xl'
                          : 'bg-[#313338] hover:bg-[#5865f2] rounded-[50%] hover:rounded-2xl'
                      }}"

               title="{{ $s->name }}">


                @if($s->image)

                    <img src="{{ asset('storage/' . $s->image) }}"
                         alt="{{ $s->name }}"
                         class="w-full
                                h-full
                                object-cover
                                rounded-[inherit]">

                @else

                    <!-- LOGO GAMERZONE PAR DÉFAUT -->

                    <img src="{{ asset('images/logo.png') }}"
                         alt="GamerZone"
                         class="w-full
                                h-full
                                object-cover
                                rounded-[inherit]">

                @endif


            </a>


        @endforeach



        <!-- ========================= -->
        <!-- CRÉER UN SERVEUR -->
        <!-- ========================= -->

        <a href="{{ route('servers.create') }}"
           class="w-12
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
                  transition-all"
           title="Créer un serveur">

            +

        </a>


    </div>



    <!-- ========================= -->
    <!-- DÉCONNEXION -->
    <!-- ========================= -->

    <div class="flex
                flex-col
                items-center
                w-full
                px-2">


        <form action="{{ route('logout') }}"
              method="POST"
              class="w-full">

            @csrf

            <button type="submit"
                    class="w-full
                           h-10
                           bg-transparent
                           hover:bg-[#ed4245]/10
                           text-[#949ba4]
                           hover:text-[#ed4245]
                           rounded-md
                           flex
                           items-center
                           justify-center"
                    title="Se déconnecter">


                <svg class="w-5 h-5"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 013-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                    </path>

                </svg>


            </button>

        </form>


    </div>

</aside>



<!-- ========================================================= -->
<!-- BARRE DES SALONS -->
<!-- ========================================================= -->

<aside class="w-60
              bg-[#2b2d31]
              flex
              flex-col
              flex-shrink-0
              border-r
              border-[#1f2023]">


    <!-- ========================= -->
    <!-- EN-TÊTE DU SERVEUR -->
    <!-- ========================= -->

    <div class="h-12
                border-b
                border-[#1f2023]
                px-3
                flex
                items-center
                gap-3
                font-bold
                text-white
                shadow-sm">


        <!-- LOGO DU SERVEUR -->

        <div class="w-8
                    h-8
                    rounded-lg
                    overflow-hidden
                    flex-shrink-0
                    bg-[#5865f2]">


            @if($server->image)

                <img src="{{ asset('storage/' . $server->image) }}"
                     alt="{{ $server->name }}"
                     class="w-full
                            h-full
                            object-cover">

            @else

                <img src="{{ asset('images/logo.png') }}"
                     alt="GamerZone"
                     class="w-full
                            h-full
                            object-cover">

            @endif


        </div>


        <!-- NOM DU SERVEUR -->

        <span class="truncate">

            {{ $server->name }}

        </span>


    </div>



    <!-- ========================= -->
    <!-- LISTE DES SALONS -->
    <!-- ========================= -->

    <div class="flex-1
                overflow-y-auto
                p-3
                space-y-1">


        <!-- TITRE -->

        <div class="flex
                    items-center
                    justify-between
                    text-[#949ba4]
                    px-2
                    mb-1">


            <span class="text-xs
                         font-bold
                         uppercase
                         tracking-wider">

                Salons textuels

            </span>


            <!-- CRÉER UN SALON -->

            @if($server->user_id === Auth::id()
                || Auth::user()->role === 'admin')


                <a href="{{ route('salons.create', $server->id) }}"
                   class="hover:text-white
                          font-bold
                          text-base"
                   title="Créer un salon">

                    +

                </a>


            @endif


        </div>



        <!-- ========================= -->
        <!-- SALONS -->
        <!-- ========================= -->

        @forelse($salons as $salon)


            <a href="{{ route('servers.show', [
                    'server' => $server->id,
                    'salonId' => $salon->id
                ]) }}"

               class="flex
                      items-center
                      gap-2
                      px-2
                      py-1.5
                      rounded
                      text-sm

                      {{ $currentSalon && $currentSalon->id == $salon->id
                          ? 'bg-[#35373c] text-white font-medium'
                          : 'text-[#dbdee1] hover:bg-[#35373c]/50 hover:text-white'
                      }}">


                <span class="text-lg
                             text-[#949ba4]">

                    #

                </span>


                <span class="truncate">

                    {{ $salon->nom_salon }}

                </span>


            </a>


        @empty


            <div class="text-[#949ba4]
                        text-xs
                        px-2
                        py-2">

                Aucun salon disponible.

            </div>


        @endforelse


    </div>



    <!-- ===================================================== -->
    <!-- INVITATION -->
    <!-- ===================================================== -->

    @if($server->user_id === Auth::id()
        || Auth::user()->role === 'admin')


        <div class="p-3
                    border-t
                    border-[#1f2023]
                    bg-[#232428]">


            <form action="{{ route('invitations.store', $server->id) }}"
                  method="POST">

                @csrf


                <button type="submit"
                        class="w-full
                               bg-[#5865f2]
                               hover:bg-[#4752c4]
                               text-white
                               text-xs
                               py-2
                               rounded
                               transition
                               font-medium">

                    Générer un lien

                </button>


            </form>



            @php

                $latestInvite =
                    $server->invitations()
                           ->latest()
                           ->first();

            @endphp



            @if($latestInvite)


                <div class="mt-2
                            p-1.5
                            bg-[#1e1f22]
                            rounded
                            text-xs">


                    <span class="text-[#949ba4]
                                 text-[10px]
                                 block
                                 mb-0.5">

                        Lien d'invitation :

                    </span>


                    <input type="text"
                           readonly
                           value="{{ route('invite.join', $latestInvite->code) }}"
                           class="w-full
                                  bg-transparent
                                  text-white
                                  text-[11px]
                                  focus:outline-none
                                  truncate">

                </div>


            @endif


        </div>


    @endif


</aside>



<!-- ========================================================= -->
<!-- ZONE PRINCIPALE -->
<!-- ========================================================= -->

<main class="flex-1
             flex
             flex-col
             bg-[#313338]">


    @if($currentSalon)


        <!-- ========================= -->
        <!-- EN-TÊTE DU SALON -->
        <!-- ========================= -->

        <div class="h-12
                    border-b
                    border-[#1f2023]
                    px-4
                    flex
                    items-center
                    shadow-sm">


            <span class="text-[#949ba4]
                         font-bold
                         text-lg
                         mr-2">

                #

            </span>


            <span class="text-white
                         font-semibold">

                {{ $currentSalon->nom_salon }}

            </span>


        </div>



        <!-- ========================= -->
        <!-- MESSAGES -->
        <!-- ========================= -->

        <div id="messages-container"
             class="flex-1
                    overflow-y-auto
                    p-4
                    space-y-4">


            @forelse($messages as $message)


                <div class="flex
                            items-start
                            gap-3">


                    <!-- AVATAR -->

                    <div class="w-10
                                h-10
                                rounded-full
                                bg-[#5865f2]
                                flex
                                items-center
                                justify-center
                                text-white
                                font-bold
                                flex-shrink-0">

                        {{ strtoupper(substr($message->user->name, 0, 1)) }}

                    </div>



                    <div>


                        <div class="flex
                                    items-baseline
                                    gap-2">


                            <span class="font-semibold
                                         text-white
                                         text-sm">

                                {{ $message->user->name }}

                            </span>


                            <span class="text-[10px]
                                         text-[#949ba4]">

                                {{ $message->created_at->format('d/m/Y H:i') }}

                            </span>


                        </div>


                        <p class="text-sm
                                  text-[#dbdee1]
                                  mt-0.5">

                            {{ $message->content }}

                        </p>


                    </div>


                </div>


            @empty


                <div class="flex-1
                            flex
                            items-center
                            justify-center
                            text-[#949ba4]">

                    Aucun message dans ce salon.

                </div>


            @endforelse


        </div>



        <!-- ========================= -->
        <!-- ENVOYER UN MESSAGE -->
        <!-- ========================= -->

        <div class="p-4
                    bg-[#313338]">


            <form action="{{ route('messages.store', [
                        $server->id,
                        $currentSalon->id
                    ]) }}"
                  method="POST"
                  class="bg-[#383a40]
                         rounded-lg
                         px-4
                         py-2.5
                         flex
                         items-center">

                @csrf


                <input type="text"
                       name="content"
                       placeholder="Envoyer un message dans #{{ $currentSalon->nom_salon }}"
                       class="w-full
                              bg-transparent
                              text-[#dbdee1]
                              placeholder-[#878992]
                              text-sm
                              focus:outline-none"
                       required
                       autocomplete="off">


                <button type="submit"
                        class="ml-3
                               bg-[#5865f2]
                               hover:bg-[#4752c4]
                               text-white
                               px-4
                               py-2
                               rounded-lg
                               text-sm
                               font-medium">

                    Envoyer

                </button>


            </form>


        </div>


    @else


        <!-- ========================= -->
        <!-- AUCUN SALON -->
        <!-- ========================= -->

        <div class="flex-1
                    flex
                    flex-col
                    items-center
                    justify-center
                    text-[#949ba4]">


            <!-- LOGO DU SERVEUR -->

            <div class="w-24
                        h-24
                        rounded-3xl
                        overflow-hidden
                        mb-5
                        bg-[#5865f2]">


                @if($server->image)

                    <img src="{{ asset('storage/' . $server->image) }}"
                         alt="{{ $server->name }}"
                         class="w-full
                                h-full
                                object-cover">

                @else

                    <img src="{{ asset('images/logo.png') }}"
                         alt="GamerZone"
                         class="w-full
                                h-full
                                object-cover">

                @endif


            </div>


            <h2 class="text-white
                       text-2xl
                       font-bold
                       mb-2">

                Bienvenue sur {{ $server->name }} !

            </h2>


            <p>

                Sélectionnez un salon textuel
                pour commencer à discuter.

            </p>


        </div>


    @endif


</main>



<!-- ========================================================= -->
<!-- CHAT TEMPS RÉEL -->
<!-- ========================================================= -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        const salonId =
            {{ $currentSalon->id ?? 'null' }};


        if (!salonId) {

            return;

        }


        console.log(
            'Connexion au salon :',
            salonId
        );


        if (!window.Echo) {

            console.error(
                "Echo n'est pas chargé !"
            );

            return;

        }


        window.Echo
            .channel('salon.' + salonId)
            .listen('.message.sent', (event) => {


                console.log(
                    'Nouveau message reçu :',
                    event
                );


                const container =
                    document.getElementById(
                        'messages-container'
                    );


                if (!container) {

                    return;

                }


                const message =
                    event.message;


                const messageElement =
                    document.createElement('div');


                messageElement.className =
                    'flex items-start gap-3';


                const firstLetter =
                    message.user.name
                        .charAt(0)
                        .toUpperCase();


                messageElement.innerHTML = `

                    <div class="w-10
                                h-10
                                rounded-full
                                bg-[#5865f2]
                                flex
                                items-center
                                justify-center
                                text-white
                                font-bold
                                flex-shrink-0">

                        ${firstLetter}

                    </div>


                    <div>

                        <div class="flex
                                    items-baseline
                                    gap-2">

                            <span class="font-semibold
                                         text-white
                                         text-sm">

                                ${escapeHtml(message.user.name)}

                            </span>


                            <span class="text-[10px]
                                         text-[#949ba4]">

                                ${message.created_at}

                            </span>

                        </div>


                        <p class="text-sm
                                  text-[#dbdee1]
                                  mt-0.5">

                            ${escapeHtml(message.content)}

                        </p>

                    </div>

                `;


                container.appendChild(
                    messageElement
                );


                container.scrollTop =
                    container.scrollHeight;


            });


    });



function escapeHtml(text) {

    const div =
        document.createElement('div');


    div.textContent =
        text;


    return div.innerHTML;

}

</script>


</body>

</html>