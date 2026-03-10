<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Stack widget.
 *
 * Stacks elements on top of each other with a slight offset (like a deck of cards).
 *
 * ```php
 * echo Stack::widget([
 *     'items' => [
 *         Card::widget(['body' => 'Card 1', 'options' => ['class' => 'card bg-primary text-primary-content w-32']]),
 *         Card::widget(['body' => 'Card 2', 'options' => ['class' => 'card bg-secondary text-secondary-content w-32']]),
 *         Card::widget(['body' => 'Card 3', 'options' => ['class' => 'card bg-accent text-accent-content w-32']]),
 *     ],
 * ]);
 *
 * // Image stack
 * echo Stack::widget([
 *     'items' => [
 *         '<img src="/img/1.jpg" class="rounded w-36">',
 *         '<img src="/img/2.jpg" class="rounded w-36">',
 *         '<img src="/img/3.jpg" class="rounded w-36">',
 *     ],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/stack/
 */
class Stack extends Widget
{
    /**
     * @var array HTML strings to stack.
     * Items are rendered bottom-to-top (first item is at the back).
     */
    public array $items = [];

    public function run(): string
    {
        $this->addCssClasses('stack');

        return Html::tag('div', implode('', $this->items), $this->options);
    }
}
