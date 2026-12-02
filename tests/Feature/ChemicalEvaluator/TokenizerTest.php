<?php

use App\ChemicalEvaluator\Operands\Reactant;
use App\ChemicalEvaluator\Operators\AdditionOperator;
use App\ChemicalEvaluator\Operators\ReactionOperator;
use App\ChemicalEvaluator\Tokenizer;

describe('Tokenizer', function () {

    test('will tokenize a chemical equation string', function () {
        $equation = "H + O";
        $tokenizer = new Tokenizer();

        $tokenizer->tokenize($equation);

        expect($tokenizer->tokens)->toBeArray()
            ->and($tokenizer->tokens)->toHaveCount(3)
            ->and($tokenizer->tokens[0])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->tokens[0]->substances[0]->element)->toBe('H')
            ->and($tokenizer->tokens[1])->toBeInstanceOf(AdditionOperator::class)
            ->and($tokenizer->tokens[2])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->tokens[2]->substances[0]->element)->toBe('O');
    });

    test('will throw an exception when the equation is empty', function () {
        $tokenizer = new Tokenizer();

        $this->expectException(InvalidArgumentException::class);
        $tokenizer->tokenize("");
    });

    test('will organize the tokens into reverse polish notation', function () {
        $equation = "H + O";
        $tokenizer = new Tokenizer();
        $tokenizer->tokenize($equation);

        $tokenizer->organize();

        expect($tokenizer->stack)->toBeInstanceOf(SplStack::class)
            ->and($tokenizer->stack)->toHaveCount(3)
            ->and($tokenizer->stack[0])->toBeInstanceOf(AdditionOperator::class)
            ->and($tokenizer->stack[1])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->stack[1]->substances[0]->element)->toBe('O')
            ->and($tokenizer->stack[2])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->stack[2]->substances[0]->element)->toBe('H');
    });

    test('will organize when more than two reactants are present', function () {
        $equation = "H + O + Cl + Na";
        $tokenizer = new Tokenizer();
        $tokenizer->tokenize($equation);

        $tokenizer->organize();

        /** expected stack from bottom to top: HO+Cl+Na+ */
        expect($tokenizer->stack)->toBeInstanceOf(SplStack::class)
            ->and($tokenizer->stack)->toHaveCount(7)
            ->and($tokenizer->stack[0])->toBeInstanceOf(AdditionOperator::class)
            ->and($tokenizer->stack[1])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->stack[1]->substances[0]->element)->toBe('Na')
            ->and($tokenizer->stack[2])->toBeInstanceOf(AdditionOperator::class)
            ->and($tokenizer->stack[3])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->stack[3]->substances[0]->element)->toBe('Cl')
            ->and($tokenizer->stack[4])->toBeInstanceOf(AdditionOperator::class)
            ->and($tokenizer->stack[5])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->stack[5]->substances[0]->element)->toBe('O')
            ->and($tokenizer->stack[6])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->stack[6]->substances[0]->element)->toBe('H');
    });

    test('will correctly identify reaction operators', function () {
        $question = "H + O =";
        $tokenizer = new Tokenizer();

        $tokenizer->tokenize($question);

        expect($tokenizer->tokens)->toBeArray()
            ->and($tokenizer->tokens)->toHaveCount(4)
            ->and($tokenizer->tokens[0])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->tokens[0]->substances[0]->element)->toBe('H')
            ->and($tokenizer->tokens[1])->toBeInstanceOf(AdditionOperator::class)
            ->and($tokenizer->tokens[2])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->tokens[2]->substances[0]->element)->toBe('O')
            ->and($tokenizer->tokens[3])->toBeInstanceOf(ReactionOperator::class);
    });

    test('will correctly organize with reaction operators', function () {
        $question = "H + O =";
        $tokenizer = new Tokenizer();
        $tokenizer->tokenize($question);

        $tokenizer->organize();

        /** expected stack from bottom to top: HO+= */
        expect($tokenizer->stack)->toBeInstanceOf(SplStack::class)
            ->and($tokenizer->stack)->toHaveCount(4)
            ->and($tokenizer->stack[0])->toBeInstanceOf(ReactionOperator::class)
            ->and($tokenizer->stack[1])->toBeInstanceOf(AdditionOperator::class)
            ->and($tokenizer->stack[2])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->stack[2]->substances[0]->element)->toBe('O')
            ->and($tokenizer->stack[3])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->stack[3]->substances[0]->element)->toBe('H');
    });

    test('will correctly organize with a completed equation', function () {
        $question = "H + O = HO";
        $tokenizer = new Tokenizer();
        $tokenizer->tokenize($question);

        $tokenizer->organize();

        /** expected stack from bottom to top: H O+HO= */
        expect($tokenizer->stack)->toBeInstanceOf(SplStack::class)
            ->and($tokenizer->stack)->toHaveCount(5)
            ->and($tokenizer->stack[0])->toBeInstanceOf(ReactionOperator::class)
            ->and($tokenizer->stack[1])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->stack[1]->substances[0]->element)->toBe('H')
            ->and($tokenizer->stack[1]->substances[1]->element)->toBe('O')
            ->and($tokenizer->stack[2])->toBeInstanceOf(AdditionOperator::class)
            ->and($tokenizer->stack[3])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->stack[3]->substances[0]->element)->toBe('O')
            ->and($tokenizer->stack[4])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->stack[4]->substances[0]->element)->toBe('H');
    });

    test('will correctly tokenize an equation with multiple reactants having multiple atoms', function () {
        $question = "H<sub>2</sub> + H<sub>2</sub>O<sub>2</sub> =";
        $tokenizer = new Tokenizer();

        $tokenizer->tokenize($question);

        expect($tokenizer->tokens)->toHaveCount(4)
            ->and($tokenizer->tokens[0])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->tokens[0]->substances[0]->element)->toBe('H')
            ->and($tokenizer->tokens[1])->toBeInstanceOf(AdditionOperator::class)
            ->and($tokenizer->tokens[2])->toBeInstanceOf(Reactant::class)
            ->and($tokenizer->tokens[2]->substances[0]->element)->toBe('H')
            ->and($tokenizer->tokens[2]->substances[1]->element)->toBe('O')
            ->and($tokenizer->tokens[3])->toBeInstanceOf(ReactionOperator::class);
    })->skip(message: 'We\'ll come back to this until the Reactant is Revamped');
});
