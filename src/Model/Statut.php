<?php
namespace Mediatheque\Model;

enum Statut:string{
    case Disponible = 'disponible';
    case Emprunte = 'emprunte';

    public function label(): string{
        return match($this){
            self::Disponible => '[disponible]',
            self::Emprunte => '[emprunté]',
        };
    }

    public function estEmprunte(): bool{
        return $this == self::Emprunte;
    }
}