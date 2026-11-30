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

namespace MathisVincent\UiKitBundle\DevApp;

use MathisVincent\UiKitBundle\UiKitBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Bundle\WebProfilerBundle\WebProfilerBundle;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;
use Symfony\UX\StimulusBundle\StimulusBundle;
use Symfony\WebpackEncoreBundle\WebpackEncoreBundle;

/**
 * Micro-kernel of the development playground.
 *
 * It exists only to render the kit in a browser while working on it: it is declared in
 * `autoload-dev`, so it is never autoloaded in a project that installs the bundle, and the
 * whole `dev-app/` directory is `export-ignore`d, so it is not even present in the archive
 * Composer downloads.
 */
class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new TwigBundle();
        yield new StimulusBundle();
        yield new WebpackEncoreBundle();
        yield new UiKitBundle();

        if ($this->isDebug() && class_exists(WebProfilerBundle::class)) {
            yield new WebProfilerBundle();
        }
    }

    public function getProjectDir(): string
    {
        return \dirname(__DIR__);
    }

    private function configureContainer(ContainerBuilder $container, LoaderInterface $loader): void
    {
        $loader->load($this->getProjectDir().'/config/packages/*.yaml', 'glob');

        $container->register(Controller\DemoController::class, Controller\DemoController::class)
            ->setAutowired(true)
            ->setAutoconfigured(true)
            ->setPublic(true)
        ;
    }

    private function configureRoutes(RoutingConfigurator $routes): void
    {
        $routes->import(Controller\DemoController::class, 'attribute');

        if ($this->isDebug() && class_exists(WebProfilerBundle::class)) {
            // Symfony 8 dropped the XML routing loader; the profiler ships PHP equivalents since 7.3.
            $routingDir = \dirname((new \ReflectionClass(WebProfilerBundle::class))->getFileName()).'/Resources/config/routing';
            $ext = is_file($routingDir.'/wdt.php') ? 'php' : 'xml';

            $routes->import("@WebProfilerBundle/Resources/config/routing/wdt.{$ext}")->prefix('/_wdt');
            $routes->import("@WebProfilerBundle/Resources/config/routing/profiler.{$ext}")->prefix('/_profiler');
        }
    }
}
