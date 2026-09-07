<?php
$config = [
  "host" => getenv("PROCMIS_DB_HOST") ?: "localhost",
  "username" => getenv("PROCMIS_DB_USER") ?: "root",
  "password" => getenv("PROCMIS_DB_PASSWORD") ?: "",
  "database" => getenv("PROCMIS_DB_NAME") ?: "procmis"
];

$configFile = __DIR__ . "/config.php";
if (is_file($configFile)) {
  $localConfig = require $configFile;
  if (is_array($localConfig)) {
    $config = array_merge($config, $localConfig);
  }
}

$servername = $config["host"];
$username = $config["username"];
$password = $config["password"];
$dbname = $config["database"];

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  http_response_code(500);
  $safeError = htmlspecialchars($conn->connect_error, ENT_QUOTES, "UTF-8");
  echo '<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ProcMIS Database Setup Needed</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
  <main class="container py-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4 mb-3">Database setup needed</h1>
        <p>ProcMIS is online, but it cannot connect to the MySQL database yet.</p>
        <ol>
          <li>Create a MySQL database in your hosting control panel.</li>
          <li>Import <code>database/schema.sql</code> in phpMyAdmin.</li>
          <li>Copy <code>database/config.example.php</code> to <code>database/config.php</code>.</li>
          <li>Put your hosting database host, username, password, and database name in <code>database/config.php</code>.</li>
        </ol>
        <p class="mb-0"><strong>Connection error:</strong> ' . $safeError . '</p>
      </div>
    </div>
  </main>
</body>
</html>';
  exit;
}

$conn->set_charset("utf8mb4");
?>
