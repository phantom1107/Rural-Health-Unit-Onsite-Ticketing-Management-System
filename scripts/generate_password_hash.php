<?php
// Generate the correct Argon2id hash for password "admin"
$password = 'admin';
$hash = password_hash($password, PASSWORD_ARGON2ID, [
    'memory_cost' => 65536,
    'time_cost' => 4,
    'threads' => 3,
]);

echo "Password: " . $password . "\n";
echo "Hash: " . $hash . "\n\n";

// Verify it works
$test = password_verify($password, $hash);
echo "Verification test: " . ($test ? "✓ PASS" : "✗ FAIL") . "\n\n";

// Output the SQL statement
echo "=== Copy and run this SQL in phpMyAdmin ===\n\n";
echo "UPDATE users SET password = '" . addslashes($hash) . "' WHERE email = 'admin@rhu-nagcarlan.com';\n";
?>
