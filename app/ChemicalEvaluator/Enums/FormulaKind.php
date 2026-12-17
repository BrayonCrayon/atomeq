<?php

namespace App\ChemicalEvaluator\Enums;

enum FormulaKind: string
{
    case ELEMENT = 'element';
    case POLYATOMIC_ION = 'polyatomic_ion';
}
