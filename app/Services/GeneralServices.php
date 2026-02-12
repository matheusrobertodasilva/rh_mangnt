<?php

namespace App\Services;

class GeneralServices
{
    public static function checkIfSalaryIsGreaterThan($salary, $amount)
    {
        return $salary > $amount;
    }

    public static function createPhraseWithNameAndSalary($name,$salary)
    {
        return "O salario do(a) $name é $salary$";
    }

    public static function getSalarywithBonus($salary, $bonus)
    {
        return $salary + $bonus;
    }
}
