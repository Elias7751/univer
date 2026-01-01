<?php
require 'includes/functions.php';
$stmt = $conn->query("SHOW CREATE TABLE ratings");
print_r($stmt->fetch(PDO::FETCH_ASSOC));
?>
