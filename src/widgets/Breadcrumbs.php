<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Breadcrumbs widget.
 *
 * Manual items:
 * ```php
 * echo Breadcrumbs::widget([
 *     'links' => [
 *         ['label' => 'Home',     'url' => '/'],
 *         ['label' => 'Products', 'url' => '/products'],
 *         ['label' => 'Shoes'],   // current page — no URL
 *     ],
 * ]);
 * ```
 *
 * Auto-build from Yii2 breadcrumbs set in the view:
 * ```php
 * // In your view:
 * $this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => '/products'];
 * $this->params['breadcrumbs'][] = 'Shoes';
 *
 * // In your layout:
 * echo Breadcrumbs::widget(['useViewParams' => true]);
 * ```
 *
 * With icons:
 * ```php
 * echo Breadcrumbs::widget([
 *     'links' => [
 *         [
 *             'label'    => 'Home',
 *             'url'      => '/',
 *             'iconHtml' => '<svg xmlns="http://www.w3.org/2000/svg" ...></svg>',
 *         ],
 *         ['label' => 'Documents', 'url' => '/docs'],
 *         ['label' => 'Report'],
 *     ],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/breadcrumbs/
 */
class Breadcrumbs extends Widget
{
    /**
     * @var array Breadcrumb links.
     * Each item:
     *  - label    (string, required)  Display text
     *  - url      (string)            Link href; omit for current page
     *  - iconHtml (string)            SVG/HTML icon prepended to label
     *  - encode   (bool)              Whether to encode the label (default true)
     *  - options  (array)             Extra HTML attrs on the <a> tag
     */
    public array $links = [];

    /**
     * @var bool Read breadcrumbs from $this->view->params['breadcrumbs'].
     * Items can be strings (label only) or arrays ['label' => '', 'url' => ''].
     */
    public bool $useViewParams = false;

    /** @var string|null Home link label. Set to null to hide. */
    public ?string $homeLabel = 'Home';

    /** @var string|null Home link URL. Ignored when $homeLabel is null. */
    public ?string $homeUrl = '/';

    /**
     * @var string|null Home icon HTML.
     * Default is the standard house SVG from DaisyUI docs.
     */
    public ?string $homeIcon = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="h-4 w-4 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>';

    /** @var bool Encode labels by default */
    public bool $encodeLabels = true;

    public function run(): string
    {
        $links = $this->resolveLinks();

        if (empty($links)) {
            return '';
        }

        $this->addCssClasses('breadcrumbs', 'text-sm');

        $items = '';
        $total = count($links);

        foreach ($links as $i => $link) {
            $isCurrent = ($i === $total - 1);
            $encode    = $link['encode'] ?? $this->encodeLabels;
            $label     = $encode ? Html::encode($link['label'] ?? '') : ($link['label'] ?? '');
            $icon      = $link['iconHtml'] ?? '';
            $opts      = $link['options']  ?? [];

            $inner = $icon !== '' ? $icon . $label : $label;

            if ($isCurrent || empty($link['url'])) {
                // Current page: plain text (no link)
                $content = Html::tag('span', $inner, array_merge(['aria-current' => 'page'], $opts));
            } else {
                $content = Html::a($inner, $link['url'], $opts);
            }

            $items .= Html::tag('li', $content);
        }

        $ol   = Html::tag('ol', $items);
        return Html::tag('div', $ol, $this->options);
    }

    // -------------------------------------------------------------------------

    private function resolveLinks(): array
    {
        $links = [];

        // Home item
        if ($this->homeLabel !== null) {
            $links[] = [
                'label'    => $this->homeLabel,
                'url'      => $this->homeUrl,
                'iconHtml' => $this->homeIcon ?? '',
            ];
        }

        // View params mode
        if ($this->useViewParams) {
            $params = $this->view->params['breadcrumbs'] ?? [];
            foreach ($params as $item) {
                if (is_string($item)) {
                    $links[] = ['label' => $item];
                } elseif (is_array($item)) {
                    $links[] = $item;
                }
            }
            return $links;
        }

        // Manual links
        return array_merge($links, $this->links);
    }
}
