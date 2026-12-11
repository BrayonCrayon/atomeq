<?php

namespace App\ChemicalEvaluator\Operators;

use App\ChemicalEvaluator\Operands\Operand;

abstract class BinaryOperator extends Operator
{
    abstract public function operate(Operand $left, Operand $right): Operand;
}
