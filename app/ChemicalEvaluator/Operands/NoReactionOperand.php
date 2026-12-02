<?php

namespace App\ChemicalEvaluator\Operands;

class NoReactionOperand extends Operand
{
    public function __toString(): string
    {
        return 'No Reaction';
    }
}
