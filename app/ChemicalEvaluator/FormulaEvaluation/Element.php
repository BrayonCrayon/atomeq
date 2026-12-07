<?php

namespace App\ChemicalEvaluator\FormulaEvaluation;

class Element
{

    public int $atom = 1;
    public int $coefficient = 1;
    public int $charge = 0;
    public int $bracketValue = 1;

    /**
     * Create a new class instance.
     */
    public function __construct(public string $symbol)
    {}
}
