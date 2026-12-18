<div class="max-w-xl">

    <a href="/admin/documents"
       class="text-sm text-cote underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
        Retour aux documents
    </a>

    <h1 class="mt-4 text-3xl font-semibold tracking-tight text-encre">Supprimer un document</h1>

    <?php if (!empty($erreur)): ?>
        <div role="alert" class="mt-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <?= htmlspecialchars($erreur) ?>
        </div>
    <?php endif; ?>

    <div class="mt-6 rounded-lg border border-slate-200 bg-white p-6">
        <p class="text-sm text-slate-700">Vous allez supprimer définitivement ce document :</p>

        <dl class="mt-4 divide-y divide-slate-100 rounded-md border border-slate-200 text-sm">
            <div class="grid gap-1 px-4 py-3 sm:grid-cols-3 sm:gap-4">
                <dt class="text-slate-600">Référence</dt>
                <dd class="font-mono text-cote sm:col-span-2"><?= htmlspecialchars($document->getReference()) ?></dd>
            </div>
            <div class="grid gap-1 px-4 py-3 sm:grid-cols-3 sm:gap-4">
                <dt class="text-slate-600">Titre</dt>
                <dd class="font-medium text-encre sm:col-span-2"><?= htmlspecialchars($document->getTitre()) ?></dd>
            </div>
            <div class="grid gap-1 px-4 py-3 sm:grid-cols-3 sm:gap-4">
                <dt class="text-slate-600">Type</dt>
                <dd class="sm:col-span-2"><?= htmlspecialchars($document->type()) ?></dd>
            </div>
        </dl>

        <p class="mt-4 text-sm text-slate-600">Cette action ne peut pas être annulée.</p>

        <form method="post" action="/admin/documents/<?= (int) $document->getId() ?>/supprimer"
              class="mt-6 flex flex-wrap items-center gap-3">
            <button type="submit"
                    class="inline-flex items-center rounded-md bg-red-700 px-5 py-3 text-sm font-medium text-white transition-colors motion-reduce:transition-none hover:bg-red-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700">
                Supprimer le document
            </button>
            <a href="/admin/documents"
               class="inline-flex items-center rounded-md border border-slate-300 bg-white px-5 py-3 text-sm font-medium text-slate-700 transition-colors motion-reduce:transition-none hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                Annuler
            </a>
        </form>
    </div>

</div>
