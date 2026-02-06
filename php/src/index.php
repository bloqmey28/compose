<!DOCTYPE html>
<html>
<head>
    <title>Contact List</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; justify-content: center; padding-top: 50px; background-color: #f0f2f5; color: #333; }
        .container { width: 100%; max-width: 900px; padding: 20px; }
        h1 { text-align: center; color: #2c3e50; margin-bottom: 30px; }
        table { border-collapse: separate; border-spacing: 0; width: 100%; background: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-radius: 10px; overflow: hidden; }
        th, td { padding: 16px 20px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #34495e; color: white; font-weight: 600; text-transform: uppercase; font-size: 0.85em; letter-spacing: 0.05em; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: #f8f9fa; }
        tr:first-child td { font-weight: bold; background-color: #e8f4ff; } /* Highlight first user */
    </style>
</head>
<body>
<div class="container">
    <h1>Contactos</h1>
    <?php
    $host = 'db';
    $user = getenv('MYSQL_USER');
    $pass = getenv('MYSQL_PASSWORD');
    $db = getenv('MYSQL_DATABASE');

    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        die("<div style='color: red; text-align: center;'>Connection failed: " . $conn->connect_error . "</div>");
    }

    $sql = "SELECT name, phone, email FROM contacts";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table><thead><tr><th>Nombre</th><th>Teléfono</th><th>Email</th></tr></thead><tbody>";
        while($row = $result->fetch_assoc()) {
            echo "<tr><td>" . htmlspecialchars($row["name"]). "</td><td>" . htmlspecialchars($row["phone"]). "</td><td>" . htmlspecialchars($row["email"]). "</td></tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "<p style='text-align: center;'>No contacts found</p>";
    }
    $conn->close();
    ?>
</div>
</body>
</html>
