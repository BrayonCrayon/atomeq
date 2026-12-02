<?php

namespace App\ChemicalEvaluator\FormulaEvaluation;

use Illuminate\Support\Collection;

class Parser
{
    public static function from(Collection $tokens) {
        if ($tokens->isEmpty()) {
            throw new \InvalidArgumentException("Invaild Tokens: Cannot parse an empty set.");
        }
    }

    /**
     *  Idea:
     * This parser class only creates Elements which have the properties of : coefficent, symbol, atoms and charges
     * No thinking, just doing :)
     *
     * Then the next one groups them into ?formulas? that can classify it as **iconic**, normy, or the other ones
     *          Substance
     *              |
     *       ________________________________
     *      |                               |
     * Polyatomic                        Element
     *
     * SCN ->
     */

}
