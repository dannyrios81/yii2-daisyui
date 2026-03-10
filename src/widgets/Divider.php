<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Divider widget.
 *
 * ```php
 * echo Divider::widget();                          // horizontal line
 * echo Divider::widget(['label' => 'OR']);         // with text
 * echo Divider::widget(['vertical' => true]);      // vertical
 * echo Divider::widget(['color' => 'divider-primary', 'label' => 'Section']);
 * ```
 *
 * @see https://daisyui.com/components/divider/
 */
class Divider extends Widget
{
    /** @var string Optional text label in the center */
    public string $label = '';

    /** @var bool Vertical divider */
    public bool $vertical = false;

    /**
     * @var string Color variant.
     * Values: divider-neutral | divider-primary | divider-secondary |
     *         divider-accent | divider-success | divider-warning | divider-error
     */
    public string $color = '';

    /**
     * @var string Alignment.
     * Values: divider-start | divider-end (text position)
     */
    public string $align = '';

    /** @var bool Encode the label */
    public bool $encodeLabel = true;

    public function run(): string
    {
        $classes = array_filter([
            'divider',
            $this->vertical ? 'divider-vertical' : '',
            $this->color,
            $this->align,
        ]);

        $this->addCssClasses(...$classes);

        $label = $this->encodeLabel ? Html::encode($this->label) : $this->label;

        return Html::tag('div', $label, $this->options);
    }
}
