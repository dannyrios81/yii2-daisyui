<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Dropdown widget.
 *
 * ```php
 * echo Dropdown::widget([
 *     'label' => 'Options',
 *     'items' => [
 *         ['label' => 'Profile',  'url' => '/user/profile'],
 *         ['label' => 'Settings', 'url' => '/user/settings'],
 *         '-',   // divider
 *         ['label' => 'Logout',   'url' => '/site/logout'],
 *     ],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/dropdown/
 */
class Dropdown extends Widget
{
    /** @var string Trigger button label (HTML allowed) */
    public string $label = 'Open';

    /**
     * @var array Dropdown items.
     * Each item is either:
     *   - A string '-' for a divider
     *   - An array with keys: label, url, options (HTML attrs), encode
     */
    public array $items = [];

    /**
     * @var string Position.
     * Values: dropdown-end | dropdown-top | dropdown-bottom | dropdown-left | dropdown-right
     */
    public string $position = 'dropdown-end';

    /** @var bool Keep open when clicking inside */
    public bool $hover = false;

    /** @var string Trigger button classes */
    public string $buttonClass = 'btn';

    /** @var array Options for the trigger button */
    public array $buttonOptions = [];

    /** @var string Custom HTML for the trigger (replaces auto-generated button) */
    public string $trigger = '';

    public function run(): string
    {
        $classes = array_filter(['dropdown', $this->position]);
        if ($this->hover) {
            $classes[] = 'dropdown-hover';
        }

        $this->addCssClasses(...$classes);

        // Trigger
        if ($this->trigger !== '') {
            $triggerHtml = $this->trigger;
        } else {
            $btnOptions = array_merge(['tabindex' => '0', 'role' => 'button'], $this->buttonOptions);
            Html::addCssClass($btnOptions, $this->buttonClass);
            $triggerHtml = Html::button($this->label, $btnOptions);
        }

        // Menu items
        $menuItems = '';
        foreach ($this->items as $item) {
            if ($item === '-') {
                $menuItems .= Html::tag('li', Html::tag('hr', '', ['class' => 'my-1']), ['class' => 'divider']);
                continue;
            }

            $encode = $item['encode'] ?? true;
            $label  = $encode ? Html::encode($item['label'] ?? '') : ($item['label'] ?? '');
            $url    = $item['url'] ?? '#';
            $opts   = $item['options'] ?? [];

            $link = Html::a($label, $url, $opts);
            $menuItems .= Html::tag('li', $link);
        }

        $menu = Html::tag('ul', $menuItems, [
            'tabindex' => '0',
            'class'    => 'dropdown-content menu bg-base-100 rounded-box z-[1] w-52 p-2 shadow',
        ]);

        return Html::tag('div', $triggerHtml . $menu, $this->options);
    }
}
