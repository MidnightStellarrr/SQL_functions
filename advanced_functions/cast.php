<?php
require_once '../config.php';

$function_name = "CAST";
$description = "Converts a value (of any type) into a specified datatype";

$sql = "SELECT price, CAST(price AS CHAR) as price_string, hire_date, CAST(hire_date AS CHAR) as date_string FROM products CROSS JOIN employees LIMIT 1";

try {
    $stmt = $pdo->query($sql);
    $results = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Query failed: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MySQL Function: <?php echo $function_name; ?></title>
</head>
<body>
    <h2>MySQL Function: <?php echo $function_name; ?></h2>
    <p><strong>Description:</strong> <?php echo $description; ?></p>
    
    <h3>SQL Query:</h3>
    <code><?php echo htmlspecialchars($sql); ?></code>
    
    <h3>Results:</h3>
    
    <?php if (isset($error)): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php else: ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>price (numeric)</th>
                    <th>price_string</th>
                    <th>hire_date (date)</th>
                    <th>date_string</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['price'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['price_string'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['hire_date'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['date_string'] ?? 'NULL'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <p><strong>Total rows returned:</strong> <?php echo count($results); ?></p>
    <?php endif; ?>
    
    <p><a href="../index.php">← Back to all functions</a></p>
</body>
</html>