<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Bottom Navigation widget.
 *
 * Mobile-style fixed bottom navigation bar.
 *
 * ```php
 * echo BottomNav::widget([
 *     'items' => [
 *         [
 *             'label'  => 'Home',
 *             'url'    => '/',
 *             'icon'   => '<svg ...></svg>',
 *             'active' => true,
 *         ],
 *         [
 *             'label' => 'Search',
 *             'url'   => '/search',
 *             'icon'  => '<svg ...></svg>',
 *         ],
 *         [
 *             'label' => 'Profile',
 *             'url'   => '/profile',
 *             'icon'  => '<svg ...></svg>',
 *         ],
 *     ],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/bottom-navigation/
 */
class BottomNav extends Widget
{
    /**
     * @var array Navigation items.
     * Each item:
     *  - label   (string)  Label text below the icon
     *  - url     (string)  Link href
     *  - icon    (string)  SVG/HTML icon
     *  - active  (bool)    Highlight as current
     *  - badge   (string)  Badge HTML positioned over icon
     *  - color   (string)  Active color: btm-nav-primary | btm-nav-secondary | etc.
     *  - options (array)   Extra HTML attrs on the <a> element
     */
    public array $items = [];

    /** @var bool Fix to the bottom of the viewport */
    public bool $fixed = true;

    /** @var string Size modifier: btm-nav-xs | btm-nav-sm | btm-nav-md | btm-nav-lg */
    public string $size = '';

    /** @var bool Encode labels */
    public bool $encodeLabels = true;

    public function run(): string
    {
        $classes = array_filter([
            'btm-nav',
            $this->size,
            $this->fixed ? 'fixed bottom-0 left-0 right-0 z-50' : '',
        ]);

        $this->addCssClasses(...$classes);

        $html = '';
        foreach ($this->items as $item) {
            $label   = $this->encodeLabels ? Html::encode($item['label'] ?? '') : ($item['label'] ?? '');
            $url     = $item['url']     ?? '#';
            $icon    = $item['icon']    ?? '';
            $badge   = $item['badge']   ?? '';
            $active  = !empty($item['active']);
            $color   = $item['color']   ?? '';
            $opts    = $item['options'] ?? [];

            $itemClasses = array_filter([$active ? 'active' : '', $color]);
            Html::addCssClass($opts, $itemClasses);

            $iconWrap = $badge !== ''
                ? Html::tag('div', $icon . $badge, ['class' => 'indicator'])
                : $icon;

            $inner  = $iconWrap;
            $inner .= Html::tag('span', $label, ['class' => 'btm-nav-label']);

            $html .= Html::a($inner, $url, $opts);
        }

        return Html::tag('div', $html, $this->options);
    }
}
