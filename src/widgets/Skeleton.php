<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Skeleton widget.
 *
 * Animated loading placeholder.
 *
 * Simple shapes:
 * ```php
 * echo Skeleton::widget(['shape' => 'circle', 'size' => 'w-16 h-16']);
 * echo Skeleton::widget(['shape' => 'rect',   'size' => 'w-full h-4']);
 * ```
 *
 * Card skeleton (preset):
 * ```php
 * echo Skeleton::card();
 * ```
 *
 * List skeleton:
 * ```php
 * echo Skeleton::list(rows: 4);
 * ```
 *
 * @see https://daisyui.com/components/skeleton/
 */
class Skeleton extends Widget
{
    /**
     * @var string Skeleton shape.
     * Values: 'rect' | 'circle' | 'text' | 'button' | 'custom'
     */
    public string $shape = 'rect';

    /** @var string Tailwind size classes (width + height). e.g. 'w-full h-4' */
    public string $size = 'w-full h-4';

    /** @var string Additional classes */
    public string $extraClass = '';

    /**
     * Render a card-shaped skeleton preset.
     */
    public static function card(array $options = []): string
    {
        $html  = Html::tag('div', '', ['class' => 'skeleton w-full h-48 mb-4']);
        $html .= Html::tag('div', '', ['class' => 'skeleton h-4 w-3/4 mb-2']);
        $html .= Html::tag('div', '', ['class' => 'skeleton h-4 w-1/2 mb-2']);
        $html .= Html::tag('div', '', ['class' => 'skeleton h-4 w-full mb-4']);
        $html .= Html::tag('div', '', ['class' => 'skeleton h-8 w-24']);

        Html::addCssClass($options, 'p-4 space-y-2');
        return Html::tag('div', $html, $options);
    }

    /**
     * Render a list of text-line skeletons.
     *
     * @param int   $rows    Number of skeleton lines
     * @param array $options Options for the wrapper div
     */
    public static function list(int $rows = 3, array $options = []): string
    {
        $html = '';
        for ($i = 0; $i < $rows; $i++) {
            $width = match ($i % 3) {
                0 => 'w-full',
                1 => 'w-3/4',
                2 => 'w-5/6',
            };
            $html .= Html::tag('div', '', ['class' => "skeleton h-4 {$width}"]);
        }

        Html::addCssClass($options, 'space-y-3');
        return Html::tag('div', $html, $options);
    }

    public function run(): string
    {
        $shapeClasses = match ($this->shape) {
            'circle' => 'skeleton rounded-full',
            'text'   => 'skeleton h-4',
            'button' => 'skeleton h-10 rounded-btn',
            default  => 'skeleton',
        };

        $this->addCssClasses($shapeClasses, $this->size, $this->extraClass);

        return Html::tag('div', '', $this->options);
    }
}
