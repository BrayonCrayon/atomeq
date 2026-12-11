<?php

use App\ChemicalEvaluator\FormulaEvaluation\Lexer;
use Illuminate\Support\Collection;

test('will tokenize element', function ($formula, $expectCount, $expectedTokens) {
    $result = Lexer::tokenize($formula);

    expect($result)->toBeInstanceOf(Collection::class)
        ->and($result)->toHaveCount($expectCount)
        ->and($result->toArray())->toEqual($expectedTokens);
})
    ->with([
        'Oxygen' => ['O', 1, ['O']],
        'Sulfur Dioxide' => ['SO<sub>2</sub>', 3, ['S', 'O', '<sub>2</sub>']],
        'Thiophosphoryl Bromide' => ['PBr<sub>3</sub>S', 4, ['P', 'Br', '<sub>3</sub>', 'S']],
        'Thiophosphoryl Bromide Positive Charge' => ['PBr<sub>3</sub>S<sup>+</sup>', 5, ['P', 'Br', '<sub>3</sub>', 'S', '<sup>+</sup>']],
        'Sulfuric Acid' => ['H<sub>2</sub>SO<sub>4</sub>', 5, ['H', '<sub>2</sub>', 'S', 'O', '<sub>4</sub>']],
        'Coefficient Hydrogen' => ['2H', 2, ['2', 'H']],
        'Ammonium Sulfate' => ['(NH<sub>4</sub>)<sub>2</sub>SO<sub>4</sub>', 9, ['(','N','H','<sub>4</sub>',')','<sub>2</sub>','S','O','<sub>4</sub>']],
        'Formula with a positive charge greater than zero' => ['P<sup>+3</sup>', 2, ['P', '<sup>+3</sup>']],
    ]);
