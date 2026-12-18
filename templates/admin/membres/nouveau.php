<div class="max-w-xl">

    <a href="/admin/membres"
       class="text-sm text-cote underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
        Retour aux membres
    </a>

    <h1 class="mt-4 text-3xl font-semibold tracking-tight text-encre">Ajouter un membre</h1>
    <p class="mt-1 text-sm text-slate-600">Renseignez le nom, l'adresse e-mail et le profil d'abonnement du nouveau membre.</p>

    <?php if (!empty($erreur)): ?>
        <div role="alert" class="mt-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <?= htmlspecialchars($erreur) ?>
        </div>
    <?php endif; ?>

    <form method="post" action="/admin/membres/nouveau" class="mt-6 rounded-lg border border-slate-200 bg-white p-6">

        <div>
            <label for="nom" class="block text-sm font-medium text-slate-700">Nom</label>
            <input type="text" id="nom" name="nom"
                   value="<?= htmlspecialchars($nom) ?>"
                   required maxlength="100" autocomplete="name" autofocus
                   class="mt-1.5 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-cote focus:outline-2 focus:outline-cote">
        </div>

        <div class="mt-5">
            <label for="email" class="block text-sm font-medium text-slate-700">Adresse e-mail</label>
            <input type="email" id="email" name="email"
                   value="<?= htmlspecialchars($email) ?>"
                   required maxlength="255" autocomplete="email"
                   class="mt-1.5 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-cote focus:outline-2 focus:outline-cote">
        </div>

        <fieldset class="mt-5">
            <legend class="block text-sm font-medium text-slate-700">Profil d'abonnement</legend>
            <div class="mt-2 space-y-2">
                <?php foreach ($profils as $p): ?>
                    <label class="flex cursor-pointer items-start gap-3 rounded-md border border-slate-300 px-3 py-3 text-sm has-[:checked]:border-cote has-[:checked]:bg-sky-50 has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-cote">
                        <input type="radio" name="profil" value="<?= $p->value ?>"
                               <?= $profil === $p->value ? 'checked' : '' ?> required
                               class="mt-0.5 size-4 accent-cote">
                        <span>
                            <span class="block font-medium text-encre"><?= htmlspecialchars($p->libelleComplet()) ?></span>
                            <span class="block text-slate-600">
                                <?= $p->limiteEmprunt() ?> emprunts en même temps, dont <?= $p->limiteDvd() ?> DVD
                            </span>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <p class="mt-5 text-sm text-slate-600">
            Le numéro de carte est attribué automatiquement à l'enregistrement.
        </p>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <button type="submit"
                    class="inline-flex items-center rounded-md bg-encre px-5 py-3 text-sm font-medium text-white transition-colors motion-reduce:transition-none hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                Enregistrer le membre
            </button>
            <a href="/admin/membres"
               class="inline-flex items-center rounded-md border border-slate-300 bg-white px-5 py-3 text-sm font-medium text-slate-700 transition-colors motion-reduce:transition-none hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                Annuler
            </a>
        </div>

    </form>
</div>
