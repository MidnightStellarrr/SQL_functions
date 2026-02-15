<?php
require_once '../config.php';

$function_name = "TIME_FORMAT";
$description = "Formats a time by a specified format";

$sql = "SELECT order_date, TIME_FORMAT(order_date, '%h:%i %p') as formatted_time_12h, TIME_FORMAT(order_date, '%H:%i:%s') as formatted_time_24h FROM orders LIMIT 5";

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
                    <th>order_date</th>
                    <th>formatted_time_12h</th>
                    <th>formatted_time_24h</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['order_date'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['formatted_time_12h'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['formatted_time_24h'] ?? 'NULL'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <p><strong>Total rows returned:</strong> <?php echo count($results); ?></p>
    <?php endif; ?>
    
    <p><a href="../index.php">← Back to all functions</a></p>
</body>
</html>