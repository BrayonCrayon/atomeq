<?php

namespace App\ChemicalEvaluator\FormulaEvaluation;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use SplStack;

class Parser
{

    public Collection $parsedTokens;

    public ?Element $currentElement = null;
    public int $coefficient = 1;

    public SplStack $bracketedElements;
    public int $openBrackets = 0;

    public function __construct(public Collection $tokens)
    {
        $this->parsedTokens = collect();
        $this->bracketedElements = new SplStack();
    }

    /**
     * @param Collection $tokens
     * @return Collection<Element>
     */
    public static function from(Collection $tokens) : Collection {
        if ($tokens->isEmpty()) {
            throw new \InvalidArgumentException("Invaild Tokens: Cannot parse an empty set.");
        }

        return new Parser($tokens)->execute();
    }

    public function execute(): Collection {


        $this->tokens->each(function (string $value, int $key) {

            if($key === 0 && is_numeric($value)) {
                $this->coefficient = $value;
                return;
            }

            //$this->checkTokenForNonElement();

            if($value === '(')
            {
                $this->bracketedElements->push((object)[
                    'status' => 'open',
                    'elements' => collect()
                ]);
                $this->openBrackets += 1;
                return;
            }

            if($value === ')')
            {
                $this->openBrackets -= 1;
                foreach ($this->bracketedElements as $bracketedElement) {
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

                if ($this->bracketedElements->count() > 0 && $this->tokens[$key - 1] === ')') {

                    foreach ($this->bracketedElements as $bracketedElement) {
                        if($bracketedElement->status === 'closed')
                        {
                            $bracketedElement->elements->each(fn(Element $element) => $element->bracketValue *= $numberValue);
                        }
                    }

                    $this->cleanupBracketStack($this->bracketedElements);

                    return;
                }

                $this->currentElement->atom = $numberValue;
                return;
            }

            if(Str::contains($value, '<sup>')) {
                $numberValue = Str::replace(['<sup>', '</sup>'], '', $value);

                $numberValue = $numberValue === '-' ? -1 : $numberValue;
                $numberValue = $numberValue === '' ? 1 : $numberValue;

                $this->currentElement->charge = $numberValue;
                return;
            }

            if (!$this->openBrackets) {
                $this->bracketedElements = new SplStack();
            }

            $this->currentElement = new Element($value);
            $this->currentElement->coefficient = $this->coefficient;

            $this->parsedTokens->push($this->currentElement);

            if ($this->openBrackets > 0)
            {
                $this->bracketedElements->top()->elements->push($this->currentElement);
            }
        });

        return $this->parsedTokens;
    }

    public function cleanupBracketStack(SplStack $stack): void {
        $allBracketsClosed = true;
        foreach ($stack as $bracketedElement) {
            if ($bracketedElement->status !== 'closed') {
                $allBracketsClosed = false;
            }
        }

        if ($allBracketsClosed) {
            Collection::times($stack->count(), fn() => $stack->pop());
        }
    }
}
