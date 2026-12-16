<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur - Médiathèque</title>

    <!-- Page volontairement autonome : ni layout, ni Tailwind, ni base de données, ni .env.
         Ce qui a provoqué l'erreur ne doit pas pouvoir empêcher d'afficher cette page. -->
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #f6f7f9;
            color: #1e293b;
            font: 16px/1.6 system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        main { max-width: 34rem; padding: 2rem; }
        h1 { margin: 0 0 .75rem; font-size: 1.75rem; line-height: 1.25; color: #14213d; }
        p { margin: 0 0 1.5rem; color: #475569; }
        a {
            display: inline-block;
            padding: .7rem 1.25rem;
            border-radius: .375rem;
            background: #14213d;
            color: #fff;
            font-size: .875rem;
            font-weight: 500;
            text-decoration: none;
        }
        a:hover { background: #1e293b; }
        a:focus-visible { outline: 2px solid #1f5f8b; outline-offset: 2px; }
    </style>
</head>
<body>
    <main>
        <h1>Une erreur est survenue</h1>
        <p>
            Votre demande n'a pas pu aboutir. Réessayez dans quelques instants.
            Si le problème persiste, prévenez un bibliothécaire.
        </p>
        <a href="/">Retour à l'accueil</a>
    </main>
</body>
</html>
