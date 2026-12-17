<?php

declare(strict_types=1);

namespace WebMamba\PassageAgent\Tests;

use Crew\Cockpit\Component\AgentComponents;
use Crew\Harness\Agent\AgentRegistry;
use Crew\Harness\Harness;
use Crew\Harness\RunInput;
use Crew\Harness\Tool\Display;
use Crew\Harness\Tool\ToolboxBuilder;
use Crew\State\Repository\SharedStatesRepository;
use Symfony\AI\Agent\MessageStore\ManagedMessageStoreInterface;
use Symfony\AI\Agent\MessageStore\MessageStoreInterface;
use Symfony\AI\Platform\Message\Message;
use Symfony\AI\Platform\Message\MessageBag;
use Symfony\AI\Platform\Metadata\Metadata;
use Symfony\AI\Platform\Result\Stream\Delta\DeltaInterface;
use Symfony\AI\Platform\Result\Stream\Delta\TextDelta;
use Symfony\AI\Platform\Result\Stream\Delta\ToolCallComplete;
use Symfony\AI\Platform\Result\ToolCall;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;
use WebMamba\PassageAgent\Tests\Fixtures\ScriptedPlatform;

final class PassageAgentTest extends WebTestCase
{
    private KernelBrowser $client;

    private UuidV7 $conversation;

