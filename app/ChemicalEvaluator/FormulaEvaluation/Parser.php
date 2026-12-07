<?php

namespace App\ChemicalEvaluator\FormulaEvaluation;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use SplStack;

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

        $bracketedElements = new SplStack();
        $isBracketOpen = false;

        $tokens->each(function (string $value, int $key) use (&$currentCoefficient, &$currentElement, $parsedTokens, &$bracketedElements, &$isBracketOpen) {

            if($key === 0 && is_numeric($value)) {
                $currentCoefficient = $value;
                return;
            }

            if($value === '(')
            {
                $bracketedElements->push([
                    'status' => 'open',
                    'elements' => collect()
                ]);
                $isBracketOpen = true;
                return;
            }

            if($value === ')')
            {
                $isBracketOpen = false;
                foreach ($bracketedElements as $bracketedElement) {
                    if ($bracketedElement['status'] === 'open') {
                        $bracketedElement['status'] = 'closed';
                        break;
                    }
                }
                return;
            }

            if(Str::contains($value, '<sub>')) {
                $numberValue = Str::replace(['<sub>', '</sub>'], '', $value);

                if ($bracketedElements->count() > 0 && ! $isBracketOpen) {
                    foreach ($bracketedElements as $bracketedElement) {
                        if ($bracketedElement['status'] === 'closed') {
                            $bracketedElement['elements']->each(fn(Element $element) => $element->bracketValue *= $numberValue);
                        }
                    }
                    // TODO: Check if all elements are closed and if they are pop them all off.
                    return;
                }

                $currentElement->atom = $numberValue;
                return;
            }

            if(Str::contains($value, '<sup>')) {
                $numberValue = Str::replace(['<sup>', '</sup>'], '', $value);

                $numberValue = $numberValue === '-' ? -1 : $numberValue;
                $numberValue = $numberValue === '' ? 1 : $numberValue;

                $currentElement->charge = $numberValue;
                return;
            }

            if (!$isBracketOpen) {
                $bracketedElements = collect();
            }

            $currentElement = new Element($value);
            $currentElement->coefficient = $currentCoefficient ?? 1;

            // Only push when the $value is equal to the $currentElement->symbol ( maybe )
            $parsedTokens->push($currentElement);
            $currentCoefficient = null;

            if ($isBracketOpen)
            {
                $bracketedElements->top()['elements']->push($currentElement);
            }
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
