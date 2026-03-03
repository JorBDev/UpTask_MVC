<?php

function debuguear(): string {
    $variables = func_get_args();
    foreach ($variables as $valor) {
        echo "<pre>";
        var_dump($valor);
        echo "</pre>";
    }
    exit;
}

// Escapa / Sanitizar el HTML
function s($html) : string {
    $s = htmlspecialchars($html);
    return $s;
}

// Función que revisa que el usuario este autenticado
function isAuth() : void {
    if(!isset($_SESSION['login'])) {
        header('Location: /');
    }
}
