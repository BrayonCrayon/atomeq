<?php

use App\ChemicalEvaluator\Lexer;
use Illuminate\Support\Collection;

test('will tokenize element', function () {
    $result = Lexer::tokenize("O");

    expect($result)->toBeInstanceOf(Collection::class)
        ->and($result)->toHaveCount(1)
        ->and($result->first())->toEqual("O");
});
