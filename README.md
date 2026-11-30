# Qoliber Agent Readiness Markdown

[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE.md) [![Packagist](https://img.shields.io/packagist/v/qoliber/agent-readiness-markdown.svg)](https://packagist.org/packages/qoliber/agent-readiness-markdown)

`qoliber/agent-readiness-markdown` adds the Agent Readiness search discovery metadata to the storefront Markdown pages that `qoliber/markdown-content` serves. It has no settings of its own: it follows the Agent Readiness search and Markdown Content settings of each store view.

Requires PHP 8.3 or later, `qoliber/agent-readiness` and `qoliber/markdown-content`. It is part of the `qoliber/ai-readiness-suite` metapackage.

```sh
composer require qoliber/agent-readiness-markdown
bin/magento module:enable Qoliber_AgentReadinessMarkdown
bin/magento setup:upgrade
```

## Contributing

Issues and pull requests are welcome at [github.com/qoliber/agent-readiness-markdown](https://github.com/qoliber/agent-readiness-markdown). See [CONTRIBUTING.md](CONTRIBUTING.md); [AGENTS.md](AGENTS.md) has the same guidance for AI coding agents.

## Security

Report vulnerabilities privately as described in [SECURITY.md](SECURITY.md), never in a public issue.

## License

[MIT](LICENSE.md) © Qoliber. Commercial support and custom work: [qoliber.com](https://qoliber.com).
