<?php

declare(strict_types=1);

/*
 *
 * (c) Mathis Vincent <contact@mathis-vincent.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 */

namespace MathisVincent\UiKitBundle;

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

/**
 * Registers the UI kit: Twig layouts under the `@UiKit` namespace, the `cardList`,
 * `chart` and `dataTable` translation domains, and the assets shipped in `public/`
 * (published to `public/bundles/uikit` by `assets:install`).
 */
class UiKitBundle extends AbstractBundle
{
    /** The bundle root is one level above src/, so templates/, translations/ and public/ are found. */
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->scalarNode('asset_path')
                    ->defaultValue('bundles/uikit')
                    ->info('Public base path of the kit assets, as published by `bin/console assets:install`.')
                ->end()
                ->scalarNode('stimulus_prefix')
                    ->defaultValue('generic--')
                    ->info('Prefix of the Stimulus controller names (generic--datatables, generic--chart, ...).')
                ->end()
                ->scalarNode('base_layout')
                    ->defaultValue('@UiKit/layout/app.html.twig')
                    ->info('Layout the full-page CardList layout extends. Point it at your own application layout.')
                ->end()
            ->end()
        ;
    }

    /**
     * @param array{asset_path: string, stimulus_prefix: string, base_layout: string} $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $builder->setParameter('ui_kit.asset_path', rtrim($config['asset_path'], '/'));
        $builder->setParameter('ui_kit.stimulus_prefix', $config['stimulus_prefix']);
        $builder->setParameter('ui_kit.base_layout', $config['base_layout']);

        $container->import('../config/services.php');
    }
}
