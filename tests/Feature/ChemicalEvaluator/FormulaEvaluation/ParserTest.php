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
        ->and($result->last()->coefficient)->toBe(2)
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

test('will parse a single element with a +2 charge', function () {
    $tokens = Lexer::tokenize("O<sup>+2</sup>");

    $result = Parser::from($tokens);

    expect($result->count())->toBe(1)
        ->and($result->first()->symbol)->toBe('O')
        ->and($result->first()->coefficient)->toBe(1)
        ->and($result->first()->charge)->toBe(2)
        ->and($result->first()->atom)->toBe(1);
});

test('will parse a single element with a + charge', function () {
    $tokens = Lexer::tokenize("O<sup>+</sup>");

    $result = Parser::from($tokens);

    expect($result->count())->toBe(1)
        ->and($result->first()->symbol)->toBe('O')
        ->and($result->first()->coefficient)->toBe(1)
        ->and($result->first()->charge)->toBe(1)
        ->and($result->first()->atom)->toBe(1);
});

test('will parse multiple elements with a coefficient, multiple atoms and a +2 charge', function () {
    $tokens = Lexer::tokenize("2OH<sub>3</sub>P<sub>4</sub><sup>+2</sup>");

    $result = Parser::from($tokens);

    expect($result->count())->toBe(3)
        ->and($result->first()->symbol)->toBe('O')
        ->and($result->first()->coefficient)->toBe(2)
        ->and($result->first()->charge)->toBe(0)
        ->and($result->first()->atom)->toBe(1)
        ->and($result[1]->symbol)->toBe('H')
        ->and($result[1]->coefficient)->toBe(2)
        ->and($result[1]->charge)->toBe(0)
        ->and($result[1]->atom)->toBe(3)
        ->and($result->last()->symbol)->toBe('P')
        ->and($result->last()->coefficient)->toBe(2)
        ->and($result->last()->charge)->toBe(2)
        ->and($result->last()->atom)->toBe(4);
});

test('will parse brackets and identify when an element is multiplied', function() {
    $tokens = Lexer::tokenize("(O<sub>2</sub>)<sub>4</sub>");

    $result = Parser::from($tokens);

    expect($result->count())->toBe(1)
        ->and($result->first()->symbol)->toBe('O')
        ->and($result->first()->coefficient)->toBe(1)
        ->and($result->first()->charge)->toBe(0)
        ->and($result->first()->atom)->toBe(2)
        ->and($result->first()->bracketValue)->toBe(4);
});

test('will parse brackets and identify when multiple elements are multiplied', function() {
    $tokens = Lexer::tokenize("(O<sub>2</sub>H<sub>5</sub>)<sub>4</sub>");

    $result = Parser::from($tokens);

    expect($result->count())->toBe(2)
        ->and($result->first()->symbol)->toBe('O')
        ->and($result->first()->coefficient)->toBe(1)
        ->and($result->first()->charge)->toBe(0)
        ->and($result->first()->atom)->toBe(2)
        ->and($result->first()->bracketValue)->toBe(4)
        ->and($result->last()->symbol)->toBe('H')
        ->and($result->last()->coefficient)->toBe(1)
        ->and($result->last()->charge)->toBe(0)
        ->and($result->last()->atom)->toBe(5)
        ->and($result->last()->bracketValue)->toBe(4);
});

test('will parse nested brackets and identify when multiple elements are multiplied', function() {
    $tokens = Lexer::tokenize("(Co(NH<sub>3</sub>)<sub>6</sub>)<sub>5</sub>Cl<sub>3</sub>");

    $result = Parser::from($tokens);

    expect($result->count())->toBe(4)
        ->and($result[0]->symbol)->toBe('Co')
        ->and($result[0]->coefficient)->toBe(1)
        ->and($result[0]->charge)->toBe(0)
        ->and($result[0]->atom)->toBe(1)
        ->and($result[0]->bracketValue)->toBe(5)
        ->and($result[1]->symbol)->toBe('N')
        ->and($result[1]->coefficient)->toBe(1)
        ->and($result[1]->charge)->toBe(0)
        ->and($result[1]->atom)->toBe(1)
        ->and($result[1]->bracketValue)->toBe(30)
        ->and($result[2]->symbol)->toBe('H')
        ->and($result[2]->coefficient)->toBe(1)
        ->and($result[2]->charge)->toBe(0)
        ->and($result[2]->atom)->toBe(3)
        ->and($result[2]->bracketValue)->toBe(30)
        ->and($result[3]->symbol)->toBe('Cl')
        ->and($result[3]->coefficient)->toBe(1)
        ->and($result[3]->charge)->toBe(0)
        ->and($result[3]->atom)->toBe(3)
        ->and($result[3]->bracketValue)->toBe(1);
});

test('will parse nested brackets and identify when multiple elements are multiplied with a coefficient', function() {
    $tokens = Lexer::tokenize("7(Co(NH<sub>3</sub>)<sub>6</sub>)<sub>5</sub>Cl<sub>3</sub>");

    $result = Parser::from($tokens);

    expect($result->count())->toBe(4)
        ->and($result[0]->symbol)->toBe('Co')
        ->and($result[0]->coefficient)->toBe(7)
        ->and($result[0]->charge)->toBe(0)
        ->and($result[0]->atom)->toBe(1)
        ->and($result[0]->bracketValue)->toBe(5)
        ->and($result[1]->symbol)->toBe('N')
        ->and($result[1]->coefficient)->toBe(7)
        ->and($result[1]->charge)->toBe(0)
        ->and($result[1]->atom)->toBe(1)
        ->and($result[1]->bracketValue)->toBe(30)
        ->and($result[2]->symbol)->toBe('H')
        ->and($result[2]->coefficient)->toBe(7)
        ->and($result[2]->charge)->toBe(0)
        ->and($result[2]->atom)->toBe(3)
        ->and($result[2]->bracketValue)->toBe(30)
        ->and($result[3]->symbol)->toBe('Cl')
        ->and($result[3]->coefficient)->toBe(7)
        ->and($result[3]->charge)->toBe(0)
        ->and($result[3]->atom)->toBe(3)
        ->and($result[3]->bracketValue)->toBe(1);
});
