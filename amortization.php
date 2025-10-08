<?php
// Helper: build amortization schedule and totals
function buildAmortizationSchedule($principal, $annualRatePercent, $months)
{
    $schedule = [];
    $monthlyRate = $annualRatePercent / 12 / 100;

    if ($monthlyRate == 0) {
        $payment = $months > 0 ? $principal / $months : 0;
    } else {
        $payment = $principal * ($monthlyRate * pow(1 + $monthlyRate, $months)) / (pow(1 + $monthlyRate, $months) - 1);
    }

    $balance = $principal;
    $totalInterest = 0.0;

    for ($i = 1; $i <= $months; $i++) {
        $interest = $balance * $monthlyRate;
        $principalPaid = $payment - $interest;
        if ($principalPaid > $balance) {
            $principalPaid = $balance;
            $payment = $principalPaid + $interest;
        }
        $endingBalance = $balance - $principalPaid;
        $totalInterest += $interest;
        $schedule[] = [
            'month' => $i,
            'begin' => $balance,
            'interest' => $interest,
            'principal' => $principalPaid,
            'end' => $endingBalance,
        ];
        $balance = $endingBalance;
    }

    return [
        'payment' => $payment,
        'totalInterest' => $totalInterest,
        'schedule' => $schedule,
    ];
}
?>



