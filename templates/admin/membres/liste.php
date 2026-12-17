<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <a href="/admin"
           class="text-sm text-cote underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
            Retour à l'administration
        </a>
        <h1 class="mt-4 text-3xl font-semibold tracking-tight text-encre">Membres</h1>
        <p class="mt-1 text-sm text-slate-600">
            <?= count($membres) ?> <?= count($membres) > 1 ? 'membres inscrits' : 'membre inscrit' ?>
        </p>
    </div>

    <a href="/admin/membres/nouveau"
       class="inline-flex items-center rounded-md bg-encre px-5 py-3 text-sm font-medium text-white transition-colors motion-reduce:transition-none hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
        Ajouter un membre
    </a>
</div>

<?php if ($inscrit !== null): ?>
    <div role="status" class="mt-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        Le membre <span class="font-medium"><?= htmlspecialchars($inscrit->getNom()) ?></span> a été enregistré.
        Son numéro de carte est
        <span class="font-mono font-medium"><?= htmlspecialchars((string) $inscrit->getNumeroCarte()) ?></span>.
    </div>
<?php endif; ?>

<div class="mt-6 overflow-x-auto rounded-lg border border-slate-200 bg-white">
    <table class="w-full text-left text-sm">
        <caption class="sr-only">Liste des membres de la médiathèque</caption>
        <thead class="border-b border-slate-200 bg-slate-50 text-slate-600">
            <tr>
                <th scope="col" class="px-4 py-3 font-medium">Numéro de carte</th>
                <th scope="col" class="px-4 py-3 font-medium">Nom</th>
                <th scope="col" class="hidden px-4 py-3 font-medium md:table-cell">Adresse e-mail</th>
                <th scope="col" class="hidden px-4 py-3 font-medium md:table-cell">Profil</th>

            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">

            <?php if ($membres === []): ?>
                <tr>
                    <td colspan="4" class="px-4 py-10 text-center text-slate-600">
                        Aucun membre pour le moment. Ajoutez le premier avec le bouton « Ajouter un membre ».
                    </td>
                </tr>
            <?php endif; ?>

            <?php foreach ($membres as $membre): ?>
                <?php $nouveau = $inscrit !== null && $inscrit->getId() === $membre->getId(); ?>
                <tr class="transition-colors motion-reduce:transition-none hover:bg-slate-50 <?= $nouveau ? 'bg-emerald-50/60' : '' ?>">
                    <td class="whitespace-nowrap px-4 py-3 font-mono text-cote">
                        <?= htmlspecialchars((string) $membre->getNumeroCarte()) ?>
                    </td>

                    <td class="px-4 py-3">
                        <a href="/admin/membres/<?= $membre->getId() ?>"
                           class="font-medium text-encre underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                            <?= htmlspecialchars($membre->getNom()) ?>
                        </a>
                        <!-- Sur mobile, l'adresse e-mail passe sous le nom -->
                        <span class="block text-slate-600 md:hidden">
                            <?= htmlspecialchars($membre->getEmail()) ?>
                        </span>
                    </td>

                    <td class="hidden px-4 py-3 text-slate-600 md:table-cell">
                        <?= htmlspecialchars($membre->getEmail()) ?>
                    </td>
                    <td class="hidden px-4 py-3 text-slate-600 md:table-cell">
                        <?= $membre->getProfile()->libelle() ?>
                    </td>
                </tr>
            <?php endforeach; ?>

        </tbody>
    </table>
</div>
