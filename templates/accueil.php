<section class="grid gap-10 lg:grid-cols-5 lg:items-center">

    <div class="lg:col-span-3">
        <h1 class="max-w-xl text-4xl font-semibold leading-tight tracking-tight text-encre sm:text-5xl">
            Livres, DVD et magazines à emprunter
        </h1>
        <p class="mt-5 max-w-lg text-lg leading-relaxed text-slate-600">
            Parcourez le catalogue de la médiathèque, repérez un document par sa cote
            et vérifiez en un coup d'œil s'il est disponible.
        </p>
        <div class="mt-8">
            <a href="/catalogue"
               class="inline-flex items-center rounded-md bg-encre px-5 py-3 text-sm font-medium text-white transition-colors motion-reduce:transition-none hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                Voir le catalogue
            </a>
        </div>
    </div>


</section>

<?php if (!empty($stats)): ?>
    <!-- Résumé réservé au personnel connecté : $stats vaut null pour un visiteur -->
    <section class="mt-14" aria-labelledby="titre-resume">
        <h2 id="titre-resume" class="text-lg font-semibold text-encre">En ce moment à la médiathèque</h2>

        <dl class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

            <a href="/admin/documents"
               class="block rounded-lg border border-slate-200 bg-white p-5 transition-colors motion-reduce:transition-none hover:border-cote focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                <dt class="text-sm text-slate-600">Documents</dt>
                <dd class="mt-1 text-3xl font-semibold tabular-nums text-encre"><?= (int) $stats['documents'] ?></dd>
            </a>

            <a href="/admin/membres"
               class="block rounded-lg border border-slate-200 bg-white p-5 transition-colors motion-reduce:transition-none hover:border-cote focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                <dt class="text-sm text-slate-600">Membres</dt>
                <dd class="mt-1 text-3xl font-semibold tabular-nums text-encre"><?= (int) $stats['membres'] ?></dd>
            </a>

            <!-- Les réservations ne sont pas encore gérées : pas de chiffre inventé -->
            <div class="rounded-lg border border-dashed border-slate-300 bg-white p-5">
                <dt class="text-sm text-slate-600">Réservations</dt>
                <dd class="mt-1 text-3xl font-semibold text-slate-400">
                    <span aria-hidden="true">–</span><span class="sr-only">non disponible</span>
                </dd>
                <p class="mt-1 text-xs text-slate-500">Fonction à venir</p>
            </div>

            <?php $retards = (int) $stats['retards']; ?>
            <a href="/admin/retards"
               class="block rounded-lg border bg-white p-5 transition-colors motion-reduce:transition-none hover:border-cote focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote <?= $retards > 0 ? 'border-red-200' : 'border-slate-200' ?>">
                <dt class="text-sm text-slate-600">Emprunts en retard</dt>
                <dd class="mt-1 text-3xl font-semibold tabular-nums <?= $retards > 0 ? 'text-red-700' : 'text-encre' ?>"><?= $retards ?></dd>
            </a>

        </dl>
    </section>
<?php endif; ?>
