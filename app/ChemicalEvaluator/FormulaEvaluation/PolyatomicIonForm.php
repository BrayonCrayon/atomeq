<?php

namespace App\ChemicalEvaluator\FormulaEvaluation;

use Illuminate\Support\Collection;

class PolyatomicIonForm
{
    public function __construct(public Collection $elements)
    {
    }
}
