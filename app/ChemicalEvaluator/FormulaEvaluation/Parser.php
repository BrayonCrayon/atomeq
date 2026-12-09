<?php

namespace App\ChemicalEvaluator\FormulaEvaluation;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use SplStack;
use function PHPUnit\Framework\isNull;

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
        $openBrackets = 0;

        $tokens->each(function (string $value, int $key) use ($tokens, $parsedTokens, &$currentCoefficient, &$currentElement, &$bracketedElements, &$openBrackets) {

            if($key === 0 && is_numeric($value)) {
                $currentCoefficient = $value;
                return;
            }

            if($value === '(')
            {
                $bracketedElements->push((object)[
                    'status' => 'open',
                    'elements' => collect()
                ]);
                $openBrackets += 1;
                return;
            }

            if($value === ')')
            {
                $openBrackets -= 1;
                $bracketedElements->rewind();
                while($bracketedElements->valid()) {
                    if($bracketedElements->current()->status === 'open')
                    {
                        $bracketedElements->current()->status = 'closed';
                        break;
                    }
                    $bracketedElements->next();
                }
                if ($openBrackets === 0) {
                    $currentCoefficient = null;
                }
                return;
            }

            if(Str::contains($value, '<sub>')) {
                $numberValue = Str::replace(['<sub>', '</sub>'], '', $value);

                if ($bracketedElements->count() > 0 && $tokens[$key - 1] === ')') {

                    $bracketedElements->rewind();
                    while($bracketedElements->valid()) {
                        if($bracketedElements->current()->status == 'closed')
                        {
                            $bracketedElements->current()->elements
                                ->each(fn(Element $element) => $element->bracketValue *= $numberValue);
                        }
                        $bracketedElements->next();
                    }

                    $allBracketsClosed = true;
                    foreach ($bracketedElements as $bracketedElement) {
                        if ($bracketedElement->status !== 'closed') {
                            $allBracketsClosed = false;
                        }
                    }

                    if ($allBracketsClosed) {
                        Collection::times($bracketedElements->count(), fn() => $bracketedElements->pop());
                    }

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

            if (!$openBrackets) {
                $bracketedElements = collect();
            }

            $currentElement = new Element($value);
            $currentElement->coefficient = $currentCoefficient ?? 1;

            // Only push when the $value is equal to the $currentElement->symbol ( maybe )
            $parsedTokens->push($currentElement);

            if ($openBrackets === 0) {
                $currentCoefficient = null;
            }

            /*
             * $currentElement = new Element($value);
            $currentElement->coefficient = !isNull($currentCoefficient) && $openBrackets !== 0 ? $currentCoefficient : 1;

            // Only push when the $value is equal to the $currentElement->symbol ( maybe )
            $parsedTokens->push($currentElement);
            if ($openBrackets === 0) {
                $currentCoefficient = null;
            }
*/

            if ($openBrackets > 0)
            {
                $bracketedElements->top()->elements->push($currentElement);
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
