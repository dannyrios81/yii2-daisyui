<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Badge widget.
 *
 * ```php
 * echo Badge::widget(['label' => 'New', 'variant' => 'badge-primary']);
 * echo Badge::widget(['label' => '99+', 'variant' => 'badge-error', 'size' => 'badge-lg']);
 * ```
 *
 * @see https://daisyui.com/components/badge/
 */
class Badge extends Widget
{
    /** @var string Badge text */
    public string $label = '';

    /**
     * @var string Color variant.
     * Values: badge-primary | badge-secondary | badge-accent |
     *         badge-info | badge-success | badge-warning | badge-error | badge-ghost
     */
    public string $variant = '';

    /**
     * @var string Size.
     * Values: badge-lg | badge-md | badge-sm | badge-xs
     */
    public string $size = '';

    /** @var bool Outline style */
    public bool $outline = false;

    /** @var bool Encode the label */
    public bool $encodeLabel = true;

    public function run(): string
    {
        $classes = array_filter([
            'badge',
            $this->variant,
            $this->size,
            $this->outline ? 'badge-outline' : '',
        ]);

        $this->addCssClasses(...$classes);

        $label = $this->encodeLabel ? Html::encode($this->label) : $this->label;

        return Html::tag('span', $label, $this->options);
    }
}
