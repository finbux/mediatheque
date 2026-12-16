<?php
// Chemin courant, pour repérer le lien actif dans la navigation
$chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$liens = [
    '/'          => 'Accueil',
    '/catalogue' => 'Catalogue',
];

$actif = fn(string $href): bool => $href === '/' ? $chemin === '/' : str_starts_with($chemin, $href);
?>
<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(isset($titre) ? $titre . ' - Médiathèque' : 'Médiathèque') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'IBM Plex Sans', ui-sans-serif, system-ui, sans-serif;
            --font-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, monospace;
            --color-encre: #14213d;   /* en-tête, titres, boutons */
            --color-papier: #f6f7f9;  /* fond de page */
            --color-cote: #1f5f8b;    /* accent : cotes et liens */
        }
    </style>
</head>
<body class="flex min-h-full flex-col bg-papier font-sans text-slate-800 antialiased">

    <a href="#contenu"
       class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-10 focus:rounded-md focus:bg-white focus:px-3 focus:py-2 focus:text-encre">
        Aller au contenu
    </a>

    <header class="bg-encre text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <a href="/" class="text-lg font-semibold tracking-tight focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                Médiathèque
            </a>

            <nav aria-label="Navigation principale" class="flex gap-1 text-sm">
                <?php foreach ($liens as $href => $texte): ?>
                    <a href="<?= $href ?>"
                       <?= $actif($href) ? 'aria-current="page"' : '' ?>
                       class="rounded-md px-3 py-2 transition-colors motion-reduce:transition-none hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white <?= $actif($href) ? 'bg-white/15 font-medium text-white' : 'text-white/80' ?>">
                        <?= $texte ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <main id="contenu" class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">
        <?= $contenu ?>
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-6 text-sm text-slate-500">
            Projet fil rouge DWWM
        </div>
    </footer>

</body>
</html>