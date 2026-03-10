<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Progress widget.
 *
 * ```php
 * echo Progress::widget(['value' => 70, 'max' => 100, 'color' => 'progress-primary']);
 * echo Progress::widget(['indeterminate' => true, 'color' => 'progress-secondary']);
 * ```
 *
 * @see https://daisyui.com/components/progress/
 */
class Progress extends Widget
{
    /** @var int|null Current value (null = indeterminate) */
    public ?int $value = null;

    /** @var int Max value */
    public int $max = 100;

    /**
     * @var string Color variant.
     * Values: progress-primary | progress-secondary | progress-accent |
     *         progress-info | progress-success | progress-warning | progress-error
     */
    public string $color = '';

    /** @var bool Indeterminate (animated) */
    public bool $indeterminate = false;

    /** @var bool Show percentage label above */
    public bool $showLabel = false;

    public function run(): string
    {
        $this->addCssClasses('progress', 'w-full', $this->color);

        $attrs = $this->options;
        $attrs['max'] = $this->max;

        if (!$this->indeterminate && $this->value !== null) {
            $attrs['value'] = $this->value;
        }

        $html = '';

        if ($this->showLabel && $this->value !== null) {
            $pct  = round(($this->value / $this->max) * 100);
            $html .= Html::tag('div', "{$pct}%", ['class' => 'text-sm mb-1']);
        }

        $html .= Html::tag('progress', '', $attrs);

        return $html;
    }
}
