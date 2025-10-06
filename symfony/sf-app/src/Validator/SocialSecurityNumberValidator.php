<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

class SocialSecurityNumberValidator extends ConstraintValidator
{
    public function validate($value, Constraint $constraint): void
    {
        if (!$constraint instanceof SocialSecurityNumber) {
            throw new UnexpectedTypeException($constraint, SocialSecurityNumber::class);
        }

        if ($value === null || $value === '') {
            $this
                ->context
                ->buildViolation($constraint->empty)
                ->addViolation();
            return;
        }

        if (!is_string($value)) {
            throw new UnexpectedValueException($value, 'string');
        }

        $normalized = \mb_strtoupper(
            \preg_replace('/[^0-9A-Z]/u', '', $value)
        );

        if (\mb_strlen($normalized) !== 15) {
            $this
                ->context
                ->buildViolation($constraint->doesNotContain15Characters)
                ->addViolation();
            return;
        }

        $nir13 = \mb_substr($normalized, 0, 13);
        $providedKey = \mb_substr($normalized, 13, 2);

        try {
            $expectedKey = $this->computeKey($nir13);
        } catch (\Throwable $e) {
            $this
                ->context
                ->buildViolation($constraint->nirNumberWithLettersAB)
                ->addViolation();
            return;
        }

        if ($providedKey !== $expectedKey) {
            $this
                ->context
                ->buildViolation($constraint->invalid)
                ->setParameter('{{ value }}', $this->formatValue($value))
                ->addViolation();
        }
    }

    private function computeKey(string $nir13): string
    {
        if (!\preg_match('/^[0-9]{6}[0-9AB][0-9]{6}$/', $nir13)) {
            throw new \InvalidArgumentException('Format NIR invalide');
        }

        $hasA = \mb_strpos($nir13, 'A') !== false;
        $hasB = \mb_strpos($nir13, 'B') !== false;

        $numericStr = str_replace(['A', 'B'], '0', $nir13);
        $num = (int) $numericStr;

        if ($hasA && $hasB) {
            throw new \InvalidArgumentException('NIR invalide (A et B simultanément)');
        } elseif ($hasA) {
            $num -= 1000000;
        } elseif ($hasB) {
            $num -= 2000000;
        }

        $remainder = $num % 97;
        $key = 97 - $remainder;

        return \str_pad((string) $key, 2, '0', STR_PAD_LEFT);
    }
}
