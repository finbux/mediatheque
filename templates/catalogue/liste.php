<h1 class="mb-6 text-2xl font-bold">Catalogue</h1>

<table class="w-full border-collapse text-left text-sm">
    <thead class="bg-slate-900 text-white">
        <tr>
            <th class="px-4 py-2">Type</th>
            <th class="px-4 py-2">Titre</th>
            <th class="px-4 py-2">Auteur / Réalisateur</th>
            <th class="px-4 py-2">Statut</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-slate-200">
        <?php foreach ($documents as $document): ?>
            <tr>
                
                <td class="px-4 py-2"><?= htmlspecialchars($document->type()) ?></td>
               <td class="px-4 py-2">
                <a href="/catalogue/<?= $document->getId() ?>" class="text-blue-600 hover:underline">
                    <?= htmlspecialchars($document->getTitre()) ?>
                </a>
            </td>
                <td class="px-4 py-2"><?= htmlspecialchars($document->createur()) ?></td>
                <td class="px-4 py-2">
                    <?php if ($document->estDisponible()): ?>
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">Disponible</span>
                    <?php else: ?>
                        <span class="rounded-full bg-slate-200 px-3 py-1 text-xs font-medium text-slate-600">Indisponible</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<nav class="mt-6 flex items-center gap-2" aria-label="Pagination">
    <?php if ($page > 1): ?>
        <a href="/catalogue?page=<?= $page - 1 ?>" class="rounded border px-3 py-1 hover:bg-slate-100">Précédent</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $nbPages; $i++): ?>
        <?php if ($i === $page): ?>
            <span aria-current="page" class="rounded bg-slate-900 px-3 py-1 text-white"><?= $i ?></span>
        <?php else: ?>
            <a href="/catalogue?page=<?= $i ?>" class="rounded border px-3 py-1 hover:bg-slate-100"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($page < $nbPages): ?>
        <a href="/catalogue?page=<?= $page + 1 ?>" class="rounded border px-3 py-1 hover:bg-slate-100">Suivant</a>
    <?php endif; ?>
</nav>