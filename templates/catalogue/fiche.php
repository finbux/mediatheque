<?php
// À adapter à ton modèle (même logique que dans liste.php)
$reference  = $document::PREFIXE . '-' . str_pad((string) $document->getId(), 3, '0', STR_PAD_LEFT);
?>

<a href="/catalogue" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 transition hover:text-blue-600">
    <span aria-hidden="true">←</span> Retour au catalogue
</a>

<article class="mt-6 max-w-2xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

    <header class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 bg-slate-50 px-6 py-5">
        <div>
            <span class="inline-block rounded-md bg-slate-900 px-2.5 py-1 text-xs font-semibold uppercase tracking-wide text-white">
                <?= htmlspecialchars($document->type()) ?>
            </span>
            <h1 class="mt-3 text-2xl font-bold text-slate-900">
                <?= htmlspecialchars($document->getTitre()) ?>
            </h1>
            <p class="mt-1 text-slate-600">
                <?= htmlspecialchars($document->createur()) ?>
            </p>
        </div>

        <?php if ($document->estDisponible()): ?>
            <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800">
               Disponible
            </span>
        <?php else: ?>
            <span class="rounded-full bg-slate-200 px-3 py-1 text-sm font-medium text-slate-600">
                Indisponible
            </span>
        <?php endif; ?>
    </header>

    <dl class="grid grid-cols-1 gap-6 px-6 py-6 sm:grid-cols-3">
        <div>
            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Référence</dt>
            <dd class="mt-1 font-mono text-slate-900"><?= htmlspecialchars($reference) ?></dd>
        </div>
        <div>
            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Durée de prêt</dt>
            <dd class="mt-1 text-slate-900"><?= $document::DUREE_PRET ?> jours</dd>
        </div>
        <div>
            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Type</dt>
            <dd class="mt-1 text-slate-900"><?= htmlspecialchars($document->type()) ?></dd>
        </div>
    </dl>
</article>