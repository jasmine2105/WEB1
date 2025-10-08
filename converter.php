<?php
// Activity 1: Distance Unit Converter (GET method, self-processing)

// Accept value, from, to via GET
$rawValue = filter_input(INPUT_GET, 'value', FILTER_VALIDATE_FLOAT);
$from = isset($_GET['from']) ? $_GET['from'] : null;
$to = isset($_GET['to']) ? $_GET['to'] : null;

$validUnits = ['km', 'mi', 'm'];

$isValid = $rawValue !== false && $rawValue !== null
    && in_array($from, $validUnits, true)
    && in_array($to, $validUnits, true);

// Perform conversion only if valid
function convert_distance($value, $from, $to)
{
    // normalize to meters
    // 1 km = 1000 m, 1 mi = 1609 m (using 1 mi = 1.609 km)
    $toMeters = [
        'm' => 1.0,
        'km' => 1000.0,
        'mi' => 1609.0,
    ];

    $meters = $value * $toMeters[$from];
    return $meters / $toMeters[$to];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Distance Unit Converter</title>
</head>
<body>
    <h2>Distance Unit Converter</h2>
    <?php if ($from === null || $to === null || $rawValue === null): ?>
        <p>Provide query parameters like: <code>converter.php?value=10&amp;from=km&amp;to=mi</code></p>
    <?php endif; ?>

    <?php if (!$isValid): ?>
        <p style="color: red;">Invalid input. Please check your values and try again.</p>
    <?php else: ?>
        <?php
            $result = convert_distance($rawValue, $from, $to);
            $valueEsc = htmlspecialchars((string)$rawValue);
            $fromEsc = htmlspecialchars($from);
            $toEsc = htmlspecialchars($to);
        ?>
        <p><?php echo $valueEsc; ?> <?php echo $fromEsc; ?> equals <strong><?php echo $result; ?></strong> <?php echo $toEsc; ?>.</p>
    <?php endif; ?>
</body>
</html>



