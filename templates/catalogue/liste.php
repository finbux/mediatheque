<div class="flex flex-wrap items-end justify-between gap-2">
    <div>
        <h1 class="text-3xl font-semibold tracking-tight text-encre">Catalogue</h1>
        <p class="mt-1 text-sm text-slate-600">Page <?= $page ?> sur <?= $nbPages ?></p>
    </div>
</div>

<div class="mt-6 overflow-x-auto rounded-lg border border-slate-200 bg-white">
    <table class="w-full text-left text-sm">
        <caption class="sr-only">Liste des documents de la médiathèque</caption>
        <thead class="border-b border-slate-200 bg-slate-50 text-slate-600">
            <tr>
                <th scope="col" class="px-4 py-3 font-medium">Cote</th>
                <th scope="col" class="px-4 py-3 font-medium">Titre</th>
                <th scope="col" class="hidden px-4 py-3 font-medium md:table-cell">Type</th>
                <th scope="col" class="hidden px-4 py-3 font-medium md:table-cell">Auteur / Réalisateur</th>
                <th scope="col" class="px-4 py-3 font-medium">Statut</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">

            <?php if ($documents === []): ?>
                <tr>
                    <td colspan="5" class="px-4 py-10 text-center text-slate-600">
                        Aucun document dans le catalogue pour le moment.
                    </td>
                </tr>
            <?php endif; ?>

            <?php foreach ($documents as $document): ?>
                <tr class="transition-colors motion-reduce:transition-none hover:bg-slate-50">
                    <td class="whitespace-nowrap px-4 py-3 font-mono text-cote">
                        <?= htmlspecialchars($document->getReference()) ?>
                    </td>

                    <td class="px-4 py-3">
                        <a href="/catalogue/<?= $document->getId() ?>"
                           class="font-medium text-encre underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                            <?= htmlspecialchars($document->getTitre()) ?>
                        </a>
                        <!-- Sur mobile, l'auteur passe sous le titre -->
                        <span class="block text-slate-600 md:hidden">
                            <?= htmlspecialchars($document->createur()) ?>
                        </span>
                    </td>

                    <td class="hidden px-4 py-3 text-slate-600 md:table-cell">
                        <?= htmlspecialchars($document->type()) ?>
                    </td>
                    <td class="hidden px-4 py-3 text-slate-600 md:table-cell">
                        <?= htmlspecialchars($document->createur()) ?>
                    </td>

                    <td class="whitespace-nowrap px-4 py-3">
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
                    </td>
                </tr>
            <?php endforeach; ?>

        </tbody>
    </table>
</div>

<?php if ($nbPages > 1): ?>
    <nav class="mt-6 flex flex-wrap items-center gap-2 text-sm" aria-label="Pagination">
        <?php
        $lien = 'inline-flex min-w-9 items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-slate-700 transition-colors motion-reduce:transition-none hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote';
        ?>

        <?php if ($page > 1): ?>
            <a href="/catalogue?page=<?= $page - 1 ?>" class="<?= $lien ?>">Précédent</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $nbPages; $i++): ?>
            <?php if ($i === $page): ?>
                <span aria-current="page"
                      class="inline-flex min-w-9 items-center justify-center rounded-md bg-encre px-3 py-1.5 font-medium text-white">
                    <?= $i ?>
                </span>
            <?php else: ?>
                <a href="/catalogue?page=<?= $i ?>" class="<?= $lien ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $nbPages): ?>
            <a href="/catalogue?page=<?= $page + 1 ?>" class="<?= $lien ?>">Suivant</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
