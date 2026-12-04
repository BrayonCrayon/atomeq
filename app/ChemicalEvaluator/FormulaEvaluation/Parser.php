<?php

namespace App\ChemicalEvaluator\FormulaEvaluation;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Parser
{
    /**
     * @param Collection $tokens
     * @return Collection<Element>
     */
    public static function from(Collection $tokens) : Collection {
        if ($tokens->isEmpty()) {
            throw new \InvalidArgumentException("Invaild Tokens: Cannot parse an empty set.");
        }

        $parsedTokens = collect();

        $currentElement = null;
        $currentCoefficient = null;

        $tokens->each(function (string $value, int $key) use (&$currentCoefficient, &$currentElement, $parsedTokens) {

            if($key === 0 && is_numeric($value)) {
                $currentCoefficient = $value;
                return;
            }

            $currentElement = new Element($value);
            $currentElement->coefficient = $currentCoefficient ?? 1;
            $currentCoefficient = null;

            // Otherwise we check to see if its an actual element. if so we create one

            // otherwise its a subscript, superscript, or brackets

            $parsedTokens->push($currentElement);
        });

        return $parsedTokens;
    }

    /**
     *  Idea:
     * This parser class only creates Elements which have the properties of : coefficent, symbol, atoms and charges
     * No thinking, just doing :)
     *
     * Then the next one groups them into ?formulas? that can classify it as **iconic**, normy, or the other ones
     *          Substance
     *              |
     *       ________________________________
     *      |                               |
     * Polyatomic                        Element
     *
     * SCN ->
     */

}
