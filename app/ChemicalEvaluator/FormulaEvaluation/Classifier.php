<?php

namespace App\ChemicalEvaluator\FormulaEvaluation;

use App\ChemicalEvaluator\Enums\FormulaKind;
use Illuminate\Support\Collection;

class Classifier
{
    public static function classify(Collection $elements): object
    {
        return new Classifier()->execute($elements);
    }

    public function execute(Collection $elements): object
    {

        return (object)[
            'kind' => FormulaKind::ELEMENT,
            'forms' => $elements->toArray()
        ];
    }
}
