<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Rating widget (standalone display/input).
 *
 * Display only (no model):
 * ```php
 * echo Rating::widget(['value' => 3, 'max' => 5]);
 * ```
 *
 * Interactive (posts a value):
 * ```php
 * echo Rating::widget([
 *     'value'       => 4,
 *     'interactive' => true,
 *     'name'        => 'product_rating',
 *     'color'       => 'mask-star-2 bg-warning',
 * ]);
 * ```
 *
 * Half stars:
 * ```php
 * echo Rating::widget(['value' => 3.5, 'half' => true]);
 * ```
 *
 * @see https://daisyui.com/components/rating/
 */
class Rating extends Widget
{
    /** @var float Current rating value */
    public float $value = 0;

    /** @var int Maximum stars */
    public int $max = 5;

    /** @var bool Allow half-star values */
    public bool $half = false;

    /**
     * @var string Star mask + color classes.
     * e.g. 'mask-star-2 bg-warning', 'mask-heart bg-error'
     */
    public string $color = 'mask-star-2 bg-warning';

    /** @var string Size modifier: rating-xs | rating-sm | rating-md | rating-lg */
    public string $size = '';

    /** @var bool Render radio inputs (interactive) instead of visual-only */
    public bool $interactive = false;

    /** @var string Input name (for interactive mode) */
    public string $name = 'rating';

    /** @var bool Show a hidden "0 stars" radio as the first option */
    public bool $allowClear = true;

    public function run(): string
    {
        $this->addCssClasses('rating', $this->size);
        if ($this->half) {
            $this->addCssClasses('rating-half');
        }

        if ($this->interactive) {
            return $this->renderInteractive();
        }

        return $this->renderDisplay();
    }

    private function renderDisplay(): string
    {
        $stars = '';
        $step  = $this->half ? 0.5 : 1;

        for ($i = $step; $i <= $this->max; $i += $step) {
            $filled = $i <= $this->value;
            $half   = $this->half && ($i - 0.5 === $this->value || (!$filled && $i - 0.5 < $this->value));

            $maskClass = 'mask ' . $this->color;
            if ($this->half) {
                $maskClass .= ($i - ($step - 0) === floor($i - ($step - 0)) + 0.5)
                    ? ' mask-half-1'
                    : ' mask-half-2';
            }

            $opacity = ($i <= $this->value) ? '' : ' opacity-30';
            $stars  .= Html::tag('div', '', ['class' => $maskClass . $opacity]);
        }

        return Html::tag('div', $stars, $this->options);
    }

    private function renderInteractive(): string
    {
        $inputs = '';

        if ($this->allowClear) {
            $inputs .= Html::input('radio', $this->name, '0', [
                'class'   => 'rating-hidden',
                'checked' => $this->value == 0,
            ]);
        }

        $step = $this->half ? 0.5 : 1;
        for ($i = $step; $i <= $this->max; $i += $step) {
            $maskClass = 'mask ' . $this->color;
            if ($this->half) {
                $isFirst = (($i * 2) % 2 !== 0);
                $maskClass .= $isFirst ? ' mask-half-1' : ' mask-half-2';
            }

            $checked = abs($i - $this->value) < 0.01;
            $inputs .= Html::input('radio', $this->name, (string)$i, [
                'class'   => $maskClass,
                'checked' => $checked,
            ]);
        }

        return Html::tag('div', $inputs, $this->options);
    }
}
