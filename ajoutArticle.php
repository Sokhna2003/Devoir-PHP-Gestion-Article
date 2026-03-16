<?php
    require_once("data.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout Article | Gestion Tache</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com">
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

    <div class="flex h-screen items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            
            <div class="bg-[#1E272E] p-6 text-white flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold">Nouvel Article</h2>
                    <p class="text-xs text-gray-400">Ajouter au catalogue</p>
                </div>
                <a href="<?=WEBROOT?>?page=listeArticle" 
                   class="flex items-center gap-2 bg-[#00A8CC] hover:bg-[#0092B0] text-white px-4 py-2 rounded-xl text-sm font-bold transition-all shadow-lg active:scale-95">
                    <i class="fa-solid fa-list-ul"></i> Voir liste
                </a>
            </div>

            <form action="<?=WEBROOT?>?page=ajoutArticle" method="POST" class="p-8 space-y-5">
                
                <div>
                    <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-1 ml-1">Titre</label>
                    <input type="text" name="titre" placeholder="Nom de l'article" required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#00A8CC] focus:border-transparent outline-none transition bg-gray-50 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-1 ml-1">Catégorie</label>
                    <div class="relative">
                        <select name="categorie" required
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#00A8CC] outline-none transition bg-gray-50 text-sm appearance-none cursor-pointer">
                            <option value="" disabled selected>Sélectionner...</option>
                            <?php foreach ($_SESSION['categories'] as $categorie) : ?>
                                <option value="<?= $categorie ?>"><?= $categorie ?></option>
                            <?php endforeach ?>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-1 ml-1">Contenu</label>
                    <textarea name="contenu" rows="4" placeholder="Description courte..." required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#00A8CC] outline-none transition bg-gray-50 text-sm resize-none"></textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" name="ajout" value="add_article"
                        class="w-full bg-[#1E272E] text-[#00A8CC] py-3 rounded-xl font-black text-sm uppercase tracking-widest shadow-md hover:bg-gray-900 hover:shadow-[#00A8CC]/20 transition-all duration-300 border border-[#00A8CC]/30">
                        <i class="fa-solid fa-plus-circle mr-2"></i> Enregistrer l'article
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
