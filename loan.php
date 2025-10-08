<?php
require_once __DIR__ . '/amortization.php';

$errors = [];

// Read inputs when POSTed
$loanAmount = filter_input(INPUT_POST, 'loanAmount', FILTER_VALIDATE_FLOAT);
$interestRate = filter_input(INPUT_POST, 'interestRate', FILTER_VALIDATE_FLOAT);
$loanTerm = filter_input(INPUT_POST, 'loanTerm', FILTER_VALIDATE_INT);
$borrowerName = filter_input(INPUT_POST, 'borrowerName', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

$hasPost = ($_SERVER['REQUEST_METHOD'] === 'POST');

if ($hasPost) {
    if ($loanAmount === false || $loanAmount === null || $loanAmount <= 0) {
        $errors[] = 'Invalid loan amount.';
    }
    if ($interestRate === false || $interestRate === null || $interestRate < 0) {
        $errors[] = 'Invalid annual interest rate.';
    }
    if ($loanTerm === false || $loanTerm === null || $loanTerm <= 0) {
        $errors[] = 'Invalid loan term (months).';
    }
}

$result = null;
if ($hasPost && empty($errors)) {
    $result = buildAmortizationSchedule($loanAmount, $interestRate, $loanTerm);
    $monthlyPayment = $result['payment'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Loan Payment Calculator</title>
</head>
<body>
    <h2>Loan Payment Calculator</h2>
    <form method="post" action="">
        <label>Loan Amount</label><br>
        <input type="number" step="0.01" name="loanAmount" value="<?php echo isset($loanAmount) && $loanAmount !== false ? htmlspecialchars((string)$loanAmount) : ''; ?>"><br><br>

        <label>Annual Interest Rate (%)</label><br>
        <input type="number" step="0.0001" name="interestRate" value="<?php echo isset($interestRate) && $interestRate !== false ? htmlspecialchars((string)$interestRate) : ''; ?>"><br><br>

        <label>Loan Term (months)</label><br>
        <input type="number" name="loanTerm" value="<?php echo isset($loanTerm) && $loanTerm !== false ? htmlspecialchars((string)$loanTerm) : ''; ?>"><br><br>

        <label>Borrower Name</label><br>
        <input type="text" name="borrowerName" value="<?php echo htmlspecialchars((string)($borrowerName ?? '')); ?>"><br><br>

        <button type="submit">Calculate</button>
    </form>

    <?php if (!empty($errors)): ?>
        <div style="color: red;">
            <?php foreach ($errors as $e): ?>
                <p><?php echo htmlspecialchars($e); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($result): ?>
        <h3>Hello, <?php echo htmlspecialchars((string)$borrowerName); ?>!</h3>
        <p>Loan Amount: <?php echo '₱' . number_format($loanAmount, 2); ?></p>
        <p>Annual Interest Rate: <?php echo number_format($interestRate, 2); ?>%</p>
        <p>Loan Term: <?php echo (int)$loanTerm; ?> months</p>
        <p>Your Monthly Payment: <strong><?php echo '₱' . number_format($monthlyPayment, 2); ?></strong></p>

        <h3>Amortization Schedule:</h3>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Beginning Balance</th>
                    <th>Interest</th>
                    <th>Principal</th>
                    <th>Ending Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($result['schedule'] as $row): ?>
                <tr>
                    <td><?php echo (int)$row['month']; ?></td>
                    <td><?php echo '₱' . number_format($row['begin'], 2); ?></td>
                    <td><?php echo '₱' . number_format($row['interest'], 2); ?></td>
                    <td><?php echo '₱' . number_format($row['principal'], 2); ?></td>
                    <td><?php echo '₱' . number_format($row['end'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p><strong>Total Interest Paid:</strong> <?php echo '₱' . number_format($result['totalInterest'], 2); ?></p>
    <?php endif; ?>
</body>
</html>



