<?php
namespace Mediatheque\Model;

class LivreNumerique extends Livre{
    
public function emprunter(): void
    {
        // RG-03 : plusieurs adhérents peuvent l'emprunter en même temps, rien ne change
    }

    public function rendre(): void
    {
        // rien à rendre, et aucune exception
    }

    public function estDisponible(): bool
    {
        return true;
    }

    public function type(): string
   {
      return 'Livre numérique';
   }

   public function estPartageable(): bool
    {
    return true;
    }


}