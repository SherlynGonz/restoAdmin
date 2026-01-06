<?php
$contrasena_plana = "1234";

$contrasena_hashed = password_hash($contrasena_plana, PASSWORD_BCRYPT);

// Mostrar la contraseña 
echo "Contraseña hasheada: " . $contrasena_hashed . "\n";

