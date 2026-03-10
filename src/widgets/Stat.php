<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Stats widget.
 *
 * ```php
 * echo Stat::widget([
 *     'items' => [
 *         [
 *             'title'  => 'Total Users',
 *             'value'  => '1,200',
 *             'desc'   => '↗︎ 400 (22%)',
 *             'figure' => '<svg ...>',
 *         ],
 *         [
 *             'title' => 'Revenue',
 *             'value' => '$48,000',
 *             'desc'  => 'Jan 1st - Feb 1st',
 *         ],
 *     ],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/stat/
 */
class Stat extends Widget
{
    /**
     * @var array Stat items.
     * Each item: ['title' => '', 'value' => '', 'desc' => '', 'figure' => '']
     */
    public array $items = [];

    /** @var bool Vertical layout */
    public bool $vertical = false;

    public function run(): string
    {
        $this->addCssClasses('stats', 'shadow');

        if ($this->vertical) {
            $this->addCssClasses('stats-vertical');
        } else {
            $this->addCssClasses('stats-horizontal');
        }

        $html = '';
        foreach ($this->items as $item) {
            $inner = '';

            if (!empty($item['figure'])) {
                $inner .= Html::tag('div', $item['figure'], ['class' => 'stat-figure text-primary']);
            }

            $inner .= Html::tag('div', Html::encode($item['title'] ?? ''), ['class' => 'stat-title']);
            $inner .= Html::tag('div', Html::encode($item['value'] ?? ''), ['class' => 'stat-value']);

            if (!empty($item['desc'])) {
                $inner .= Html::tag('div', Html::encode($item['desc']), ['class' => 'stat-desc']);
            }

            $html .= Html::tag('div', $inner, ['class' => 'stat']);
        }

        return Html::tag('div', $html, $this->options);
    }
}
