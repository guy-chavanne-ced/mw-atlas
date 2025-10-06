<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class SocialSecurityNumber extends Constraint
{
    public string $empty = 'social_security_number.empty';
    public string $doesNotContain15Characters = 'social_security_number.does_not_contain_15_characters';
    public string $nirNumberWithLettersAB = 'social_security_number.nir_number_with_letters_ab';
    public string $invalid = 'social_security_number.invalid';
}
