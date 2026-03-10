<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Swap widget.
 *
 * Toggles between two states (on/off) using a hidden checkbox.
 *
 * ```php
 * // Text swap
 * echo Swap::widget(['on' => 'ON', 'off' => 'OFF']);
 *
 * // Icon swap (sun/moon for theme)
 * echo Swap::widget([
 *     'on'     => '<svg ...>moon</svg>',
 *     'off'    => '<svg ...>sun</svg>',
 *     'rotate' => true,
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/swap/
 */
class Swap extends Widget
{
    /** @var string HTML shown when checked (on state) */
    public string $on = 'ON';

    /** @var string HTML shown when unchecked (off state) */
    public string $off = 'OFF';

    /** @var bool Start in the "on" state */
    public bool $checked = false;

    /** @var bool Use rotate animation */
    public bool $rotate = false;

    /** @var bool Use flip animation */
    public bool $flip = false;

    /** @var string|null JS to execute on change */
    public ?string $onChange = null;

    public function run(): string
    {
        $classes = array_filter([
            'swap',
            $this->rotate ? 'swap-rotate' : '',
            $this->flip   ? 'swap-flip'   : '',
        ]);

        $this->addCssClasses(...$classes);
        $this->options['tag'] = 'label';

        $inputOptions = ['class' => 'theme-controller'];
        if ($this->checked) {
            $inputOptions['checked'] = true;
        }
        if ($this->onChange) {
            $inputOptions['onchange'] = $this->onChange;
        }

        $html  = Html::input('checkbox', null, null, $inputOptions);
        $html .= Html::tag('div', $this->on,  ['class' => 'swap-on']);
        $html .= Html::tag('div', $this->off, ['class' => 'swap-off']);

        return Html::tag('label', $html, $this->options);
    }
}
