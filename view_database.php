<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tea Palace - Database Viewer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            text-align: center;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        .status {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .status.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .table-section {
            margin-bottom: 40px;
        }
        .table-section h2 {
            color: #667eea;
            margin-bottom: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .count {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .back-link:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🗄️ Tea Palace Database Viewer</h1>
        <p class="subtitle">View all your database tables and records</p>

        <?php
        include 'config.php';

        if ($conn->connect_error) {
            echo '<div class="status error">❌ Database Connection Failed: ' . $conn->connect_error . '</div>';
        } else {
            echo '<div class="status success">✅ Connected to database: tea_palace</div>';

            // Get all tables
            $tables = ['tea', 'login', 'feedback'];

            foreach ($tables as $tableName) {
                echo '<div class="table-section">';
                echo '<h2>📋 Table: ' . ucfirst($tableName) . '</h2>';
                
                // Get row count
                $countResult = $conn->query("SELECT COUNT(*) as count FROM `$tableName`");
                $count = $countResult->fetch_assoc()['count'];
                echo '<p class="count">Total Records: ' . $count . '</p>';
                
                // Get all records
                $result = $conn->query("SELECT * FROM `$tableName`");
                
                if ($result && $result->num_rows > 0) {
                    echo '<table>';
                    echo '<thead><tr>';
                    
                    // Display column names
                    $fields = $result->fetch_fields();
                    foreach ($fields as $field) {
                        echo '<th>' . ucfirst($field->name) . '</th>';
                    }
                    echo '</tr></thead>';
                    
                    echo '<tbody>';
                    // Display data
                    while ($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        foreach ($row as $value) {
                            echo '<td>' . htmlspecialchars($value) . '</td>';
                        }
                        echo '</tr>';
                    }
                    echo '</tbody>';
                    echo '</table>';
                } else {
                    echo '<p style="color: #999; padding: 20px;">No records found in this table.</p>';
                }
                
                echo '</div>';
            }
        }
        ?>

        <div style="text-align: center;">
            <a href="index.php" class="back-link">← Back to Tea Palace</a>
        </div>
    </div>
</body>
</html>
