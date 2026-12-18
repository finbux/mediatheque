<div class="max-w-2xl">

    <a href="/admin/membres"
       class="text-sm text-cote underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
        Retour aux membres
    </a>

    <?php if (!empty($flash)): ?>
        <?php if ($flash['type'] === 'succes'): ?>
            <div role="status" class="mt-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php else: ?>
            <div role="alert" class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <article class="mt-4 rounded-lg border border-slate-200 bg-white">

        <header class="border-b border-slate-200 px-6 py-6">
            <p class="font-mono text-sm text-cote"><?= htmlspecialchars((string) $membre->getNumeroCarte()) ?></p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-encre">
                <?= htmlspecialchars($membre->getNom()) ?>
            </h1>
        </header>

        <dl class="divide-y divide-slate-100 text-sm">
            <div class="grid gap-1 px-6 py-4 sm:grid-cols-3 sm:gap-4">
                <dt class="text-slate-600">Adresse e-mail</dt>
                <dd class="sm:col-span-2">
                    <a href="mailto:<?= htmlspecialchars($membre->getEmail()) ?>"
                       class="text-cote underline-offset-4 hover:underline">
                        <?= htmlspecialchars($membre->getEmail()) ?>
                    </a>
                </dd>
            </div>

            <div class="grid gap-1 px-6 py-4 sm:grid-cols-3 sm:gap-4">
                <dt class="text-slate-600">Profil</dt>
                <dd class="sm:col-span-2"><?= htmlspecialchars($membre->getProfile()->libelleComplet()) ?></dd>
            </div>

            <div class="grid gap-1 px-6 py-4 sm:grid-cols-3 sm:gap-4">
                <dt class="text-slate-600">Emprunts en cours</dt>
                <dd class="sm:col-span-2">
                    <?= $membre->nombreEmprunts() ?> sur <?= $membre->getProfile()->limiteEmprunt() ?> autorisés
                </dd>
            </div>

            <div class="grid gap-1 px-6 py-4 sm:grid-cols-3 sm:gap-4">
                <dt class="text-slate-600">Dont DVD</dt>
                <dd class="sm:col-span-2">
                    <?= $membre->nombreDvd() ?> sur <?= $membre->getProfile()->limiteDvd() ?> autorisé<?= $membre->getProfile()->limiteDvd() > 1 ? 's' : '' ?>
                </dd>
            </div>

            <div class="grid gap-1 px-6 py-4 sm:grid-cols-3 sm:gap-4">
                <dt class="text-slate-600">Réservations</dt>
                <dd class="sm:col-span-2"><?= $membre->getProfile()->limiteReservations() ?> actives au maximum</dd>
            </div>
        </dl>

        <form method="post" action="/admin/membres/<?= $membre->getId() ?>/profil"
              class="flex flex-wrap items-end gap-3 border-t border-slate-200 px-6 py-4">
            <div>
                <label for="profil" class="block text-sm font-medium text-slate-700">Changer de profil</label>
                <select id="profil" name="profil"
                        class="mt-1.5 block rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-cote focus:outline-2 focus:outline-cote">
                    <?php foreach ($profils as $p): ?>
                        <option value="<?= $p->value ?>" <?= $p === $membre->getProfile() ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p->libelleComplet()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit"
                    class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition-colors motion-reduce:transition-none hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                Enregistrer le profil
            </button>
        </form>

    </article>

</div>

<section class="mt-8" aria-labelledby="titre-emprunts">
    <h2 id="titre-emprunts" class="text-xl font-semibold tracking-tight text-encre">
        Emprunts
        <span class="text-base font-normal text-slate-600">(<?= count($emprunts) ?>)</span>
    </h2>

    <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <caption class="sr-only">Emprunts de <?= htmlspecialchars($membre->getNom()) ?></caption>
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-600">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium">Document</th>
                    <th scope="col" class="hidden px-4 py-3 font-medium md:table-cell">Emprunté le</th>
                    <th scope="col" class="hidden px-4 py-3 font-medium md:table-cell">Retour prévu</th>
                    <th scope="col" class="px-4 py-3 font-medium">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">

                <?php if ($emprunts === []): ?>
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-slate-600">
                            Ce membre n'a encore emprunté aucun document.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($emprunts as $emprunt): ?>
                    <?php // Un emprunt rendu est jugé à sa date de retour, un emprunt en cours à aujourd'hui
                    $retard = $emprunt->joursDeRetard($emprunt->getDateRetour() ?? $aujourdhui); ?>
                    <tr class="transition-colors motion-reduce:transition-none hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <span class="block font-mono text-xs text-cote"><?= htmlspecialchars($emprunt->getDocument()->getReference()) ?></span>
                            <a href="/catalogue/<?= $emprunt->getDocument()->getId() ?>"
                               class="font-medium text-encre underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                                <?= htmlspecialchars($emprunt->getDocument()->getTitre()) ?>
                            </a>
                            <!-- Sur mobile, les dates passent sous le titre -->
                            <span class="block text-slate-600 md:hidden">
                                Du <?= $emprunt->getDateEmprunt()->format('d/m/Y') ?> au <?= $emprunt->getDateRetourPrevue()->format('d/m/Y') ?>
                            </span>
                        </td>

                        <td class="hidden whitespace-nowrap px-4 py-3 text-slate-600 md:table-cell">
                            <?= $emprunt->getDateEmprunt()->format('d/m/Y') ?>
                        </td>

                        <td class="hidden whitespace-nowrap px-4 py-3 text-slate-600 md:table-cell">
                            <?= $emprunt->getDateRetourPrevue()->format('d/m/Y') ?>
                        </td>

                        <td class="px-4 py-3">
                            <?php if (!$emprunt->estEnCours()): ?>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-500/20">
                                    <span class="size-1.5 rounded-full bg-slate-500" aria-hidden="true"></span>
                                    Rendu le <?= $emprunt->getDateRetour()->format('d/m/Y') ?>
                                </span>
                                <?php if ($retard > 0): ?>
                                    <span class="mt-1 block text-xs text-red-700">
                                        avec <?= $retard ?> jour<?= $retard > 1 ? 's' : '' ?> de retard
                                    </span>
                                <?php endif; ?>
                            <?php elseif ($retard > 0): ?>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-800 ring-1 ring-inset ring-red-600/20">
                                    <span class="size-1.5 rounded-full bg-red-600" aria-hidden="true"></span>
                                    En retard de <?= $retard ?> jour<?= $retard > 1 ? 's' : '' ?>
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 px-2.5 py-1 text-xs font-medium text-sky-800 ring-1 ring-inset ring-sky-600/20">
                                    <span class="size-1.5 rounded-full bg-sky-600" aria-hidden="true"></span>
                                    En cours
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            </tbody>
        </table>
    </div>
</section>
