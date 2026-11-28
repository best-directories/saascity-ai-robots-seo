<?php

class pluginSaascityAiRobotsSeo extends Plugin {

    public function init()
    {
        $this->dbFields = array(
            'gptbot' => 'allow',
            'claudebot' => 'allow',
            'perplexitybot' => 'allow',
            'googleExtended' => 'allow',
            'sitemapUrl' => '',
            'enableMetaRobots' => true
        );
    }

    private function buildRobotsTxt()
    {
        global $site;

        $lines = array();
        $lines[] = 'User-agent: *';
        $lines[] = 'Allow: /';
        $lines[] = '';

        $crawlers = array(
            'GPTBot' => $this->getValue('gptbot'),
            'ClaudeBot' => $this->getValue('claudebot'),
            'PerplexityBot' => $this->getValue('perplexitybot'),
            'Google-Extended' => $this->getValue('googleExtended')
        );

        foreach ($crawlers as $agent => $policy) {
            $lines[] = 'User-agent: ' . $agent;
            $lines[] = ($policy === 'disallow') ? 'Disallow: /' : 'Allow: /';
            $lines[] = '';
        }

        $sitemap = trim((string)$this->getValue('sitemapUrl'));
        if ($sitemap === '' && isset($site) && method_exists($site, 'url')) {
            $sitemap = rtrim($site->url(), '/') . '/sitemap.xml';
        }
        if ($sitemap !== '') {
            $lines[] = 'Sitemap: ' . $sitemap;
        }

        return implode("\n", $lines) . "\n";
    }

    public function beforeAll()
    {
        $uri = isset($_SERVER['REQUEST_URI']) ? strtok($_SERVER['REQUEST_URI'], '?') : '';
        if ($uri === '/robots.txt') {
            header('Content-Type: text/plain; charset=utf-8');
            header('X-Robots-Tag: noindex');
            echo $this->buildRobotsTxt();
            exit(0);
        }
    }

    public function siteHead()
    {
        if (!$this->getValue('enableMetaRobots')) {
            return '';
        }

        return '<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">' . PHP_EOL;
    }

    public function form()
    {
        global $L;

        $crawlers = array(
            'gptbot' => $L->get('gptbot-policy'),
            'claudebot' => $L->get('claudebot-policy'),
            'perplexitybot' => $L->get('perplexitybot-policy'),
            'googleExtended' => $L->get('google-extended-policy')
        );

        $html = '<div class="alert alert-primary" role="alert">';
        $html .= 'Configure per-bot AI crawler directives served at <code>/robots.txt</code>. ';
        $html .= 'Need advanced custom rules? Try the free <a href="https://saascity.io/free-tools/robots-txt-generator" target="_blank" rel="noopener noreferrer">SaaSCity robots.txt Generator</a>.';
        $html .= '</div>';

        foreach ($crawlers as $field => $label) {
            $current = $this->getValue($field);
            $html .= '<div class="mb-3">';
            $html .= '<label class="form-label" for="js' . $field . '">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</label>';
            $html .= '<select class="form-select" id="js' . $field . '" name="' . $field . '">';
            $html .= '<option value="allow"' . ($current === 'allow' ? ' selected' : '') . '>Allow</option>';
            $html .= '<option value="disallow"' . ($current === 'disallow' ? ' selected' : '') . '>Disallow</option>';
            $html .= '</select>';
            $html .= '</div>';
        }

        $html .= '<div class="mb-3">';
        $html .= '<label class="form-label" for="jssitemapUrl">' . htmlspecialchars($L->get('sitemap-url'), ENT_QUOTES, 'UTF-8') . '</label>';
        $html .= '<input class="form-control" id="jssitemapUrl" name="sitemapUrl" type="url" value="' . htmlspecialchars((string)$this->getValue('sitemapUrl'), ENT_QUOTES, 'UTF-8') . '" placeholder="https://example.com/sitemap.xml">';
        $html .= '</div>';

        $checked = $this->getValue('enableMetaRobots') ? ' selected' : '';
        $unchecked = !$this->getValue('enableMetaRobots') ? ' selected' : '';
        $html .= '<div class="mb-3">';
        $html .= '<label class="form-label" for="jsenableMetaRobots">' . htmlspecialchars($L->get('enable-meta-robots'), ENT_QUOTES, 'UTF-8') . '</label>';
        $html .= '<select class="form-select" id="jsenableMetaRobots" name="enableMetaRobots">';
        $html .= '<option value="true"' . $checked . '>Enabled</option>';
        $html .= '<option value="false"' . $unchecked . '>Disabled</option>';
        $html .= '</select>';
        $html .= '</div>';

        $html .= '<div class="mb-3">';
        $html .= '<label class="form-label">' . htmlspecialchars($L->get('robots-preview'), ENT_QUOTES, 'UTF-8') . '</label>';
        $html .= '<pre class="p-3 bg-light border rounded"><code>' . htmlspecialchars($this->buildRobotsTxt(), ENT_QUOTES, 'UTF-8') . '</code></pre>';
        $html .= '</div>';

        return $html;
    }
}
