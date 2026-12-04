<?php declare(strict_types=1);

namespace Danilovl\ObjectToArrayTransformBundle\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;
use Symfony\Component\Config\FileLocator;

class ObjectToArrayTransformExtension extends Extension
{
    private const string DIR_CONFIG = '/../Resources/config';

    public function load(array $configs, ContainerBuilder $container): void
    {
        $configDir = __DIR__ . self::DIR_CONFIG;
        $loader = new YamlFileLoader($container, new FileLocator($configDir));
        $loader->load('services.yaml');
    }
}
