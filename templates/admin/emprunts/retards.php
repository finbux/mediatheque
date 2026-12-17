<?php
$nbRetards = count($emprunts);
$onglet = 'inline-flex items-center rounded-md px-3 py-2 text-sm transition-colors motion-reduce:transition-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote';
?>
<div>
    <a href="/admin"
       class="text-sm text-cote underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
        Retour à l'administration
    </a>
    <h1 class="mt-4 text-3xl font-semibold tracking-tight text-encre">Retards</h1>
    <p class="mt-1 text-sm text-slate-600">
        Documents non rendus dont la date de retour est dépassée, les plus anciens en premier.
    </p>
</div>

<?php if (!empty($flash)): ?>
    <?php if ($flash['type'] === 'succes'): ?>
        <div role="status" class="mt-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php else: ?>
        <div role="alert" class="mt-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<nav class="mt-6 flex gap-1" aria-label="Emprunts">
    <a href="/admin/emprunts"
       class="<?= $onglet ?> bg-white text-slate-700 ring-1 ring-inset ring-slate-300 hover:bg-slate-50">
        En cours (<?= $nbEnCours ?>)
    </a>
    <a href="/admin/retards" aria-current="page"
       class="<?= $onglet ?> bg-encre font-medium text-white">
        En retard (<?= $nbRetards ?>)
    </a>
</nav>

<div class="mt-4 overflow-x-auto rounded-lg border border-slate-200 bg-white">
    <table class="w-full text-left text-sm">
        <caption class="sr-only">Emprunts en retard, du plus ancien au plus récent</caption>
        <thead class="border-b border-slate-200 bg-slate-50 text-slate-600">
            <tr>
                <th scope="col" class="px-4 py-3 font-medium">Document</th>
                <th scope="col" class="hidden px-4 py-3 font-medium md:table-cell">Membre</th>
                <th scope="col" class="px-4 py-3 font-medium">Retour prévu</th>
                <th scope="col" class="px-4 py-3 font-medium">Retard</th>
                <th scope="col" class="hidden px-4 py-3 text-right font-medium md:table-cell">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">

            <?php if ($emprunts === []): ?>
                <tr>
                    <td colspan="5" class="px-4 py-10 text-center text-slate-600">
                        Aucun retard : tous les documents sont rendus ou dans les délais.
                    </td>
                </tr>
            <?php endif; ?>

            <?php foreach ($emprunts as $emprunt): ?>
                <?php
                $membre = $emprunt->getMembre();
                $titre = $emprunt->getDocument()->getTitre();
                $jours = $emprunt->joursDeRetard($aujourdhui);
                $formulaire = '<form method="post" action="/admin/emprunts/' . $emprunt->getId() . '/rendre">'
                    . '<input type="hidden" name="retour" value="retards">'
                    . '<button type="submit" aria-label="Rendre ' . htmlspecialchars($titre) . '"'
                    . ' class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition-colors motion-reduce:transition-none hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">'
                    . 'Rendre</button></form>';
                ?>
                <tr class="transition-colors motion-reduce:transition-none hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <span class="block font-mono text-xs text-cote"><?= htmlspecialchars($emprunt->getDocument()->getReference()) ?></span>
                        <a href="/catalogue/<?= $emprunt->getDocument()->getId() ?>"
                           class="font-medium text-encre underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                            <?= htmlspecialchars($titre) ?>
                        </a>
                        <!-- Sur mobile, le membre et le bouton passent sous le titre -->
                        <span class="block text-slate-600 md:hidden">
                            <?= htmlspecialchars($membre->getNom()) ?>
                        </span>
                        <span class="mt-2 block md:hidden"><?= $formulaire ?></span>
                    </td>

                    <td class="hidden px-4 py-3 md:table-cell">
                        <a href="/admin/membres/<?= $membre->getId() ?>"
                           class="text-encre underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                            <?= htmlspecialchars($membre->getNom()) ?>
                        </a>
                        <span class="block font-mono text-xs text-slate-600"><?= htmlspecialchars($membre->getNumeroCarte()) ?></span>
                        <a href="mailto:<?= htmlspecialchars($membre->getEmail()) ?>"
                           class="block text-xs text-cote underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                            <?= htmlspecialchars($membre->getEmail()) ?>
                        </a>
                    </td>

                    <td class="whitespace-nowrap px-4 py-3 text-slate-700">
                        <?= $emprunt->getDateRetourPrevue()->format('d/m/Y') ?>
                    </td>

                    <td class="whitespace-nowrap px-4 py-3">
                        <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-800 ring-1 ring-inset ring-red-600/20">
                            <span class="size-1.5 rounded-full bg-red-600" aria-hidden="true"></span>
                            <?= $jours ?> jour<?= $jours > 1 ? 's' : '' ?>
                        </span>
                    </td>

                    <td class="hidden whitespace-nowrap px-4 py-3 text-right md:table-cell"><?= $formulaire ?></td>
                </tr>
            <?php endforeach; ?>

        </tbody>
    </table>
</div>
