<?php
require_once '../config.php';

$function_name = "LAST_INSERT_ID";
$description = "Returns the AUTO_INCREMENT id of the last row that has been inserted or updated in a table";

// First, insert a test record to demonstrate LAST_INSERT_ID
try {
    // Insert a test employee
    $pdo->exec("INSERT INTO employees (first_name, last_name, email, department, salary, hire_date) VALUES ('Test', 'User', 'test@company.com', 'Testing', 50000, CURDATE())");
    
    // Get the last insert ID
    $stmt = $pdo->query("SELECT LAST_INSERT_ID() as last_id");
    $results = $stmt->fetchAll();
    
    // Delete the test record (cleanup)
    $pdo->exec("DELETE FROM employees WHERE email = 'test@company.com'");
    
} catch(PDOException $e) {
    $error = "Query failed: " . $e->getMessage();
}

$sql = "SELECT LAST_INSERT_ID() as last_id";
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
                    <th>last_id</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['last_id'] ?? 'NULL'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <p><strong>Total rows returned:</strong> <?php echo count($results); ?></p>
        <p><em>Note: A test record was inserted and then removed to demonstrate this function.</em></p>
    <?php endif; ?>
    
    <p><a href="../index.php">← Back to all functions</a></p>
</body>
</html>