<?php
namespace Mediatheque\Model;

enum Statut:string{
    case Disponible = 'disponible';
    case Emprunte = 'emprunte';
    case Reserve = 'reserve';

    public function label(): string{
        return match($this){
            self::Disponible => '[disponible]',
            self::Emprunte => '[emprunté]',
            self::Reserve => '[reservé]'
        };
    }

    public function estEmprunte(): bool{
        return $this == self::Emprunte;
    }
}