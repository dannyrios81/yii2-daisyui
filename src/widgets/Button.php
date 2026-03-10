<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Button widget.
 *
 * ```php
 * echo Button::widget([
 *     'label'   => 'Save',
 *     'variant' => 'btn-primary',
 *     'size'    => 'btn-sm',
 *     'options' => ['type' => 'submit'],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/button/
 */
class Button extends Widget
{
    /** @var string Button label (HTML allowed) */
    public string $label = 'Button';

    /**
     * @var string Color variant.
     * Values: btn-primary | btn-secondary | btn-accent | btn-info |
     *         btn-success | btn-warning | btn-error | btn-ghost | btn-link
     */
    public string $variant = '';

    /**
     * @var string Size modifier.
     * Values: btn-lg | btn-md | btn-sm | btn-xs
     */
    public string $size = '';

    /** @var bool Outline style */
    public bool $outline = false;

    /** @var bool Wide style */
    public bool $wide = false;

    /** @var bool Block (full width) */
    public bool $block = false;

    /** @var bool Square shape */
    public bool $square = false;

    /** @var bool Circle shape */
    public bool $circle = false;

    /** @var bool Show loading spinner */
    public bool $loading = false;

    /** @var bool Disabled state */
    public bool $disabled = false;

    /** @var bool Encode the label */
    public bool $encodeLabel = true;

    /** @var string|null URL — renders an <a> tag instead of <button> */
    public ?string $url = null;

    public function run(): string
    {
        $classes = array_filter([
            'btn',
            $this->variant,
            $this->size,
            $this->outline  ? 'btn-outline'  : '',
            $this->wide     ? 'btn-wide'     : '',
            $this->block    ? 'btn-block'    : '',
            $this->square   ? 'btn-square'   : '',
            $this->circle   ? 'btn-circle'   : '',
            $this->loading  ? 'loading'      : '',
        ]);

        $this->addCssClasses(...$classes);

        $label = $this->encodeLabel ? Html::encode($this->label) : $this->label;

        if ($this->disabled) {
            $this->options['disabled'] = true;
        }

        if ($this->url !== null) {
            return Html::a($label, $this->url, $this->options);
        }

        if (!isset($this->options['type'])) {
            $this->options['type'] = 'button';
        }

        return Html::button($label, $this->options);
    }
}
