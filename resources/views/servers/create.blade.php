<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>Créer un serveur - GamerZone</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="min-h-screen
             bg-[#313338]
             text-white
             flex
             items-center
             justify-center
             p-6">


    <div class="w-full max-w-lg
                bg-[#2b2d31]
                rounded-xl
                shadow-2xl
                border border-[#1f2023]
                p-8">


        <!-- TITRE -->

        <div class="text-center mb-8">

            <h1 class="text-3xl font-bold text-white">
                Créer un serveur
            </h1>

            <p class="text-[#949ba4] mt-2">
                Crée ta communauté GamerZone.
            </p>

        </div>



        <!-- ERREURS -->

        @if($errors->any())

            <div class="bg-[#ed4245]/20
                            border border-[#ed4245]
                            text-red-300
                            rounded-lg
                            p-4
                            mb-6">

                <ul class="list-disc list-inside text-sm">

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif



        <!-- FORMULAIRE -->

        <form action="{{ route('servers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">

            @csrf



            <!-- =============================== -->
            <!-- NOM -->
            <!-- =============================== -->

            <div>

                <label for="name" class="block
                              text-sm
                              font-semibold
                              text-[#dbdee1]
                              mb-2">

                    Nom du serveur

                </label>


                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Ex : GamerZone"
                    maxlength="255" required class="w-full
                           bg-[#1e1f22]
                           border border-[#3f4147]
                           rounded-lg
                           px-4 py-3
                           text-white
                           placeholder-[#72767d]
                           focus:outline-none
                           focus:border-[#5865f2]">

            </div>



            <!-- =============================== -->
            <!-- IMAGE -->
            <!-- =============================== -->

            <div>

                <label for="image" class="block
                              text-sm
                              font-semibold
                              text-[#dbdee1]
                              mb-2">

                    Image du serveur

                </label>


                <div class="bg-[#1e1f22]
                            border border-dashed
                            border-[#3f4147]
                            rounded-xl
                            p-6
                            text-center">


                    <!-- APERÇU -->

                    <div id="previewContainer" class="hidden mb-4">

                        <img id="preview" src="" alt="Aperçu" class="w-28
                                    h-28
                                    object-cover
                                    rounded-2xl
                                    mx-auto
                                    border-2
                                    border-[#5865f2]">

                    </div>



                    <!-- ICÔNE -->

                    <div id="uploadIcon" class="text-5xl mb-3">



                    </div>



                    <p class="text-white
                              font-semibold
                              mb-1">

                        Ajoute une image

                    </p>


                    <p class="text-[#949ba4]
                              text-xs
                              mb-4">

                        PNG, JPG, JPEG ou GIF
                        <br>
                        Taille maximale : 2 Mo

                    </p>



                    <!-- BOUTON -->

                    <label for="image" class="inline-block
                                  bg-[#5865f2]
                                  hover:bg-[#4752c4]
                                  text-white
                                  px-5 py-2.5
                                  rounded-lg
                                  cursor-pointer
                                  transition">

                        Choisir une image

                    </label>


                    <!-- INPUT -->

                    <input type="file" id="image" name="image"
                        accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif" class="hidden">


                    <!-- NOM DU FICHIER -->

                    <p id="fileName" class="text-[#949ba4]
                              text-xs
                              mt-3">

                        Aucune image sélectionnée

                    </p>

                </div>

            </div>



            <!-- =============================== -->
            <!-- BOUTONS -->
            <!-- =============================== -->

            <div class="flex gap-3">


                <a href="{{ route('dashboard') }}" class="flex-1
                          text-center
                          bg-[#3f4147]
                          hover:bg-[#4f5158]
                          text-white
                          py-3
                          rounded-lg
                          font-medium
                          transition">

                    Annuler

                </a>


                <button type="submit" class="flex-1
                           bg-[#5865f2]
                           hover:bg-[#4752c4]
                           text-white
                           py-3
                           rounded-lg
                           font-medium
                           transition">

                    Créer le serveur

                </button>

            </div>

        </form>

    </div>



    <!-- =============================== -->
    <!-- APERÇU DE L'IMAGE -->
    <!-- =============================== -->

    <script>

        const imageInput =
            document.getElementById('image');

        const preview =
            document.getElementById('preview');

        const previewContainer =
            document.getElementById('previewContainer');

        const uploadIcon =
            document.getElementById('uploadIcon');

        const fileName =
            document.getElementById('fileName');


        imageInput.addEventListener(
            'change',
            function () {

                const file = this.files[0];


                if (!file) {

                    previewContainer.classList.add('hidden');

                    uploadIcon.classList.remove('hidden');

                    fileName.textContent =
                        'Aucune image sélectionnée';

                    return;
                }


                fileName.textContent =
                    file.name;


                const reader =
                    new FileReader();


                reader.onload =
                    function (event) {

                        preview.src =
                            event.target.result;

                        previewContainer.classList.remove('hidden');

                        uploadIcon.classList.add('hidden');

                    };


                reader.readAsDataURL(file);

            }
        );

    </script>

</body>

</html>