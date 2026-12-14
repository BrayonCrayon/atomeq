<?php

namespace App\ChemicalEvaluator\FormulaEvaluation;

use Closure;
use Illuminate\Pipeline\Pipeline;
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
    private Pipeline $pipeline;

    public function __construct(public Collection $tokens)
    {
        $this->parsedTokens = collect();
        $this->bracketedElements = new SplStack();
        $this->pipeline = new Pipeline();
    }

    /**
     * @param Collection $tokens
     * @return Collection<Element>
     */
    public static function from(Collection $tokens): Collection
    {
        if ($tokens->isEmpty()) {
            throw new \InvalidArgumentException("Invaild Tokens: Cannot parse an empty set.");
        }

        return new Parser($tokens)->execute();
    }

    public function execute(): Collection
    {

        $this->tokens->each(function (string $value, int $key) {

            $this->pipeline->send((object)['value' => $value, 'key' => $key])
                ->through([
                    $this->isCoefficient(...),
                    $this->isOpenBracket(...),
                    $this->isClosedBracket(...),
                    $this->isSubscriptBracket(...),
                    $this->isSuperscriptBracket(...),
                    $this->isElement(...)
                ])
                ->thenReturn();
        });

        return $this->parsedTokens;
    }

    public function isElement(object $token, Closure $next): void
    {
        if (!$this->openBrackets) {
            $this->bracketedElements = new SplStack();
        }

        $this->currentElement = new Element($token->value);
        $this->currentElement->coefficient = $this->coefficient;
        $this->parsedTokens->push($this->currentElement);

        if ($this->openBrackets > 0) {
            $this->bracketedElements->top()->elements->push($this->currentElement);
        }
    }

    private function isOpenBracket(object $token, Closure $next)
    {
        if ($token->value !== '(') {
            return $next($token);
        }
        $this->bracketedElements->push((object)[
            'status' => 'open',
            'elements' => collect()
        ]);
        $this->openBrackets += 1;
    }

    private function isClosedBracket(object $token, Closure $next)
    {
        if ($token->value !== ')') {
            return $next($token);
        }

        $this->openBrackets -= 1;

        collect($this->bracketedElements)
            ->filter(fn ($bracket) => $bracket->status === 'open')
            ->first()
            ->status = 'closed';
    }

    private function isSubscriptBracket(object $token, Closure $next)
    {
        if (!Str::contains($token->value, '<sub>')) {
            return $next($token);
        }

        $numberValue = Str::replace(['<sub>', '</sub>'], '', $token->value);

        if ($this->bracketedElements->count() === 0 || $this->tokens[$token->key - 1] !== ')') {
            $this->currentElement->atom = $numberValue;
            return null;
        }

        $collectedStack = collect($this->bracketedElements);
        $collectedStack->filter(fn ($bracket) => $bracket->status === 'closed')
            ->pluck('elements')
            ->flatten()
            ->each(fn(Element $element) => $element->bracketValue *= $numberValue);

        if ($collectedStack->every(fn ($bracket) => $bracket->status === 'closed')) {
            Collection::times($collectedStack->count(), fn() => $this->bracketedElements->pop());
        }
    }

    private function isSuperscriptBracket(object $token, Closure $next)
    {
        if (!Str::contains($token->value, '<sup>')) {
            return $next($token);
        }

        $numberValue = Str::replace(['<sup>', '</sup>', '+'], '', $token->value);

        $numberValue = $numberValue === '-' ? -1 : $numberValue;
        $numberValue = $numberValue === '' ? 1 : $numberValue;

        $this->currentElement->charge = $numberValue;
    }

    function isCoefficient(object $token, Closure $next)
    {
        if ($token->key !== 0 || !is_numeric($token->value)) {
            return $next($token);
        }

        $this->coefficient = (int)$token->value;
    }
}
