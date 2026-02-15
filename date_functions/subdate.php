<?php
require_once '../config.php';

$function_name = "SUBDATE";
$description = "Subtracts a time/date interval from a date and then returns the date";

$sql = "SELECT hire_date, SUBDATE(hire_date, 10) as minus_10_days, SUBDATE(hire_date, INTERVAL 2 MONTH) as minus_2_months FROM employees LIMIT 5";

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
                    <th>hire_date</th>
                    <th>minus_10_days</th>
                    <th>minus_2_months</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['hire_date'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['minus_10_days'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['minus_2_months'] ?? 'NULL'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <p><strong>Total rows returned:</strong> <?php echo count($results); ?></p>
    <?php endif; ?>
    
    <p><a href="../index.php">← Back to all functions</a></p>
</body>
</html>