<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Join widget.
 *
 * Groups elements by merging their borders seamlessly.
 *
 * ```php
 * echo Join::widget([
 *     'items' => [
 *         Button::widget(['label' => '«', 'options' => ['class' => 'btn join-item']]),
 *         Button::widget(['label' => '1',  'options' => ['class' => 'btn join-item btn-active']]),
 *         Button::widget(['label' => '2',  'options' => ['class' => 'btn join-item']]),
 *         Button::widget(['label' => '»',  'options' => ['class' => 'btn join-item']]),
 *     ],
 * ]);
 * ```
 *
 * Input group:
 * ```php
 * echo Join::widget([
 *     'items' => [
 *         '<input class="input input-bordered join-item" placeholder="Search…">',
 *         Button::widget(['label' => 'Go', 'variant' => 'btn-primary', 'options' => ['class' => 'btn btn-primary join-item']]),
 *     ],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/join/
 */
class Join extends Widget
{
    /**
     * @var array HTML strings to join together.
     * Each child must include the 'join-item' class.
     */
    public array $items = [];

    /** @var bool Vertical layout */
    public bool $vertical = false;

    public function run(): string
    {
        $this->addCssClasses('join', $this->vertical ? 'join-vertical' : 'join-horizontal');

        return Html::tag('div', implode('', $this->items), $this->options);
    }
}
