<?php

namespace Mediatheque\Exception;

class DocumentIndisponibleException extends MediathequeException{

    public function __construct(string $message = "Déja emprunté"){
        parent::__construct($message);
    }

}
