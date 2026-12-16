<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $container): void {
    $container->services()
        ->defaults()
            ->autowire()
            ->autoconfigure()
        ->load('WebMamba\\PassageAgent\\', '../src/')
            ->exclude([
                '../src/PassageAgentBundle.php',
                '../src/Theme.php',
                '../src/Passage/',
                '../src/Boat/BoatReading.php',
                '../src/Boat/DeadReckoning.php',
                '../src/Component/MapMarker.php',
                '../src/Component/LinkItem.php',
            ]);
};
