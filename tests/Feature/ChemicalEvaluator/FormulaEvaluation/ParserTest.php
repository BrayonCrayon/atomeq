<?php

use App\ChemicalEvaluator\FormulaEvaluation\Lexer;
use App\ChemicalEvaluator\FormulaEvaluation\Parser;

test('will throw an error when an empty list is passed into the parser', function () {
    expect(fn() => Parser::from(collect()))->toThrow(InvalidArgumentException::class);
});

test('will parse an element with a coefficient', function () {
    $tokens = Lexer::tokenize("2H");

    $result = Parser::from($tokens);

    expect($result->count())->toBe(1)
        ->and($result->first()->symbol)->toBe('H')
        ->and($result->first()->coefficient)->toBe(2);
});

test('will parse multiple elements', function () {
    $tokens = Lexer::tokenize("CO");

    $result = Parser::from($tokens);

    expect($result->count())->toBe(2)
        ->and($result->first()->symbol)->toBe('C')
        ->and($result->first()->coefficient)->toBe(1)
        ->and($result->first()->atom)->toBe(1)
        ->and($result->last()->symbol)->toBe('O')
        ->and($result->last()->coefficient)->toBe(1)
        ->and($result->last()->atom)->toBe(1);
});

test('will parse multiple elements with a coefficient', function () {
    $tokens = Lexer::tokenize("2CO");

    $result = Parser::from($tokens);

    expect($result->count())->toBe(2)
        ->and($result->first()->symbol)->toBe('C')
        ->and($result->first()->coefficient)->toBe(2)
        ->and($result->first()->atom)->toBe(1)
        ->and($result->last()->symbol)->toBe('O')
        ->and($result->last()->coefficient)->toBe(1)
        ->and($result->last()->atom)->toBe(1);
});

test('will parse a single element with more than one atom', function () {
    $tokens = Lexer::tokenize("O<sub>2</sub>");

    $result = Parser::from($tokens);

    expect($result->count())->toBe(1)
        ->and($result->first()->symbol)->toBe('O')
        ->and($result->first()->coefficient)->toBe(1)
        ->and($result->first()->charge)->toBe(0)
        ->and($result->first()->atom)->toBe(2);
});

test('will parse a single element with a charge', function () {
    $tokens = Lexer::tokenize("O<sup>-</sup>");

    $result = Parser::from($tokens);

    expect($result->count())->toBe(1)
        ->and($result->first()->symbol)->toBe('O')
        ->and($result->first()->coefficient)->toBe(1)
        ->and($result->first()->charge)->toBe(-1)
        ->and($result->first()->atom)->toBe(1);
});
