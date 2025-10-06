<?php

namespace App\Service\Hyperplanning\Model;

class HpYearParametersModel
{
    public function __construct(
        private readonly string $host,
        private readonly string $wsdl,
        private readonly string $login,
        private readonly string $password,
        private readonly string $hpCourse,
    ) {
    }

    public function getHost(): string
    {
        return $this->host;
    }

    public function getWsdl(): string
    {
        return $this->wsdl;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getHpCourse(): string
    {
        return $this->hpCourse;
    }
}
