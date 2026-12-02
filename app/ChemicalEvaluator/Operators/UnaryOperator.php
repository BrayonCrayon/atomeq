<?php

namespace App\ChemicalEvaluator\Operators;

use App\ChemicalEvaluator\Operands\Operand;

abstract class UnaryOperator extends Operator
{
    abstract public function operate(Operand $operand): Operand;
}
