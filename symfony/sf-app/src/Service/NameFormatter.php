<?php

namespace App\Service;

class NameFormatter
{
    public function formatName($name)
    {
        return mb_strtoupper(trim($name));
    }

    public function formatFirstName($firstName)
    {
        $firstNameParts = explode(' ', trim($firstName));
        $formattedParts = [];

        foreach ($firstNameParts as $part) {
            $formattedParts[] = ucfirst(mb_strtolower($part));
        }

        $formattedFirstName = implode(' ', $formattedParts);
        $formattedFirstName = ucwords($formattedFirstName, '-');

        return $formattedFirstName;
    }

    public function carLimit($inputString, $maxLength)
    {
        $truncatedString = trim(substr(trim($inputString), 0, $maxLength));

        $validUTF8 = mb_check_encoding($truncatedString, 'UTF-8');

        if ($validUTF8) {
            return $truncatedString;
        } else {
            return mb_convert_encoding($truncatedString, 'UTF-8');
        }
    }
}
