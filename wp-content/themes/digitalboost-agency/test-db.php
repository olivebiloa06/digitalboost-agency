<?php

global $wpdb;

echo "<pre>";

echo "Base : " . $wpdb->dbname . "<br>";
echo "Préfixe : " . $wpdb->prefix . "<br>";

$tables = $wpdb->get_results("SHOW TABLES");

print_r($tables);

echo "</pre>";

      ?>