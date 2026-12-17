<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <a href="/admin"
           class="text-sm text-cote underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
            Retour à l'administration
        </a>
        <h1 class="mt-4 text-3xl font-semibold tracking-tight text-encre">Documents</h1>
        <p class="mt-1 text-sm text-slate-600">
            <?= count($documents) ?> <?= count($documents) > 1 ? 'documents au catalogue' : 'document au catalogue' ?>
        </p>
    </div>

    <a href="/admin/documents/nouveau"
       class="inline-flex items-center rounded-md bg-encre px-5 py-3 text-sm font-medium text-white transition-colors motion-reduce:transition-none hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
        Ajouter un document
    </a>
</div>

<?php if ($flash !== null): ?>
    <div role="status" class="mt-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        Le document <span class="font-medium"><?= htmlspecialchars((string) $flash['titre']) ?></span>
        <?= match ($flash['action']) {
            'ajoute'   => 'a été enregistré. Sa référence est <span class="font-mono font-medium">' . htmlspecialchars((string) $flash['reference']) . '</span>.',
            'modifie'  => 'a été modifié.',
            'supprime' => 'a été supprimé.',
            default    => '',
        } ?>
    </div>
<?php endif; ?>

<div class="mt-6 overflow-x-auto rounded-lg border border-slate-200 bg-white">
    <table class="w-full text-left text-sm">
        <caption class="sr-only">Liste des documents de la médiathèque</caption>
        <thead class="border-b border-slate-200 bg-slate-50 text-slate-600">
            <tr>
                <th scope="col" class="hidden px-4 py-3 font-medium md:table-cell">Référence</th>
                <th scope="col" class="px-4 py-3 font-medium">Titre</th>
                <th scope="col" class="hidden px-4 py-3 font-medium md:table-cell">Type</th>
                <th scope="col" class="hidden px-4 py-3 font-medium md:table-cell">Auteur / Réalisateur</th>
                <th scope="col" class="px-4 py-3 font-medium">Statut</th>
                <th scope="col" class="hidden px-4 py-3 text-right font-medium md:table-cell">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php
            $btnModifier  = 'inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors motion-reduce:transition-none hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote';
            $btnSupprimer = 'inline-flex items-center rounded-md border border-red-200 bg-white px-3 py-1.5 text-xs font-medium text-red-700 transition-colors motion-reduce:transition-none hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700';
            ?>

            <?php if ($documents === []): ?>
                <tr>
                    <td colspan="6" class="px-4 py-10 text-center text-slate-600">
                        Aucun document pour le moment. Ajoutez le premier avec le bouton « Ajouter un document ».
                    </td>
                </tr>
            <?php endif; ?>

            <?php foreach ($documents as $document): ?>
                <?php $nouveau = $flash !== null && ($flash['id'] ?? null) === $document->getId(); ?>
                <tr class="transition-colors motion-reduce:transition-none hover:bg-slate-50 <?= $nouveau ? 'bg-emerald-50/60' : '' ?>">
                    <td class="hidden whitespace-nowrap px-4 py-3 font-mono text-cote md:table-cell">
                        <?= htmlspecialchars($document->getReference()) ?>
                    </td>

                    <td class="px-4 py-3">
                        <!-- Sur mobile, la référence passe au-dessus du titre -->
                        <span class="block font-mono text-xs text-cote md:hidden"><?= htmlspecialchars($document->getReference()) ?></span>
                        <a href="/catalogue/<?= $document->getId() ?>"
                           class="font-medium text-encre underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                            <?= htmlspecialchars($document->getTitre()) ?>
                        </a>
                        <!-- Sur mobile, le type et l'auteur passent sous le titre -->
                        <span class="block text-slate-600 md:hidden">
                            <?= htmlspecialchars($document->type()) ?> - <?= htmlspecialchars($document->createur()) ?>
                        </span>
                        <!-- Sur mobile, les actions passent sous le titre -->
                        <span class="mt-2 flex gap-2 md:hidden">
                            <a href="/admin/documents/<?= $document->getId() ?>/modifier" class="<?= $btnModifier ?>"
                               aria-label="Modifier <?= htmlspecialchars($document->getTitre()) ?>">Modifier</a>
                            <a href="/admin/documents/<?= $document->getId() ?>/supprimer" class="<?= $btnSupprimer ?>"
                               aria-label="Supprimer <?= htmlspecialchars($document->getTitre()) ?>">Supprimer</a>
                        </span>
                    </td>

                    <td class="hidden px-4 py-3 text-slate-600 md:table-cell"><?= htmlspecialchars($document->type()) ?></td>
                    <td class="hidden px-4 py-3 text-slate-600 md:table-cell"><?= htmlspecialchars($document->createur()) ?></td>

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

                    <td class="hidden whitespace-nowrap px-4 py-3 text-right md:table-cell">
                        <a href="/admin/documents/<?= $document->getId() ?>/modifier" class="<?= $btnModifier ?>"
                           aria-label="Modifier <?= htmlspecialchars($document->getTitre()) ?>">Modifier</a>
                        <a href="/admin/documents/<?= $document->getId() ?>/supprimer" class="<?= $btnSupprimer ?> ml-1"
                           aria-label="Supprimer <?= htmlspecialchars($document->getTitre()) ?>">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>

        </tbody>
    </table>
</div>