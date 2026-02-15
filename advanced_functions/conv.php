<?php
require_once '../config.php';

$function_name = "CONV";
$description = "Converts a number from one numeric base system to another";

$sql = "SELECT CONV(15, 10, 2) as dec_to_bin, CONV(1111, 2, 10) as bin_to_dec, CONV('FF', 16, 10) as hex_to_dec";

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
                    <th>dec_to_bin (15 decimal → binary)</th>
                    <th>bin_to_dec (1111 binary → decimal)</th>
                    <th>hex_to_dec (FF hex → decimal)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['dec_to_bin'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['bin_to_dec'] ?? 'NULL'); ?></td>
                        <td><?php echo htmlspecialchars($row['hex_to_dec'] ?? 'NULL'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <p><strong>Total rows returned:</strong> <?php echo count($results); ?></p>
    <?php endif; ?>
    
    <p><a href="../index.php">← Back to all functions</a></p>
</body>
</html>