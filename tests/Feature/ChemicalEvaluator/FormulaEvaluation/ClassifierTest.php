<?php

use App\ChemicalEvaluator\Enums\FormulaKind;
use App\ChemicalEvaluator\FormulaEvaluation\Classifier;
use App\ChemicalEvaluator\FormulaEvaluation\Element;
use App\ChemicalEvaluator\FormulaEvaluation\Lexer;
use App\ChemicalEvaluator\FormulaEvaluation\Parser;

/**
 * formula
 *
 * Kind = Ionic with polyatomic anion
 * elements = Getter to grab all ClassifiedForm elements inside
 * collection<ClassifiedForm> = Monatomic Cation (NA), Polyatomic IOn (N, O)
 *
 *
 */

describe('Classifier', function () {

    test('will retrieve and set charge for elements', function () {
        $equation = 'H<sub>2</sub>';
        $tokens = Lexer::tokenize($equation);
        $parsedFormula = Parser::from($tokens);

        $classifiedFormula = Classifier::classify($parsedFormula);

        $expectedOutput = new Element('H');
        $expectedOutput->atom = 2;

        expect($classifiedFormula->kind)->toEqual(FormulaKind::ELEMENT)
            ->and($classifiedFormula->forms)->toEqual([$expectedOutput]);
    });

});
