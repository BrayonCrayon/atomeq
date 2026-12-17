<?php

namespace App\ChemicalEvaluator\FormulaEvaluation;

use App\ChemicalEvaluator\Enums\FormulaKind;
use App\ChemicalEvaluator\Helpers\ChemicalHelpers;
use Illuminate\Support\Collection;

class Classifier
{
    use ChemicalHelpers;

    public static function classify(Collection $elements): object
    {
        return new Classifier()->execute($elements);
    }

    public function execute(Collection $elements): object
    {
        $stringForm = $elements->map(function (Element $element, $key) use ($elements) {
            $atomValue = $element->atom > 1 ? "<sub>$element->atom</sub>" : "";

            $charge = '';
            if ($key === $elements->count() - 1 && $element->charge !== 0) {
                $charge = "<sup>$element->charge</sup>";
            }

           return  $element->symbol . $atomValue . $charge;
        })->join("");

        $result = $this->polyatomicIonLookupTable()->first(fn ($value, $key) => $key === $stringForm);
        if ($result) {
            return (object)[
                'kind' => FormulaKind::POLYATOMIC_ION,
                'forms' => collect(new $result($elements))
            ];
        };

        return (object)[
            'kind' => FormulaKind::ELEMENT,
            'forms' => $elements
        ];
    }
}
