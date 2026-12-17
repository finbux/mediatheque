<?php
declare(strict_types=1);

namespace Mediatheque\Service;

use DateTimeImmutable;
use LogicException;
use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Exception\LimiteDvdException;
use Mediatheque\Exception\LimiteEmpruntsException;
use Mediatheque\Factory\DocumentFactory;
use Mediatheque\Model\Document;
use Mediatheque\Model\Dvd;
use Mediatheque\Model\Emprunt;
use Mediatheque\Model\Membre;
use PDO;
use PDOException;
use Throwable;

class Bibliotheque
{
    /** @var Emprunt[] */
    private array $emprunts = [];

    public function __construct(private PDO $pdo)
    {
    }

    public function emprunter(Membre $membre, Document $document, DateTimeImmutable $le): Emprunt
    {
        // 1. Contrôles, dans l'ordre du CDC (fiche 6.1) : membre (RG-02), puis document (RG-03)
        if (!$membre->peutEmprunter()) {
            throw new LimiteEmpruntsException($membre->getProfile()->limiteEmprunt());
        }

        // RG-02 : en plus du total, les DVD ont leur propre quota
        if ($document instanceof Dvd && !$membre->peutEmprunterDvd()) {
            throw new LimiteDvdException($membre->getProfile());
        }

        if (!$document->estDisponible()) {
            throw new DocumentIndisponibleException();
        }

        // Les deux doivent exister en base pour qu'on puisse les relier
        if ($membre->getId() === null || $document->getId() === null) {
            throw new DonneesInvalidesException(
                'Le membre et le document doivent être enregistrés avant un emprunt.'
            );
        }

        // RG-03 : un livre numérique peut être emprunté par plusieurs adhérents à la fois,
        // mais pas deux fois par le même adhérent
        $partageable = $document->estPartageable();

        if ($partageable) {
            foreach ($membre->getEmprunts() as $enCours) {
                if ($enCours->getId() === $document->getId()) {
                    throw new DonneesInvalidesException('Ce membre a déjà emprunté ce document.');
                }
            }
        }

        $emprunt = new Emprunt($document, $membre, $le);

        // 2. Écritures en base : deux tables, donc en une seule transaction
        $this->pdo->beginTransaction();

        try {
            // a. Document à exemplaire unique : UPDATE conditionnel, le test et la modification
            //    se font en une seule opération. Un document partageable garde son statut.
            if (!$partageable) {
                $st = $this->pdo->prepare(
                    "UPDATE documents SET statut = 'emprunte' WHERE id = :id AND statut = 'disponible'"
                );
                $st->execute([':id' => $document->getId()]);

                // b. Aucune ligne modifiée : un autre emprunt a pris le document entre-temps (RC-23)
                if ($st->rowCount() === 0) {
                    throw new DocumentIndisponibleException();
                }
            }

            // c. Création de l'emprunt. `exclusif` = 1 : la base interdit un second emprunt en cours
            //    sur ce document ; = 0 pour un document partageable.
            $st = $this->pdo->prepare(
                'INSERT INTO emprunts (document_id, membre_id, emprunte_le, retour_prevu_le, exclusif)
                 VALUES (:document_id, :membre_id, :emprunte_le, :retour_prevu_le, :exclusif)'
            );
            $st->execute([
                ':document_id'     => $document->getId(),
                ':membre_id'       => $membre->getId(),
                ':emprunte_le'     => $le->format('Y-m-d'),
                ':retour_prevu_le' => $emprunt->getDateRetourPrevue()->format('Y-m-d'),
                ':exclusif'        => $partageable ? 0 : 1,
            ]);

            $this->pdo->commit();
        } catch (Throwable $e) {
            // En entier ou pas du tout : au moindre échec, tout est annulé
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $this->traduire($e);
        }

          $membre->ajouterEmprunt($document);
        $this->emprunts[] = $emprunt;

        return $emprunt;
    }

    public function rendre(Emprunt $emprunt, DateTimeImmutable $le): void
    {
        // Lance EmpruntDejaRenduException si l'emprunt est déjà clôturé,
        // donc avant toute autre modification
        $emprunt->cloturer($le);

        // retire le document de la liste du membre et le repasse en "Disponible"
        $emprunt->getMembre()->retirerEmprunt($emprunt->getDocument());
    }

    /**
     * Enregistre le retour d'un emprunt en base : l'emprunt est clôturé ET le document
     * redevient disponible, en une seule transaction (les deux, ou aucun des deux).
     *
     * @throws DonneesInvalidesException si l'emprunt n'existe pas ou a déjà été rendu
     */
    public function rendreParId(int $idEmprunt, DateTimeImmutable $le): void
    {
        $this->pdo->beginTransaction();

        try {
            // a. Clôture conditionnelle : seul un emprunt encore en cours peut être rendu.
            //    Si deux retours arrivent en même temps, un seul modifie la ligne.
            $st = $this->pdo->prepare('UPDATE emprunts SET rendu_le = :rendu_le WHERE id = :id AND rendu_le IS NULL');
            $st->execute([':rendu_le' => $le->format('Y-m-d'), ':id' => $idEmprunt]);

            if ($st->rowCount() === 0) {
                throw new DonneesInvalidesException('Cet emprunt n\'existe pas ou a déjà été rendu.');
            }

            // b. Le document concerné
            $st = $this->pdo->prepare(
                'SELECT d.*
                 FROM emprunts e
                 JOIN documents d ON d.id = e.document_id
                 WHERE e.id = :id'
            );
            $st->execute([':id' => $idEmprunt]);
            $document = DocumentFactory::depuisLigne($st->fetch());

            // c. Un document à exemplaire unique redevient disponible ;
            //    un document partageable n'a jamais changé de statut, rien à remettre.
            if (!$document->estPartageable()) {
                $st = $this->pdo->prepare("UPDATE documents SET statut = 'disponible' WHERE id = :id AND statut = 'emprunte'");
                $st->execute([':id' => $document->getId()]);

                if ($st->rowCount() === 0) {
                    // Emprunt en cours sur un document pas « emprunté » : données incohérentes, on annule tout
                    throw new LogicException('Le document de l\'emprunt ' . $idEmprunt . ' n\'était pas marqué comme emprunté.');
                }
            }

            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    /** @return Emprunt[] */
    public function empruntsEnRetard(DateTimeImmutable $au): array
    {
        return array_values(array_filter(
            $this->emprunts,
            fn(Emprunt $e) => $e->estEnCours() && $e->estEnRetard($au)
        ));
    }

    
    private function traduire(Throwable $e): Throwable
    {
        if ($e instanceof PDOException
            && ($e->errorInfo[1] ?? null) === 1062
            && str_contains($e->getMessage(), 'uniq_emprunt_en_cours')) {
            return new DocumentIndisponibleException();
        }

        return $e;
    }
}