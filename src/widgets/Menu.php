<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Menu widget.
 *
 * Standalone vertical/horizontal navigation menu.
 *
 * ```php
 * echo Menu::widget([
 *     'items' => [
 *         ['label' => 'Home',     'url' => '/'],
 *         ['label' => 'About',    'url' => '/about'],
 *         '-',  // divider
 *         [
 *             'label' => 'Admin',
 *             'items' => [
 *                 ['label' => 'Users',    'url' => '/admin/users'],
 *                 ['label' => 'Settings', 'url' => '/admin/settings'],
 *             ],
 *         ],
 *     ],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/menu/
 */
class Menu extends Widget
{
    /**
     * @var array Menu items.
     * Each item:
     *  - label   (string)  Display text
     *  - url     (string)  Link href ('#' if omitted)
     *  - icon    (string)  HTML icon prepended to label
     *  - active  (bool)    Highlight as current
     *  - disabled (bool)   Grey out item
     *  - items   (array)   Sub-menu items (same structure, recursive)
     *  - options (array)   Extra HTML attrs on the <a> tag
     * Use the string '-' for a divider.
     */
    public array $items = [];

    /** @var bool Horizontal layout */
    public bool $horizontal = false;

    /** @var bool Compact size */
    public bool $compact = false;

    /** @var bool Add rounded bg */
    public bool $rounded = true;

    /** @var bool Encode labels */
    public bool $encodeLabels = true;

    public function run(): string
    {
        $classes = array_filter([
            'menu',
            'bg-base-200',
            $this->rounded    ? 'rounded-box'    : '',
            $this->horizontal ? 'menu-horizontal' : 'menu-vertical',
            $this->compact    ? 'menu-compact'    : '',
            'w-full',
        ]);

        $this->addCssClasses(...$classes);

        return Html::tag('ul', $this->renderItems($this->items), $this->options);
    }

    private function renderItems(array $items, int $depth = 0): string
    {
        $html = '';

        foreach ($items as $item) {
            if ($item === '-') {
                $html .= Html::tag('li', Html::tag('hr'), ['class' => 'my-1']);
                continue;
            }

            $label    = $this->encodeLabels ? Html::encode($item['label'] ?? '') : ($item['label'] ?? '');
            $icon     = $item['icon']     ?? '';
            $url      = $item['url']      ?? '#';
            $active   = !empty($item['active']);
            $disabled = !empty($item['disabled']);
            $sub      = $item['items']    ?? [];
            $opts     = $item['options']  ?? [];

            $inner = $icon !== '' ? $icon . $label : $label;

            if ($disabled) {
                $linkHtml = Html::tag('span', $inner, array_merge(['class' => 'menu-disabled opacity-50 cursor-not-allowed'], $opts));
            } else {
                $linkClasses = $active ? 'active' : '';
                if ($linkClasses) {
                    Html::addCssClass($opts, $linkClasses);
                }
                $linkHtml = Html::a($inner, $url, $opts);
            }

            if (!empty($sub)) {
                // Title + submenu
                $liContent = Html::tag('details',
                    Html::tag('summary', $inner) . Html::tag('ul', $this->renderItems($sub, $depth + 1))
                );
                $html .= Html::tag('li', $liContent);
            } else {
                $html .= Html::tag('li', $linkHtml);
            }
        }

        return $html;
    }
}
