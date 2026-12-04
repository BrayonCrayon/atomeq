<?php

namespace App\ChemicalEvaluator\FormulaEvaluation;

use Illuminate\Support\Collection;

class Lexer
{
    private const string TOKENIZE_REGEX = '/^\d+|[()]|[A-Z][a-z]?|<sub>\d+<\/sub>|<sup>(?:\d*[+\-]|[+\-]\d+)<\/sup>/';

    public static function tokenize(string $formula): Collection
    {
        preg_match_all(self::TOKENIZE_REGEX, $formula, $tokens);

        return collect(...$tokens);
    }

}
