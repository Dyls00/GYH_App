<?php
// rector.php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Symfony\Set\SymfonySetList;

return static function (RectorConfig $rectorConfig): void {
    // dossier à scanner
    $rectorConfig->paths([
        __DIR__ . '/src/Controller',
    ]);

    // appliquer le set Symfony 6 upgrade
    $rectorConfig->sets([
        SymfonySetList::SYMFONY_60, // upgrade vers Symfony 6
    ]);

    // optional: pour convertir toutes les annotations en Attributes
    $rectorConfig->rule(\Rector\Symfony\Rector\Class_\AnnotationToAttributeRector::class);
};