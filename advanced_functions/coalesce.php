<?php
require_once '../config.php';

$function_name = "COALESCE";
$description = "Returns the first non-null value in a list";

$sql = "SELECT id, bonus, commission_rate, COALESCE(bonus, commission_rate, 0) as first_non_null FROM employees LIMIT 5";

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
                    <th>id</th>
                    <th>bonus</th>
                    <th>commission_rate</th>
                    <th>first_non_null</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['bonus'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['commission_rate'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['first_non_null'] ?? 'NULL'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <p><strong>Total rows returned:</strong> <?php echo count($results); ?></p>
    <?php endif; ?>
    
    <p><a href="../index.php">← Back to all functions</a></p>
</body>
</html>