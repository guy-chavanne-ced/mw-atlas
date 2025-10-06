<?php

namespace App\Interface\Learning360;

interface HandlerInterface
{
    public function supports(object $object): bool;

    public function create(object $object): bool;

    public function update(object $object): bool;
}
