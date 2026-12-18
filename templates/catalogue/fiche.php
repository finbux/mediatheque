<a href="/catalogue"
   class="text-sm text-cote underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
    Retour au catalogue
</a>

<?php if (!empty($flash)): ?>
    <?php if ($flash['type'] === 'succes'): ?>
        <div role="status" class="mt-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php else: ?>
        <div role="alert" class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<article class="mt-4 rounded-lg border border-slate-200 bg-white">

    <header class="border-b border-slate-200 px-6 py-6">
        <p class="font-mono text-sm text-cote"><?= htmlspecialchars($document->getReference()) ?></p>
        <h1 class="mt-1 text-3xl font-semibold tracking-tight text-encre">
            <?= htmlspecialchars($document->getTitre()) ?>
        </h1>
    </header>

    <dl class="divide-y divide-slate-100 text-sm">
        <div class="grid gap-1 px-6 py-4 sm:grid-cols-3 sm:gap-4">
            <dt class="text-slate-600">Type</dt>
            <dd class="sm:col-span-2"><?= htmlspecialchars($document->type()) ?></dd>
        </div>

        <div class="grid gap-1 px-6 py-4 sm:grid-cols-3 sm:gap-4">
            <dt class="text-slate-600">Auteur / Réalisateur</dt>
            <dd class="sm:col-span-2"><?= htmlspecialchars($document->createur()) ?></dd>
        </div>

        <div class="grid gap-1 px-6 py-4 sm:grid-cols-3 sm:gap-4">
            <dt class="text-slate-600">Durée de prêt</dt>
            <dd class="sm:col-span-2"><?= $document->dureePret() ?> jours</dd>
        </div>

        <div class="grid gap-1 px-6 py-4 sm:grid-cols-3 sm:gap-4">
            <dt class="text-slate-600">Statut</dt>
            <dd class="sm:col-span-2">
                <?php if ($document->estDisponible()): ?>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-800 ring-1 ring-inset ring-emerald-600/20">
                        <span class="size-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
                        Disponible
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800 ring-1 ring-inset ring-amber-600/20">
                        <span class="size-1.5 rounded-full bg-amber-600" aria-hidden="true"></span>
                        Emprunté
                    </span>
                <?php endif; ?>
            </dd>
        </div>
    </dl>

</article>

<section class="mt-6 rounded-lg border border-slate-200 bg-white p-6" aria-labelledby="titre-emprunt">
    <h2 id="titre-emprunt" class="text-lg font-semibold text-encre">Emprunter ce document</h2>

    <?php if (!isset($_SESSION['utilisateur_id'])): ?>
        <p class="mt-2 text-sm text-slate-600">
            L'enregistrement d'un emprunt est réservé au personnel.
            <a href="/connexion"
               class="text-cote underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">Se connecter</a>
        </p>
    <?php elseif ($document->estDisponible()): ?>
        <form method="post" action="/catalogue/<?= (int) $document->getId() ?>/emprunter" class="mt-4 max-w-md">
            <label for="carte" class="block text-sm font-medium text-slate-700">Numéro de carte du membre</label>
            <input type="text" id="carte" name="carte" required maxlength="20"
                   value="<?= htmlspecialchars((string) ($flash['carte'] ?? '')) ?>"
                   autocomplete="off" spellcheck="false" placeholder="MQV-2026-00001"
                   class="mt-1.5 block w-full rounded-md border border-slate-300 px-3 py-2 font-mono text-sm focus:border-cote focus:outline-2 focus:outline-cote">

            <button type="submit"
                    class="mt-4 inline-flex items-center rounded-md bg-encre px-5 py-3 text-sm font-medium text-white transition-colors motion-reduce:transition-none hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                Emprunter
            </button>
        </form>
    <?php else: ?>
        <p class="mt-2 text-sm text-slate-600">
            Ce document est actuellement emprunté. Il pourra être emprunté de nouveau après son retour.
        </p>
    <?php endif; ?>
</section>
