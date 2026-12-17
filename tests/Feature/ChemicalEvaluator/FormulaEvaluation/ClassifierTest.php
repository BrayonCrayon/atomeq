<?php

use App\ChemicalEvaluator\Enums\FormulaKind;
use App\ChemicalEvaluator\FormulaEvaluation\Classifier;
use App\ChemicalEvaluator\FormulaEvaluation\Element;
use App\ChemicalEvaluator\FormulaEvaluation\Lexer;
use App\ChemicalEvaluator\FormulaEvaluation\Parser;
use App\ChemicalEvaluator\FormulaEvaluation\PolyatomicIonForm;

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

    test('will properly classify the formula kind Element', function () {
        $equation = 'H<sub>2</sub>';
        $tokens = Lexer::tokenize($equation);
        $parsedFormula = Parser::from($tokens);

        $classifiedFormula = Classifier::classify($parsedFormula);

        $expectedOutput = new Element('H');
        $expectedOutput->atom = 2;

        expect($classifiedFormula->kind)->toEqual(FormulaKind::ELEMENT)
            ->and($classifiedFormula->forms)->toEqual(collect([$expectedOutput]));
    });

    test('will properly classify the formula kind Polyatomic ion', function () {
        $equation = 'NH<sub>4</sub><sup>+</sup>';
        $tokens = Lexer::tokenize($equation);
        $parsedFormula = Parser::from($tokens);

        $classifiedFormula = Classifier::classify($parsedFormula);

        $n = new Element('N');
        $h = new Element('H');
        $h->atom = 4;
        $h->charge = 1;
        $polyatomicIon = new PolyatomicIonForm(collect([$n, $h]));

        expect($classifiedFormula->kind)->toEqual(FormulaKind::POLYATOMIC_ION)
            ->and($classifiedFormula->forms)->toEqual(collect($polyatomicIon));
    });

});
