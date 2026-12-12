<?php

function obtenerSaludo(string $nombre = ''): string
{
    $nombre = trim($nombre);
    if ($nombre === '') {
        return '¡Hola Mundo!';
    }
    return '¡Hola ' . $nombre . '!';
}
