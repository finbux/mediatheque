<?php
declare(strict_types=1);

namespace Mediatheque\Exception;

class DocumentNonEmprunteException extends \Exception
{
    public function __construct()
    {
        parent::__construct("Ce document n'est pas emprunté : il ne peut pas être rendu.");
    }
}