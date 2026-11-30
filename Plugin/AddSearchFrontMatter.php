<?php
declare(strict_types=1);

namespace Qoliber\AgentReadinessMarkdown\Plugin;

use Qoliber\AgentReadiness\Model\Discovery\SearchAdvertisement;
use Qoliber\MarkdownContent\Model\Conversion\FrontMatter;

class AddSearchFrontMatter
{
    public function __construct(private readonly SearchAdvertisement $advertisement)
    {
    }

    public function afterRender(FrontMatter $subject, string $frontMatter): string
    {
        $metadata = $this->advertisement->getMetadata();
        if ($metadata === []) {
            return $frontMatter;
        }
        if ($frontMatter !== '' && (
            !str_starts_with($frontMatter, "---\n") || !str_ends_with($frontMatter, "\n---")
            || preg_match('/^(?:agent|"agent"|\'agent\')\h*:/m', $frontMatter)
        )) {
            return $frontMatter;
        }

        $agent = "agent:\n";
        foreach ($metadata as $name => $value) {
            $agent .= '  ' . $name . ': ' . $this->quote($value) . "\n";
        }

        return ($frontMatter === '' ? "---\n" : substr($frontMatter, 0, -3)) . $agent . '---';
    }

    private function quote(string $value): string
    {
        $quoted = json_encode(
            $value,
            JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        // JSON escapes the common control characters. Escape DEL and the C1 controls for YAML too.
        return (string) preg_replace_callback(
            '/[\x{007f}-\x{009f}]/u',
            static fn (array $match): string => sprintf('\\u%04x', mb_ord($match[0], 'UTF-8')),
            $quoted
        );
    }
}
