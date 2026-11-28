# AI Robots & SEO for Bludit

A clean, zero-dependency Bludit plugin that serves a configurable `/robots.txt` with explicit per-crawler directives for modern AI search and LLM crawlers (`GPTBot`, `ClaudeBot`, `PerplexityBot`, `Google-Extended`), declares your XML sitemap, and optionally adds a rich-snippet `meta[name="robots"]` tag to `<head>`.

## Features

- Individual Allow / Disallow controls for `GPTBot`, `ClaudeBot`, `PerplexityBot`, and `Google-Extended`.
- Automatic `Sitemap:` directive pointing to your Bludit `sitemap.xml` (or a custom URL).
- Live preview of the generated `robots.txt` inside the Bludit admin panel.
- Optional `<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">` output in `siteHead()`.
- Zero external dependencies and MIT licensed.

## Installation

1. Download `saascity-ai-robots-seo-1.0.0.zip` from the [Releases](https://github.com/best-directories/saascity-ai-robots-seo/releases) page.
2. Extract into `bl-plugins/saascity-ai-robots-seo/`.
3. Enable **AI Robots & SEO** in the Bludit admin dashboard under **Plugins**.

## Related Free Tool

Generate extended multi-bot `robots.txt` templates online at [saascity.io/free-tools/robots-txt-generator](https://saascity.io/free-tools/robots-txt-generator).

## License

MIT — see [LICENSE](LICENSE).
