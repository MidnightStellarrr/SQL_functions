<?php
require_once '../config.php';

$function_name = "NULLIF";
$description = "Compares two expressions and returns NULL if they are equal. Otherwise, the first expression is returned";

$sql = "SELECT first_name, last_name, NULLIF(first_name, last_name) as null_if_equal FROM employees LIMIT 5";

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
                    <th>first_name</th>
                    <th>last_name</th>
                    <th>null_if_equal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['first_name'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['last_name'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['null_if_equal'] ?? 'NULL'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <p><strong>Total rows returned:</strong> <?php echo count($results); ?></p>
        <p><em>Note: Returns NULL if first_name equals last_name, otherwise returns first_name</em></p>
    <?php endif; ?>
    
    <p><a href="../index.php">← Back to all functions</a></p>
</body>
</html>