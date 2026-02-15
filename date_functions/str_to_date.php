<?php
require_once '../config.php';

$function_name = "STR_TO_DATE";
$description = "Returns a date based on a string and a format";

$sql = "SELECT STR_TO_DATE('March 15, 2020', '%M %d, %Y') as parsed_date1, STR_TO_DATE('15-03-2020', '%d-%m-%Y') as parsed_date2, STR_TO_DATE('2020/03/15', '%Y/%m/%d') as parsed_date3";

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
                    <th>parsed_date1</th>
                    <th>parsed_date2</th>
                    <th>parsed_date3</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['parsed_date1'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['parsed_date2'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['parsed_date3'] ?? 'NULL'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <p><strong>Total rows returned:</strong> <?php echo count($results); ?></p>
    <?php endif; ?>
    
    <p><a href="../index.php">← Back to all functions</a></p>
</body>
</html>