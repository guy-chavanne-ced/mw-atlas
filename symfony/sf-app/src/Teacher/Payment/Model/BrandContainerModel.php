<?php

namespace App\Teacher\Payment\Model;

class BrandContainerModel
{
    public function __construct(
        /** @var BrandModel[] */
        private array $brands = [],
    ) {
    }

    public function getBrands(): array
    {
        return $this->brands;
    }

    public function addBrand(BrandModel $brand): static
    {
        if (!isset($this->brands[$brand->getId()])) {
            $this->brands[$brand->getId()] = $brand;
        }

        return $this;
    }

    public function getBrand(BrandModel $brand): ?BrandModel
    {
        return $this->brands[$brand->getId()] ?? null;
    }
}
