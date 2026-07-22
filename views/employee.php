<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee System</title>

<link rel="stylesheet" href="assets/css/style.css"></head>
<body>

<div class="container">

    <div class="card">

        <h1>Employee Details</h1>

        <div class="row">
            <span>Name</span>
            <strong><?= $emp->name ?></strong>
        </div>

        <div class="row">
            <span>Previous Salary</span>
            <strong>₹<?= number_format($emp->previousSalary) ?></strong>
        </div>

        <div class="row">
            <span>Salary Increased</span>
            <strong>₹<?= number_format($emp->increasedAmount) ?></strong>
        </div>

        <div class="row total">
            <span>Current Salary</span>
            <strong>₹<?= number_format($emp->salary) ?></strong>
        </div>

    </div>

</div>

</body>
</html>