<?php


try{
    $db = mysqli_connect('localhost', 'root', 'jorge123', 'uptask_mvc');

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    echo "Error: No se pudo conectar a MySQL.";
    echo "errno de depuración: " . mysqli_connect_errno();
    echo "error de depuración: " . mysqli_connect_error();
    exit;
}
