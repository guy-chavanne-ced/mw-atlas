<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Ldap\Adapter\ExtLdap\Adapter;
use Symfony\Component\Ldap\Entry;
use Symfony\Component\Ldap\Exception\ConnectionException;
use Symfony\Component\Ldap\Ldap;
use Symfony\Contracts\Service\Attribute\Required;

class ActiveDirectory
{
    #[Required] public EntityManagerInterface $em;

    public function __construct(
        private Adapter $ldapAdapter,
        private string $ldapServiceDn,
    ) {
    }

    public function getEntryFromActiveDirectory(string $username, string $password): ?Entry
    {
        $ldap = new Ldap($this->ldapAdapter);
        $search = false;
        $value = null;

        try {
            $ldap->bind($username, $password);

            if ($this->ldapAdapter->getConnection()->isBound()) {
                $search = $ldap->query(
                    $this->ldapServiceDn,
                    '(&(objectClass=user)(userPrincipalName=' . $username . '))'
                )->execute()->toArray();
            } else {
            }
        } catch (ConnectionException $e) {
            return null;
        }

        if ($search && 1 === count($search)) {
            return $search[0];
        } else {
            return null;
        }
    }
}
