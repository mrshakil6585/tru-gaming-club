<?php
require 'config/db.php';
$result = $conn->query("SELECT COUNT(*) AS total FROM users");
echo "Connected! Users in database: " . $result->fetch_assoc()['total'];