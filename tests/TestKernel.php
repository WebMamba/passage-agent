<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Tests;

use Crew\Chat\CrewChatBundle;
use Crew\Cockpit\CrewCockpitBundle;
use Crew\Conversation\CrewConversationBundle;
use Crew\HarnessBundle\CrewHarnessBundle;
use Crew\Interrupt\CrewInterruptBundle;
use Crew\State\CrewStateBundle;
use Doctrine\Bundle\DoctrineBundle\DoctrineBundle;
use Psr\Log\NullLogger;
use Symfony\AI\Agent\Bridge\Doctrine\DoctrineDbalMessageStore;
use Symfony\AI\Platform\Platform;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;
use Symfony\UX\LiveComponent\LiveComponentBundle;
use Symfony\UX\Map\UXMapBundle;
use Symfony\UX\StimulusBundle\StimulusBundle;
use Symfony\UX\TwigComponent\TwigComponentBundle;
use WebMamba\PassageAgent\PassageAgentBundle;
use WebMamba\PassageAgent\Tests\Fixtures\ScriptedPlatform;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

final class TestKernel extends Kernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new TwigBundle();
        yield new StimulusBundle();
        yield new TwigComponentBundle();
        yield new LiveComponentBundle();
        yield new UXMapBundle();
        yield new DoctrineBundle();
        yield new CrewHarnessBundle();
        yield new CrewConversationBundle();
        yield new CrewStateBundle();
        yield new CrewInterruptBundle();
        yield new CrewChatBundle();
        yield new CrewCockpitBundle();
        yield new PassageAgentBundle();
    }

    public function getProjectDir(): string
    {
        return __DIR__;
    }

    public function getCacheDir(): string
    {
        return $this->varDir().'/cache';
    }

    public function getLogDir(): string
    {
        return $this->varDir().'/log';
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'test' => true,
            'secret' => 'test',
            'http_method_override' => false,
            'asset_mapper' => ['paths' => [__DIR__.'/Fixtures' => ''], 'importmap_path' => __DIR__.'/Fixtures/importmap.php'],
            'http_client' => ['mock_response_factory' => 'test.http_responses'],
        ]);
        $container->extension('twig_component', ['anonymous_template_directory' => 'components/']);
        $container->extension('ux_map', ['renderer' => 'leaflet://default']);
        $container->extension('crew_harness', [
            'agents' => [],
            'platform' => 'test.platform',
            'model' => 'mock-default',
            'message_store' => 'test.message_store',
        ]);
        $container->extension('doctrine', [
            'dbal' => ['url' => 'sqlite:///:memory:'],
            'orm' => [],
        ]);

        $services = $container->services()->defaults()->autowire()->autoconfigure();
        $services->set('logger', NullLogger::class);
        $services->set('test.platform', Platform::class)->factory([ScriptedPlatform::class, 'create']);
        $services->set('test.http_responses', \ArrayIterator::class)->public();
        $services->set('test.message_store', DoctrineDbalMessageStore::class)->autowire(false)->args(['messages', service('doctrine.dbal.default_connection')])->public();
    }

    protected function configureRoutes(RoutingConfigurator $routes): void
    {
        $routes->import(__DIR__.'/../vendor/webmamba/crew-cockpit/config/routes.php');
        $routes->import(__DIR__.'/../vendor/webmamba/crew-harness-bundle/config/routes.php');
        $routes->import(__DIR__.'/../vendor/symfony/ux-live-component/config/routes.php')->prefix('/_components');
    }

    private function varDir(): string
    {
        return sys_get_temp_dir().'/passage-agent/'.hash('xxh3', (string) (new \ReflectionClass(Kernel::class))->getFileName());
    }
}
