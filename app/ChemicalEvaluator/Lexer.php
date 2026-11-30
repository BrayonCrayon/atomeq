<?php

namespace App\ChemicalEvaluator;

use Illuminate\Support\Collection;

class Lexer
{
    private const IMPORTANTREGEX = '/^\d+|[()]|[A-Z][a-z]?|<sub>\d+<\/sub>|<sup>\d*[+\-]<\/sup>/';

    public static function tokenize(string $raw): Collection
    {
        preg_match_all(self::IMPORTANTREGEX, $raw, $tokens);

        return collect(...$tokens);
    }

}
