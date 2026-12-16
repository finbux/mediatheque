<a href="/catalogue"
   class="text-sm text-cote underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
    Retour au catalogue
</a>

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
