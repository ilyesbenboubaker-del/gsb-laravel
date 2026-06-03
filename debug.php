<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
try {
    require __DIR__.'/../private/vendor/autoload.php';
    $app = require_once __DIR__.'/../private/bootstrap/app.php';
    echo "Laravel boot OK<br>";
    $app->handleRequest(\Illuminate\Http\Request::capture());
} catch (\Throwable $e) {
    echo "ERREUR: " . $e->getMessage() . "<br>";
    echo "Fichier: " . $e->getFile() . " ligne " . $e->getLine() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
