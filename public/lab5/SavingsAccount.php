<?php

require_once 'BankAccount.php';

class SavingsAccount extends BankAccount
{
    //Статична властивість відсоткової ставки (за замовчуванням 5%)
    public static float $interestRate = 5.0;

    public function applyInterest(): void
    {
        if (self::$interestRate < 0) 
        {
            throw new Exception("Відсоткова ставка не може бути від'ємною!");
        }

        $interest = $this->balance * (self::$interestRate / 100);
        $this->balance += $interest;
    }
}