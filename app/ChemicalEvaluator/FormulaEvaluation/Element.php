<?php

namespace App\ChemicalEvaluator\FormulaEvaluation;

class Element
{

    public ?int $atom = null;
    public int $coefficient = 1;
    public ?float $charge = null;

    /**
     * Create a new class instance.
     */
    public function __construct(public string $symbol)
    {}
}
