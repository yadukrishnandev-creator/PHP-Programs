<?php

class Employee
{
    public $name;
    public $salary;
    public $previousSalary;
    public $increasedAmount;

    public function setSalary($salary)
    {
        $this->salary = $salary;
        $this->previousSalary = $salary;
    }

    public function increaseSalary($amount)
    {
        $this->salary += $amount;
        $this->increasedAmount = $amount;
    }
}