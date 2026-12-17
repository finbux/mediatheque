<?php
declare(strict_types=1);

namespace Mediatheque\Repository;

use LogicException;
use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Factory\DocumentFactory;
use Mediatheque\Model\Document;
use Mediatheque\Model\Dvd;
use Mediatheque\Model\Livre;
use Mediatheque\Model\LivreNumerique;
use Mediatheque\Model\Magazine;
use Mediatheque\Model\Statut;
use PDO;
use PDOException;
use Throwable;

/**
 * Seule classe qui connaît le SQL de la table `documents`.
 * Toutes les requêtes sont préparées : aucune variable n'est jamais collée dans le SQL.
 */
class PdoDocumentRepository implements DocumentRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /** @return Document[] */
    public function tous(): array
    {
        $st = $this->pdo->prepare('SELECT * FROM documents ORDER BY titre');
        $st->execute();

        return array_map(
            fn(array $ligne) => DocumentFactory::depuisLigne($ligne),
            $st->fetchAll()
        );
    }

    public function trouver(int $id): ?Document
    {
        $st = $this->pdo->prepare('SELECT * FROM documents WHERE id = :id');
        $st->execute([':id' => $id]);
        $ligne = $st->fetch();

        // fetch() renvoie false quand aucune ligne ne correspond
        return $ligne ? DocumentFactory::depuisLigne($ligne) : null;
    }

    /** Ajoute le document s'il est nouveau (sans id), le met à jour sinon. */
    public function enregistrer(Document $d): void
    {
        if ($d->getId()) {
            $this->mettreAJour($d);
        } else {
            $this->inserer($d);
        }
    }

    /**
     * Supprime un document disponible. Le statut est vérifié dans la requête elle-même :
     * un document emprunté entre-temps ne peut pas être supprimé.
     */
    public function supprimer(int $id): void
    {
        try {
            $st = $this->pdo->prepare("DELETE FROM documents WHERE id = :id AND statut = 'disponible'");
            $st->execute([':id' => $id]);
        } catch (PDOException $e) {
            // 1451 : une clé étrangère l'interdit, le document figure dans l'historique des emprunts
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                throw new DonneesInvalidesException('Ce document figure dans l\'historique des emprunts : il ne peut pas être supprimé.');
            }

            throw $e;
        }

        if ($st->rowCount() === 0) {
            throw new DonneesInvalidesException('Ce document est actuellement emprunté ou n\'existe plus : suppression impossible.');
        }
    }

    /**
     * Ajoute un nouveau document. La référence définitive est calculée ici, en base :
     * le compteur statique de Document repart de zéro à chaque requête, il ne peut pas la garantir unique.
     */
    private function inserer(Document $d): void
    {
        $this->pdo->beginTransaction();

        try {
            $reference = $this->prochaineReference($d->getReference());

            $st = $this->pdo->prepare(
                'INSERT INTO documents (reference, type, titre, createur, isbn, duree_minutes, numero)
                 VALUES (:reference, :type, :titre, :createur, :isbn, :duree, :numero)'
            );
            $st->execute([
                ':reference' => $reference,
                ':type'      => DocumentFactory::cle($d),
                ':titre'     => $d->getTitre(),
                ':createur'  => $d->createur(),
                ':isbn'      => $d instanceof Livre || $d instanceof LivreNumerique ? $d->getIsbn() : null,
                ':duree'     => $d instanceof Dvd ? $d->getDureeMinutes() : null,
                ':numero'    => $d instanceof Magazine ? $d->getNumero() : null,
            ]);

            $id = (int) $this->pdo->lastInsertId();
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }

        // L'objet en mémoire prend l'identité qu'il a en base (statut : un document neuf est disponible)
        $d->restaurer($id, $reference, Statut::from('disponible'));
    }

    /** Met à jour les champs modifiables. Le type, la référence et le statut ne changent jamais ici. */
    private function mettreAJour(Document $d): void
    {
        $st = $this->pdo->prepare(
            'UPDATE documents
             SET titre = :titre, createur = :createur, isbn = :isbn, duree_minutes = :duree, numero = :numero
             WHERE id = :id'
        );
        $st->execute([
            ':titre'    => $d->getTitre(),
            ':createur' => $d->createur(),
            ':isbn'     => $d instanceof Livre || $d instanceof LivreNumerique ? $d->getIsbn() : null,
            ':duree'    => $d instanceof Dvd ? $d->getDureeMinutes() : null,
            ':numero'   => $d instanceof Magazine ? $d->getNumero() : null,
            ':id'       => $d->getId(),
        ]);
    }

    /**
     * Référence suivante pour le même préfixe, sur le modèle de celle de l'objet (ex. « LIV-0001 » → « LIV-0042 »).
     * FOR UPDATE verrouille les lignes lues : deux ajouts simultanés ne peuvent pas obtenir le même numéro.
     */
    private function prochaineReference(string $referenceMemoire): string
    {
        // Sépare le préfixe (« LIV- ») de la partie numérique, et retient le nombre de chiffres
        if (preg_match('/^(.*?)(\d+)$/', $referenceMemoire, $m) !== 1) {
            throw new LogicException('Format de référence inattendu : ' . $referenceMemoire);
        }
        [, $prefixe, $chiffres] = $m;

        $st = $this->pdo->prepare(
            'SELECT COALESCE(MAX(CAST(SUBSTRING(reference, :debut) AS UNSIGNED)), 0)
             FROM documents
             WHERE LEFT(reference, :longueur) = :prefixe
             FOR UPDATE'
        );
        $st->bindValue(':debut', strlen($prefixe) + 1, PDO::PARAM_INT);
        $st->bindValue(':longueur', strlen($prefixe), PDO::PARAM_INT);
        $st->bindValue(':prefixe', $prefixe);
        $st->execute();

        $suivant = (int) $st->fetchColumn() + 1;

        return $prefixe . str_pad((string) $suivant, strlen($chiffres), '0', STR_PAD_LEFT);
    }
}