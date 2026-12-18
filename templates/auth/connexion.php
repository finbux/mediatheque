<div class="mx-auto max-w-md">

    <h1 class="text-3xl font-semibold tracking-tight text-encre">Connexion</h1>
    <p class="mt-1 text-sm text-slate-600">Espace réservé au personnel de la médiathèque.</p>

    <?php if (!empty($erreur)): ?>
        <div role="alert" class="mt-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <?= htmlspecialchars($erreur) ?>
        </div>
    <?php endif; ?>

    <form method="post" action="/connexion" class="mt-6 rounded-lg border border-slate-200 bg-white p-6">

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Adresse e-mail</label>
            <input type="email" id="email" name="email"
                   value="<?= htmlspecialchars($email) ?>"
                   required autocomplete="username" autofocus
                   class="mt-1.5 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-cote focus:outline-2 focus:outline-cote">
        </div>

        <div class="mt-5">
            <label for="mot_de_passe" class="block text-sm font-medium text-slate-700">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe"
                   required autocomplete="current-password"
                   class="mt-1.5 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-cote focus:outline-2 focus:outline-cote">
        </div>

        <button type="submit"
                class="mt-6 inline-flex w-full items-center justify-center rounded-md bg-encre px-5 py-3 text-sm font-medium text-white transition-colors motion-reduce:transition-none hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
            Se connecter
        </button>
    </form>
</div>
