<?php
// Vulnerable PHP application for SQLMap demo
// WARNING: This code is intentionally vulnerable - DO NOT use in production!

$host = 'mysql';
$db = 'vulnerable_db';
$user = 'appuser';
$pass = 'apppass123';

// Connect to MySQL
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Vulnerable Product Search</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
        }
        .search-box {
            margin: 20px 0;
        }
        input[type="text"] {
            padding: 10px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .endpoints {
            background-color: #e7f3ff;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
        code {
            background-color: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛍️ Product Search Demo</h1>
        
        <div class="warning">
            ⚠️ <strong>Warning:</strong> This is a deliberately vulnerable application for security testing purposes only!
        </div>

        <div class="search-box">
            <form method="GET" action="">
                <input type="text" name="id" placeholder="Enter product ID (e.g., 1)" 
                       value="<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : ''; ?>">
                <button type="submit">Search</button>
            </form>
        </div>

        <?php
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            
            // INTENTIONALLY VULNERABLE: Direct SQL injection
            $query = "SELECT * FROM products WHERE id = $id";
            
            echo "<h3>Executing Query:</h3>";
            echo "<code>$query</code>";
            
            $result = $conn->query($query);
            
            if ($result && $result->num_rows > 0) {
                echo "<table>";
                echo "<tr><th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Stock</th></tr>";
                
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['description'] . "</td>";
                    echo "<td>$" . $row['price'] . "</td>";
                    echo "<td>" . $row['stock'] . "</td>";
                    echo "</tr>";
                }
                
                echo "</table>";
            } else {
                echo "<p>No products found or query error.</p>";
                if ($conn->error) {
                    echo "<p style='color: red;'>SQL Error: " . $conn->error . "</p>";
                }
            }
        }
        ?>

        <div class="endpoints">
            <h3>📋 SQLMap Testing Info</h3>
            <p><strong>Vulnerable Endpoint:</strong> <code>http://localhost:8080/index.php?id=1</code></p>
            <p><strong>Sample SQLMap Command:</strong></p>
            <code>sqlmap -u "http://localhost:8080/index.php?id=1" --batch --dbs</code>
            <br><br>
            <p><strong>Other useful SQLMap commands:</strong></p>
            <ul>
                <li><code>sqlmap -u "http://localhost:8080/index.php?id=1" --batch --current-db</code> - Get current database</li>
                <li><code>sqlmap -u "http://localhost:8080/index.php?id=1" --batch -D vulnerable_db --tables</code> - List tables</li>
                <li><code>sqlmap -u "http://localhost:8080/index.php?id=1" --batch -D vulnerable_db -T users --dump</code> - Dump users table</li>
            </ul>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>