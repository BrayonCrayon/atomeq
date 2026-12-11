<?php

namespace App\ChemicalEvaluator;

use App\ChemicalEvaluator\Operands\Operand;
use App\ChemicalEvaluator\Operators\BinaryOperator;
use App\ChemicalEvaluator\Operators\UnaryOperator;
use SplStack;

class Evaluator
{
    protected Tokenizer $tokenizer;
    protected SplStack $resultStack;

    public function __construct(Tokenizer $tokenizer)
    {
        $this->tokenizer = $tokenizer;
        $this->resultStack = new SplStack();
    }

    public function evaluate(): string
    {
        $evaluationStack = new SplStack();

        for ($i = $this->tokenizer->stack->count() - 1; $i >= 0; $i--) {
            $token = $this->tokenizer->stack[$i];

            if ($token instanceof Operand) {
                $evaluationStack->push($token);
                continue;
            }

            if ($token instanceof UnaryOperator && $evaluationStack->count() >= 1) {
                $operand = $evaluationStack->pop();
                $evaluationStack->push($token->operate($operand));
                continue;
            }

            if ($token instanceof BinaryOperator && $evaluationStack->count() >= 2) {
                $right = $evaluationStack->pop();
                $left = $evaluationStack->pop();
                $evaluationStack->push($token->operate($left, $right));
            }
        }

        return $evaluationStack->isEmpty() ? '' : (string) $evaluationStack->pop();
    }
}
