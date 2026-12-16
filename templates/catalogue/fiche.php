<a href="/catalogue" class="text-blue-600 hover:underline">← Retour au catalogue</a>

<h1 class="mt-4 mb-6 text-2xl font-bold"><?= htmlspecialchars($document->getTitre()) ?></h1>

<dl class="grid grid-cols-[max-content_1fr] gap-x-6 gap-y-2 text-sm">
    <dt class="font-semibold">Type</dt>
    <dd><?= htmlspecialchars($document->type()) ?></dd>

    <dt class="font-semibold">Auteur / Réalisateur</dt>
    <dd><?= htmlspecialchars($document->createur()) ?></dd>

    <dt class="font-semibold">Durée de prêt</dt>
    <dd><?= $document->dureePret() ?> jours</dd>

    <dt class="font-semibold">Statut</dt>
    <dd>
        <?php if ($document->estDisponible()): ?>
            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">Disponible</span>
        <?php else: ?>
            <span class="rounded-full bg-slate-200 px-3 py-1 text-xs font-medium text-slate-600">Indisponible</span>
        <?php endif; ?>
    </dd>
</dl>