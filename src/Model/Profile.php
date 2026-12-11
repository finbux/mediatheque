<?php
namespace Mediatheque\Model;

enum Profile:string{
    case Jeune = 'jeune';
    case Standard = 'standard';
    case Plus = 'plus';

    public function label(): string{
        return match($this){
            self::Jeune => '[Jeune]',
            self::Standard => '[Standard]',
            self::Plus => '[Plus]'
        };
    }

    public function limiteEmprunt(): int{
        return match($this){
            self::Jeune => 4,
            self::Standard => 3,
            self::Plus => 6

        };
    }
}