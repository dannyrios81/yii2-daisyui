<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Tooltip widget.
 *
 * Wraps any content in a tooltip container.
 *
 * ```php
 * echo Tooltip::widget([
 *     'tip'     => 'This is a tooltip!',
 *     'content' => Button::widget(['label' => 'Hover me']),
 * ]);
 *
 * // Forced open
 * echo Tooltip::widget([
 *     'tip'      => 'Always visible',
 *     'content'  => '<span>hover</span>',
 *     'open'     => true,
 *     'position' => 'tooltip-right',
 *     'color'    => 'tooltip-primary',
 * ]);
 * ```
 *
 * Begin/end mode:
 * ```php
 * Tooltip::begin(['tip' => 'Delete record', 'color' => 'tooltip-error']);
 * echo Button::widget(['label' => '🗑', 'variant' => 'btn-error btn-sm']);
 * Tooltip::end();
 * ```
 *
 * @see https://daisyui.com/components/tooltip/
 */
class Tooltip extends Widget
{
    /** @var string Tooltip text shown on hover */
    public string $tip = '';

    /** @var string HTML content inside the tooltip wrapper */
    public string $content = '';

    /**
     * @var string Tooltip position.
     * Values: tooltip-top | tooltip-bottom | tooltip-left | tooltip-right
     */
    public string $position = 'tooltip-top';

    /**
     * @var string Color variant.
     * Values: tooltip-primary | tooltip-secondary | tooltip-accent |
     *         tooltip-info | tooltip-success | tooltip-warning | tooltip-error
     */
    public string $color = '';

    /** @var bool Force the tooltip to always be visible */
    public bool $open = false;

    private bool $beginEndMode = false;

    public static function begin($config = []): static
    {
        $widget = parent::begin($config);
        $widget->beginEndMode = true;
        return $widget;
    }

    public function init(): void
    {
        parent::init();

        $classes = array_filter([
            'tooltip',
            $this->position,
            $this->color,
            $this->open ? 'tooltip-open' : '',
        ]);

        $this->addCssClasses(...$classes);
        $this->options['data-tip'] = $this->tip;

        if ($this->beginEndMode) {
            echo Html::beginTag('div', $this->options);
        }
    }

    public function run(): string
    {
        if ($this->beginEndMode) {
            return Html::endTag('div');
        }

        return Html::tag('div', $this->content, $this->options);
    }
}
