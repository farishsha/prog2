<?php
    $investment = trim((string) ($_POST['investment'] ?? ''));
    $interest_rate = trim((string) ($_POST['interest_rate'] ?? ''));
    $years = trim((string) ($_POST['years'] ?? ''));

    if ($investment === '') {
        $error_message = 'Investment is a required field.';
    } else if (!is_numeric($investment)) {
        $error_message = 'Investment must be a valid number.';
    } else if ($investment <= 0) {
        $error_message = 'Investment must be greater than zero.';
    } else if ($interest_rate === '') {
        $error_message = 'Interest rate is a required field.';
    } else if (!is_numeric($interest_rate)) {
        $error_message = 'Interest rate must be a valid number.';
    } else if ($interest_rate <= 0 || $interest_rate > 15) {
        $error_message = 'Rate must be greater than zero and less than or equal to 15.';
    } else if ($years === '') {
        $error_message = 'Years is a required field.';
    } else if (!is_numeric($years)) {
        $error_message = 'Years must be a valid number.';
    } else if ($years <= 0 || $years > 50) {
        $error_message = 'Years must be greater than zero and less than or equal to 50.';
    } else {
        $error_message = '';
    }

    if ($error_message !== '') {
        include('index.php');
        return;
    }

    $future_value = (float) $investment;
    for ($i = 1; $i <= (int) $years; $i++) {
        $future_value += $future_value * (float) $interest_rate * 0.01;
    }

    $investment_f = '$' . number_format((float) $investment, 2);
    $yearly_rate_f = $interest_rate . '%';
    $future_value_f = '$' . number_format($future_value, 2);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Future Value Calculator</title>
    <link rel="stylesheet" type="text/css" href="main.css" />
</head>
<body>
    <div id="content">
        <h1>Future Value Calculator</h1>

        <label>Investment Amount:</label>
        <span><?php echo $investment_f; ?></span><br />

        <label>Yearly Interest Rate:</label>
        <span><?php echo $yearly_rate_f; ?></span><br />

        <label>Number of Years:</label>
        <span><?php echo htmlspecialchars($years); ?></span><br />

        <label>Future Value:</label>
        <span><?php echo $future_value_f; ?></span><br />

        <p>This calculation was done on <?php echo date('d/m/Y'); ?>.</p>
    </div>
</body>
</html>
