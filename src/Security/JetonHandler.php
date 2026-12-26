<?php

namespace App\Security;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Http\AccessToken\AccessTokenHandlerInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;

class JetonHandler implements AccessTokenHandlerInterface
{
    public function __construct(
        #[Autowire(env: 'API_JETON')]
        private string $jeton
    ) {
    }

    public function getUserBadgeFrom(string $accessToken): UserBadge
    {
        if ($this->jeton === '' || !hash_equals($this->jeton, $accessToken)) {
            throw new BadCredentialsException('Jeton invalide');
        }

        return new UserBadge('client');
    }
}