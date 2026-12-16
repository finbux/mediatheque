<?php
declare(strict_types=1);

namespace Mediatheque\Service;
use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Model\Document;
use Mediatheque\Exception\LimiteEmpruntsException;
use Mediatheque\Model\Emprunt;
use Mediatheque\Model\Membre;
use DateTimeImmutable;



class Bibliotheque{
    private array $emprunts = [];

    public function emprunter(Membre $membre,Document $document,DateTimeImmutable $le): Emprunt
    {
        if(!$membre->peutEmprunter())
            {
                throw new LimiteEmpruntsException($membre->getProfile()->limiteEmprunt());
            }

        if(!$document->estDisponible())
            {
                throw new DocumentIndisponibleException();
            }

            $membre->ajouterEmprunt($document);
            
            $emprunt = new Emprunt($document,$membre,$le);
            $this->emprunts[] = $emprunt;

            return $emprunt;
    }

    public function rendre(Emprunt $emprunt, DateTimeImmutable $le): void{

        $emprunt->cloturer($le);
        $emprunt->getMembre()->retirerEmprunt($emprunt->getDocument());

    }

    public function empruntEnRetard($au): array{
        return array_values(array_filter(
            $this->emprunts,
            fn(Emprunt $e) => $e->estEnCours() && $e->estEnRetard($au)
        ));
    }
}