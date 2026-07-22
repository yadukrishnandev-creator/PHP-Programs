<?php

require_once 'classes/Employee.php';

// Create Employee Object
$emp = new Employee();

// Assign Employee Details
$emp->name = "Yadu";
$emp->setSalary(50000);
$emp->increaseSalary(400);

// Load View
include 'views/employee.php';

?>