    protected static function getKernelClass(): string
    {
        return TestKernel::class;
    }

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->client->disableReboot();
        (new CommandTester((new Application(self::$kernel ?? throw new \LogicException('No kernel.')))->find('crew:setup')))->execute([]);
        $store = self::getContainer()->get(MessageStoreInterface::class);
        self::assertInstanceOf(ManagedMessageStoreInterface::class, $store);
        ScriptedPlatform::$rounds = [];
        ScriptedPlatform::$calls = [];
        $this->conversation = Uuid::v7();
    }

    public function testCrewFindsPassageAgentInItsPackage(): void
    {
        $agents = self::getContainer()->get(AgentRegistry::class);
        self::assertInstanceOf(AgentRegistry::class, $agents);

        $passage = $agents->find('passage');

        self::assertSame('Passage Agent', $passage?->name);
        self::assertSame(['add_waypoint', 'remove_waypoint', 'predict_position', 'get_forecast', 'reserve_mooring', 'set_theme'], $passage->tools);
    }

    public function testTheModelIsOfferedItsToolsCardsAndNotItsStates(): void
    {
        $this->ask('Hello', [[new TextDelta('Ahoy.')]]);

        $tools = ScriptedPlatform::$calls[0]['options']['tools'] ?? [];
        self::assertIsArray($tools);
        $offered = [];
        foreach ($tools as $tool) {
            self::assertIsArray($tool);
            $function = $tool['function'] ?? $tool;
            self::assertIsArray($function);
            self::assertIsString($function['name'] ?? null);
            $offered[] = $function['name'];
        }
        sort($offered);

        self::assertSame(['add_waypoint', 'get_forecast', 'predict_position', 'remove_waypoint', 'render_link_list', 'render_map', 'render_sea_state', 'reserve_mooring', 'set_theme'], $offered);
    }

    public function testThePassageTheAgentPlansIsKeptAsThePlanTheSkipperSees(): void
    {
        $this->ask('Plan Panama to the Galápagos', [
            [new ToolCallComplete([
                new ToolCall('call_1', 'add_waypoint', ['name' => 'Balboa, Panama', 'latitude' => 8.9167, 'longitude' => -79.5333]),
                new ToolCall('call_2', 'add_waypoint', ['name' => 'Wreck Bay, San Cristóbal', 'latitude' => -0.9, 'longitude' => -89.6167, 'note' => 'Clear in here']),
            ])],
            [new TextDelta('Two legs.')],
        ]);

        self::assertSame(['waypoints' => [
            ['name' => 'Balboa, Panama', 'lat' => 8.9167, 'lng' => -79.5333, 'note' => ''],
            ['name' => 'Wreck Bay, San Cristóbal', 'lat' => -0.9, 'lng' => -89.6167, 'note' => 'Clear in here'],
        ]], $this->kept()['plan'] ?? null);
    }

    public function testNightWatchLightsTheZoneRedAndLeavesTheCockpitAlone(): void
    {
        $this->ask('We are on night watch', [
            [new ToolCallComplete([new ToolCall('call_1', 'set_theme', ['theme' => 'night'])])],
            [new TextDelta('Red light on.')],
        ]);

        $page = $this->client->request('GET', '/passage/'.$this->conversation->toRfc4122());

        self::assertSame(['name' => 'night'], $this->kept()['theme'] ?? null);
        self::assertCount(1, $page->filter('.passage.passage--night'));
        self::assertStringNotContainsString('night', (string) $page->filter('body')->attr('class'));
    }

    public function testThePlotterFillsTheZoneUnderAChatOfGlassAndTheZoneOffersTheBrowsersTools(): void
    {
        $page = $this->client->request('GET', '/passage');

        self::assertResponseIsSuccessful();
        self::assertCount(1, $page->filter('.crew-agent-surface > .passage .passage-plotter'));
        self::assertCount(0, $page->filter('.passage .crew-chat'));
        self::assertCount(1, $page->filter('.crew-zone.crew-zone--overlay-right.crew-zone--translucent > .crew-chat-dock .crew-chat'));
        self::assertMatchesRegularExpression('#/frontend_tools-[\w-]+\.js$#', (string) $page->filter('.crew-zone')->attr('data-webmamba--crew-cockpit--zone-frontend-value'));
    }

    public function testThePlotterShowsTheLegsOfThePlan(): void
    {
        $this->ask('Plan it', [
            [new ToolCallComplete([
                new ToolCall('call_1', 'add_waypoint', ['name' => 'Balboa', 'latitude' => 8.9167, 'longitude' => -79.5333]),
                new ToolCall('call_2', 'add_waypoint', ['name' => 'San Cristóbal', 'latitude' => -0.9, 'longitude' => -89.6167]),
            ])],
            [new TextDelta('Done.')],
        ]);

        $page = $this->client->request('GET', '/passage/'.$this->conversation->toRfc4122());

        self::assertSame(['Balboa', 'San Cristóbal'], $page->filter('.passage-waypoint-name')->each(static fn ($name): string => $name->text()));
        self::assertMatchesRegularExpression('/^\d+ nm · [\d.]+ days$/', $page->filter('.passage-leg')->text());
    }

    public function testTheChartCardShowsItsMarkers(): void
    {
        $display = $this->toolbox()->execute(new ToolCall('call_1', 'render_map', [
            'centerLat' => -9.8, 'centerLng' => -139.0, 'zoom' => 8,
            'markers' => [['lat' => -9.8, 'lng' => -139.03, 'title' => 'Atuona, Hiva Oa']],
        ]))->getResult();

        self::assertInstanceOf(Display::class, $display);
        self::assertSame('Showed the chart to the skipper.', (string) $display);
        self::assertStringContainsString('Atuona, Hiva Oa', \is_string($display->content['html'] ?? null) ? $display->content['html'] : '');
    }

    public function testTheSeaStateCardIsGivenOnlyAPlaceAndAPosition(): void
    {
        $components = self::getContainer()->get(AgentComponents::class);
        self::assertInstanceOf(AgentComponents::class, $components);

        self::assertSame(['placeName', 'latitude', 'longitude'], array_keys($components->named('PassageAgent:SeaState')?->parameters['properties'] ?? []));
    }

    /**
     * @param list<list<DeltaInterface>> $rounds
     */
    private function ask(string $message, array $rounds): void
    {
        ScriptedPlatform::$rounds = $rounds;
        $harness = self::getContainer()->get(Harness::class);
        self::assertInstanceOf(Harness::class, $harness);

        iterator_to_array($harness->run(new RunInput('passage', new MessageBag(Message::ofUser($message)), new Metadata(['conversation' => $this->conversation->toRfc4122()]))), false);
    }

    /**
     * @return array<string, mixed>
     */
    private function kept(): array
    {
        $repository = self::getContainer()->get(SharedStatesRepository::class);
        self::assertInstanceOf(SharedStatesRepository::class, $repository);

        return $repository->of($this->conversation);
    }

    private function toolbox(): \Symfony\AI\Agent\Toolbox\ToolboxInterface
    {
        $builder = self::getContainer()->get(ToolboxBuilder::class);
        $agents = self::getContainer()->get(AgentRegistry::class);
        self::assertInstanceOf(ToolboxBuilder::class, $builder);
        self::assertInstanceOf(AgentRegistry::class, $agents);

        return $builder->build($agents->find('passage') ?? self::fail('No Passage Agent.'));
    }
}
