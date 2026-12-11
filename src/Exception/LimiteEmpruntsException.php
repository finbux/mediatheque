<?php

namespace Mediatheque\Exception;

class LimiteEmpruntsException extends MediathequeException{

    public function __construct(int $limite){
        parent::__construct("Limite de $limite atteinte");
    }

}
