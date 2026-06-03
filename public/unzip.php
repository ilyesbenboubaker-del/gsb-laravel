<?php
$zip = new ZipArchive;
if ($zip->open(__DIR__.'/../private/vendor.zip') === TRUE) {
    $zip->extractTo(__DIR__.'/../private/');
    $zip->close();
    echo "OK - décompressé. Supprime maintenant vendor.zip et ce fichier unzip.php.";
} else {
    echo "Erreur ouverture ZIP";
}
