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

        $allElements = \App\Models\Element::query()->select('symbol')->get();

        $tokens->each(function (string $value, int $key) use (&$currentCoefficient, &$currentElement, $parsedTokens) {

            if($key === 0 && is_numeric($value)) {
                $currentCoefficient = $value;
                return;
            }


            if(Str::contains($value, '<sub>')) {
                $numberValue = Str::replace(['<sub>', '</sub>'], '', $value);
                $currentElement->atom = $numberValue;
                return;
            }

            if(Str::contains($value, '<sup>')) {
                $numberValue = Str::replace(['<sup>', '</sup>'], '', $value);

                $numberValue = $numberValue === '-' ? -1 : $numberValue;
                $numberValue = $numberValue === '+' ? 1 : $numberValue;

                $currentElement->charge = $numberValue;
                return;
            }

            $currentElement = new Element($value);
            $currentElement->coefficient = $currentCoefficient ?? 1;

            // Only push when the $value is equal to the $currentElement->symbol ( maybe )
            $parsedTokens->push($currentElement);
            $currentCoefficient = null;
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
