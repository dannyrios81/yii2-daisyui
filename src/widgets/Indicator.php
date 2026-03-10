<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Indicator widget.
 *
 * Positions a badge/dot/element on top of another element.
 *
 * ```php
 * // Notification badge on a button
 * echo Indicator::widget([
 *     'content'   => Button::widget(['label' => 'Inbox']),
 *     'indicator' => Badge::widget(['label' => '99+', 'variant' => 'badge-error']),
 * ]);
 *
 * // Corner dot
 * echo Indicator::widget([
 *     'content'   => '<div class="bg-base-300 w-32 h-32">Item</div>',
 *     'indicator' => '<span class="indicator-item badge badge-primary"></span>',
 *     'position'  => 'indicator-start indicator-bottom',
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/indicator/
 */
class Indicator extends Widget
{
    /** @var string Main content HTML */
    public string $content = '';

    /** @var string Indicator element HTML (badge, dot, etc.) */
    public string $indicator = '';

    /**
     * @var string Indicator position classes.
     * Combine: indicator-start|center|end + indicator-top|middle|bottom
     * Default: top-right corner
     */
    public string $position = 'indicator-top indicator-end';

    public function run(): string
    {
        $this->addCssClasses('indicator');

        $indicatorClasses = array_filter(['indicator-item', $this->position]);
        $indicatorHtml    = Html::tag('span', $this->indicator, ['class' => implode(' ', $indicatorClasses)]);

        return Html::tag('div', $indicatorHtml . $this->content, $this->options);
    }
}
