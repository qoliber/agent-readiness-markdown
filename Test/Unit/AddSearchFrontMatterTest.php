<?php
declare(strict_types=1);

namespace Qoliber\AgentReadinessMarkdown\Test\Unit;

use PHPUnit\Framework\TestCase;
use Qoliber\AgentReadiness\Model\Discovery\Discovery;
use Qoliber\AgentReadiness\Model\Discovery\SearchAdvertisement;
use Qoliber\AgentReadinessMarkdown\Plugin\AddSearchFrontMatter;
use Qoliber\MarkdownContent\Model\Conversion\FrontMatter;
use Qoliber\MarkdownContent\Model\Conversion\PageMetadata;

final class AddSearchFrontMatterTest extends TestCase
{
    protected function setUp(): void
    {
        if (!class_exists(FrontMatter::class) || !class_exists(AddSearchFrontMatter::class)) {
            self::markTestSkipped('Install Markdown Content and its Agent Readiness adapter in this Magento installation.');
        }
    }

    public function testMergesIntoTheNativeMetadataBlock(): void
    {
        $renderer = new FrontMatter();
        $frontMatter = $renderer->render(new PageMetadata(title: 'Product', description: 'Public summary'), '');
        $plugin = $this->plugin();
        $result = $plugin->afterRender($renderer, $frontMatter);
        self::assertSame(<<<'YAML'
---
title: "Product"
description: "Public summary"
agent:
  instructions: "Search public storefront products and pages by keyword."
  endpoint: "https://store.example/de/.well-known/search?q={query}"
  method: "GET"
  documentation: "https://store.example/de/llms.txt"
---
YAML, $result);
        self::assertSame($result, $plugin->afterRender($renderer, $result));
    }

    public function testPreservesNativeMetadataWhenSearchIsDisabled(): void
    {
        $renderer = new FrontMatter();
        $frontMatter = $renderer->render(new PageMetadata(title: 'Page'), '');
        self::assertSame($frontMatter, $this->plugin(searchEnabled: false)->afterRender($renderer, $frontMatter));
    }

    public function testCreatesOneSafeHeaderWhenTheNativeDocumentHasNoMetadata(): void
    {
        $base = "https://store.example/zażółć🌻\"\\\r\n---\nother: value\u{0085}\x7F";
        $markdown = $this->plugin($base)->afterRender(new FrontMatter(), '');
        self::assertStringStartsWith("---\nagent:\n", $markdown);
        self::assertStringEndsWith("\n---", $markdown);
        self::assertSame(2, preg_match_all('/^---$/m', $markdown));
        self::assertStringContainsString('zażółć🌻', $markdown);
        self::assertStringNotContainsString("\nother:", $markdown);
        self::assertStringNotContainsString("\u{0085}", $markdown);
        self::assertStringNotContainsString("\x7f", $markdown);

        preg_match('/^  endpoint: (.+)$/m', $markdown, $matches);
        self::assertSame(
            $base . '/.well-known/search?q={query}',
            json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR)
        );
    }

    private function plugin(
        string $base = 'https://store.example/de',
        bool $searchEnabled = true
    ): AddSearchFrontMatter {
        $discovery = $this->createStub(Discovery::class);
        $discovery->method('isAvailable')->willReturnMap([[Discovery::SEARCH, $searchEnabled]]);
        $discovery->method('url')->willReturnCallback(static fn (string $path): string => $base . $path);
        return new AddSearchFrontMatter(new SearchAdvertisement($discovery));
    }
}
