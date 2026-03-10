<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Radial Progress widget.
 *
 * ```php
 * echo RadialProgress::widget(['value' => 70]);
 * echo RadialProgress::widget(['value' => 85, 'color' => 'text-primary', 'size' => '8rem', 'thickness' => '1rem']);
 * echo RadialProgress::widget(['value' => 100, 'label' => 'Done!', 'color' => 'text-success']);
 * ```
 *
 * @see https://daisyui.com/components/radial-progress/
 */
class RadialProgress extends Widget
{
    /** @var int Progress value (0–100) */
    public int $value = 0;

    /** @var int Max value */
    public int $max = 100;

    /**
     * @var string|null Custom label inside the circle.
     * Defaults to "{value}%" when null.
     */
    public ?string $label = null;

    /**
     * @var string Color (Tailwind text-color class used for the progress arc).
     * e.g. 'text-primary', 'text-success', 'text-warning'
     */
    public string $color = 'text-primary';

    /** @var string CSS size value. e.g. '6rem', '8rem', '10rem' */
    public string $size = '6rem';

    /** @var string CSS thickness value. e.g. '4px', '0.5rem', '1rem' */
    public string $thickness = '4px';

    /** @var string Background color class */
    public string $bgColor = 'bg-base-100';

    public function run(): string
    {
        $pct = round(($this->value / max(1, $this->max)) * 100);

        $this->addCssClasses('radial-progress', $this->color, $this->bgColor);
        $this->options['style']       = "--value:{$pct}; --size:{$this->size}; --thickness:{$this->thickness};";
        $this->options['role']        = 'progressbar';
        $this->options['aria-valuenow']  = $pct;
        $this->options['aria-valuemin']  = 0;
        $this->options['aria-valuemax']  = 100;

        $label = $this->label ?? "{$pct}%";

        return Html::tag('div', Html::encode($label), $this->options);
    }
}
