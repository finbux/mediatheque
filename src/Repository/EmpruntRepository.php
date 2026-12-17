<?php
declare(strict_types=1);

namespace Mediatheque\Repository;

use DateTimeImmutable;
use Mediatheque\Model\Emprunt;
use Mediatheque\Model\Membre;

interface EmpruntRepository
{
    /**
     * Tous les emprunts non rendus, le plus ancien retour prévu en premier
     * (les retards apparaissent donc en tête).
     *
     * @return Emprunt[]
     */
    public function enCours(): array;

    /**
     * Emprunts non rendus dont le retour prévu est dépassé (strictement, RG-05),
     * l'échéance la plus ancienne en premier.
     * La date du jour est un paramètre : la requête reste testable.
     *
     * @return Emprunt[]
     */
    public function enRetard(DateTimeImmutable $aujourdhui): array;

    /** Un emprunt non rendu, ou null s'il n'existe pas ou a déjà été rendu. */
    public function trouverEnCours(int $id): ?Emprunt;

    /**
     * Tous les emprunts d'un membre : d'abord ceux en cours, puis l'historique du plus récent au plus ancien.
     *
     * @return Emprunt[]
     */
    public function parMembre(Membre $membre): array;
}