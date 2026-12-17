<?php
declare(strict_types=1);

namespace Mediatheque\Exception;

use Mediatheque\Model\Profile;


class LimiteDvdException extends DonneesInvalidesException
{
    public function __construct(private Profile $profile)
    {
        parent::__construct(sprintf(
            'Quota de DVD atteint : le profil %s autorise %d DVD empruntés à la fois.',
            $profile->libelle(),
            $profile->limiteDvd()
        ));
    }

    public function getProfile(): Profile
    {
        return $this->profile;
    }
}