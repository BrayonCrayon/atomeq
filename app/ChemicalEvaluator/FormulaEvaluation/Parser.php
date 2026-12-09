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
        $coefficient = 1;

        $bracketedElements = new SplStack();
        $openBrackets = 0;

        $tokens->each(function (string $value, int $key) use ($tokens, $parsedTokens, &$coefficient, &$currentElement, &$bracketedElements, &$openBrackets) {

            if($key === 0 && is_numeric($value)) {
                $coefficient = $value;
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
                foreach ($bracketedElements as $bracketedElement) {
                    if($bracketedElement->status === 'open')
                    {
                        $bracketedElement->status = 'closed';
                        break;
                    }
                }
                return;
            }

            if(Str::contains($value, '<sub>')) {
                $numberValue = Str::replace(['<sub>', '</sub>'], '', $value);

                if ($bracketedElements->count() > 0 && $tokens[$key - 1] === ')') {

                    foreach ($bracketedElements as $bracketedElement) {
                        if($bracketedElement->status === 'closed')
                        {
                            $bracketedElement->elements->each(fn(Element $element) => $element->bracketValue *= $numberValue);
                        }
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
            $currentElement->coefficient = $coefficient;

            $parsedTokens->push($currentElement);

            if ($openBrackets > 0)
            {
                $bracketedElements->top()->elements->push($currentElement);
            }
        });

        return $parsedTokens;
    }
}
