<?php
// Set the plain-text password you want to use
$plainPassword = '1234';

// Generate the hash
$hash = password_hash($plainPassword, PASSWORD_DEFAULT);

echo "Plain password: " . $plainPassword . "<br>";
echo "Hashed password: " . $hash;
?>
