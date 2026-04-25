<?php

$nombre = $_POST ['nombre'];
$password = $_POST ['password'];

if($nombre == "admin"){
    if ($password == "admin"){
        echo "Hola " . $nombre . ". Acceso correcto.";
    }
}

else{
    echo "Hola " . $nombre . ". Usuario o contraseña incorrectos.";
}