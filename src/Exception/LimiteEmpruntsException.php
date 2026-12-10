<?php

namespace Mediatheque\Exception;
use Mediatheque\Model\Membre;

class LimiteEmpruntsException extends MediathequeException{

    public function __construct(string $message = "Déja emprunté"){
        parent::__construct('limite de '. Membre::MAX_EMPRUNTS.' emprunts atteinte');
    }

}
