<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Médiathèque - <?= htmlspecialchars($titre ?? 'Accueil') ?></title>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>
<body>
    <header>
        Médiathèque · 
        <a href="/catalogue">Catalogue</a>
    </header>

    <main>
        <?= $contenu ?>
    </main>

    <footer>Projet fil rouge DWWM</footer>

</body>
</html>