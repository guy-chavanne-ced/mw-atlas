<?php

namespace App\Mapper\Learning360;

use App\Enum\Learning360\CustomFieldEnum;

readonly class CustomFieldMapper
{
    private array $map;

    public function __construct(array $map = null)
    {
        $this->map = $map ?? [
            CustomFieldEnum::CAMPUS->value => '64e706e02cce011a8d9f70ad',
            CustomFieldEnum::CIVILITY->value => '64e706df6cfa3faf9e293458',
            CustomFieldEnum::TRACK->value => '64e706df38b2ee54dc2a04b7',
            CustomFieldEnum::CYCLE->value => '64e706df24f6e3eba3680e24',
            CustomFieldEnum::TRAINING_PERIOD_START->value => '64e706e016e8ddd840ba1734',
            CustomFieldEnum::TRAINING_PERIOD_END->value => '64e706e0b05d10ddad28b111',
            CustomFieldEnum::FUNCTION->value => '64e706dfc1b798d2fb95da7d',
            CustomFieldEnum::DISABILITY->value => '64e706e0759209c1b0631a32',
            CustomFieldEnum::STUDY_MODE->value => '64e706dff6df68ee320d1a99',
            CustomFieldEnum::BRAND->value => '64e706e038078dd8fc695fdc',
            CustomFieldEnum::CONTRACT_START->value => '64e706e1b7d970ce64715af1',
            CustomFieldEnum::CONTRACT_END->value => '64e706e1c0b9b54348b16ec9',
        ];
    }

    public function getId(CustomFieldEnum $field): string
    {
        return $this->map[$field->value]
            ?? throw new \InvalidArgumentException("Custom field ID not found for: " . $field->name);
    }
}
