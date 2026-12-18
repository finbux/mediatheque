<?php
$modification = $idModif !== null;
$action = $modification ? '/admin/documents/' . $idModif . '/modifier' : '/admin/documents/nouveau';
$types = [
    'livre'           => 'Livre',
    'livre_numerique' => 'Livre numérique',
    'dvd'             => 'DVD',
    'magazine'        => 'Magazine',
];
$champ = 'mt-1.5 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-cote focus:outline-2 focus:outline-cote';
?>
<div class="max-w-xl">

    <a href="/admin/documents"
       class="text-sm text-cote underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
        Retour aux documents
    </a>

    <h1 class="mt-4 text-3xl font-semibold tracking-tight text-encre">
        <?= $modification ? 'Modifier un document' : 'Ajouter un document' ?>
    </h1>
    <p class="mt-1 text-sm text-slate-600">
        <?= $modification
            ? 'Le type et la référence ne peuvent pas être modifiés.'
            : 'Choisissez le type de document : les champs à remplir s\'adaptent.' ?>
    </p>

    <?php if (!empty($erreur)): ?>
        <div role="alert" class="mt-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <?= htmlspecialchars($erreur) ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= $action ?>" id="form-document"
          class="mt-6 rounded-lg border border-slate-200 bg-white p-6">

        <?php if ($modification): ?>
            <!-- Le type est fixé : il pilote seulement les champs affichés -->
            <input type="hidden" id="type" name="type" value="<?= htmlspecialchars($valeurs['type']) ?>">
            <p class="text-sm text-slate-600">
                Type : <span class="font-medium text-slate-800"><?= htmlspecialchars($types[$valeurs['type']] ?? '') ?></span>
            </p>
        <?php else: ?>
            <div>
                <label for="type" class="block text-sm font-medium text-slate-700">Type de document</label>
                <select id="type" name="type" required autofocus class="<?= $champ ?>">
                    <option value="" <?= $valeurs['type'] === '' ? 'selected' : '' ?> disabled>Choisir un type</option>
                    <?php foreach ($types as $valeur => $libelle): ?>
                        <option value="<?= $valeur ?>" <?= $valeurs['type'] === $valeur ? 'selected' : '' ?>>
                            <?= htmlspecialchars($libelle) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <div class="mt-5">
            <label for="titre" class="block text-sm font-medium text-slate-700">Titre</label>
            <input type="text" id="titre" name="titre" required maxlength="255" <?= $modification ? 'autofocus' : '' ?>
                   value="<?= htmlspecialchars($valeurs['titre']) ?>"
                   class="<?= $champ ?>">
        </div>

        <!-- Les groupes ci-dessous sont masqués par le script selon le type choisi (data-types) -->
        <div class="mt-5" data-types="livre livre_numerique dvd">
            <label for="createur" class="block text-sm font-medium text-slate-700">
                <span data-libelle-createur>Auteur ou réalisateur</span>
            </label>
            <input type="text" id="createur" name="createur" maxlength="255"
                   value="<?= htmlspecialchars($valeurs['createur']) ?>"
                   class="<?= $champ ?>">
        </div>

        <div class="mt-5" data-types="livre livre_numerique">
            <label for="isbn" class="block text-sm font-medium text-slate-700">ISBN</label>
            <input type="text" id="isbn" name="isbn" maxlength="17" inputmode="numeric"
                   value="<?= htmlspecialchars($valeurs['isbn']) ?>"
                   aria-describedby="aide-isbn"
                   class="<?= $champ ?> font-mono">
            <p id="aide-isbn" class="mt-1.5 text-sm text-slate-600">10 ou 13 chiffres, les tirets sont acceptés.</p>
        </div>

        <div class="mt-5" data-types="dvd">
            <label for="duree_minutes" class="block text-sm font-medium text-slate-700">Durée (en minutes)</label>
            <input type="number" id="duree_minutes" name="duree_minutes" min="1" step="1" inputmode="numeric"
                   value="<?= htmlspecialchars($valeurs['duree_minutes']) ?>"
                   class="<?= $champ ?>">
        </div>

        <div class="mt-5" data-types="magazine">
            <label for="numero" class="block text-sm font-medium text-slate-700">Numéro</label>
            <input type="number" id="numero" name="numero" min="1" step="1" inputmode="numeric"
                   value="<?= htmlspecialchars($valeurs['numero']) ?>"
                   class="<?= $champ ?>">
        </div>

        <?php if (!$modification): ?>
            <p class="mt-5 text-sm text-slate-600">
                La référence est attribuée automatiquement à l'enregistrement.
            </p>
        <?php endif; ?>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <button type="submit"
                    class="inline-flex items-center rounded-md bg-encre px-5 py-3 text-sm font-medium text-white transition-colors motion-reduce:transition-none hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                <?= $modification ? 'Enregistrer les modifications' : 'Enregistrer le document' ?>
            </button>
            <a href="/admin/documents"
               class="inline-flex items-center rounded-md border border-slate-300 bg-white px-5 py-3 text-sm font-medium text-slate-700 transition-colors motion-reduce:transition-none hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cote">
                Annuler
            </a>
        </div>

    </form>
</div>

<script>
    // Affiche seulement les champs utiles au type choisi.
    // Un champ masqué est désactivé : il n'est pas envoyé avec le formulaire.
    (function () {
        var type = document.getElementById('type');
        var groupes = document.querySelectorAll('#form-document [data-types]');
        var libelle = document.querySelector('[data-libelle-createur]');

        function majFormulaire() {
            groupes.forEach(function (groupe) {
                var visible = groupe.dataset.types.split(' ').indexOf(type.value) !== -1;
                groupe.hidden = !visible;
                groupe.querySelectorAll('input').forEach(function (champ) {
                    champ.disabled = !visible;
                    champ.required = visible;
                });
            });
            libelle.textContent = type.value === 'dvd' ? 'Réalisateur' : 'Auteur';
        }

        type.addEventListener('change', majFormulaire);
        majFormulaire();
    })();
</script>
