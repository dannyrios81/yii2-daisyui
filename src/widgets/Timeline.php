<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Timeline widget.
 *
 * ```php
 * echo Timeline::widget([
 *     'items' => [
 *         ['start' => '1984', 'middle' => '★', 'end' => 'First Macintosh'],
 *         ['start' => '1998', 'middle' => '●', 'end' => 'iMac G3', 'color' => 'timeline-box bg-primary text-primary-content'],
 *         ['start' => '2007', 'middle' => '◆', 'end' => 'iPhone'],
 *     ],
 * ]);
 * ```
 *
 * Vertical with icons and description:
 * ```php
 * echo Timeline::widget([
 *     'vertical' => true,
 *     'items'    => [
 *         [
 *             'start'    => 'Jan 2024',
 *             'middle'   => '<svg ...></svg>',
 *             'end'      => 'Project started',
 *             'endDesc'  => 'Team assembled and kickoff meeting held.',
 *             'active'   => true,
 *         ],
 *     ],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/timeline/
 */
class Timeline extends Widget
{
    /**
     * @var array Timeline items.
     * Each item:
     *  - start    (string) Content in the start section (left/top)
     *  - middle   (string) Icon/marker in the center circle
     *  - end      (string) Content in the end section (right/bottom)
     *  - endDesc  (string) Optional description below end content
     *  - active   (bool)   Highlight the connector line as active (primary color)
     *  - startBox (bool)   Wrap start in timeline-box
     *  - endBox   (bool)   Wrap end in timeline-box (default true)
     */
    public array $items = [];

    /** @var bool Vertical layout */
    public bool $vertical = false;

    /** @var bool Compact (no start content, only end) */
    public bool $compact = false;

    /** @var bool Encode content */
    public bool $encode = true;

    public function run(): string
    {
        $classes = array_filter([
            'timeline',
            $this->vertical ? 'timeline-vertical' : 'timeline-horizontal',
            $this->compact  ? 'timeline-compact'  : '',
        ]);

        $this->addCssClasses(...$classes);

        $html = '';
        $total = count($this->items);

        foreach ($this->items as $i => $item) {
            $isLast  = ($i === $total - 1);
            $active  = !empty($item['active']);
            $startBox = !empty($item['startBox']);
            $endBox   = isset($item['endBox']) ? $item['endBox'] : true;

            // Start
            $startContent = $item['start'] ?? '';
            if ($this->encode) {
                $startContent = Html::encode($startContent);
            }
            if ($startBox) {
                $startContent = Html::tag('div', $startContent, ['class' => 'timeline-box']);
            }

            // Middle (connector + icon)
            $middleIcon = $item['middle'] ?? '●';
            $hrBefore = $i > 0 ? Html::tag('hr', '', $active ? ['class' => 'bg-primary'] : []) : '';
            $hrAfter  = !$isLast ? Html::tag('hr', '', $active ? ['class' => 'bg-primary'] : []) : '';

            $middle = Html::tag('div',
                $hrBefore .
                Html::tag('div', $middleIcon, ['class' => 'timeline-middle']) .
                $hrAfter,
                []
            );

            // End
            $endContent = $item['end'] ?? '';
            if ($this->encode) {
                $endContent = Html::encode($endContent);
            }
            if (!empty($item['endDesc'])) {
                $desc = $this->encode ? Html::encode($item['endDesc']) : $item['endDesc'];
                $endContent .= Html::tag('p', $desc, ['class' => 'text-xs text-base-content/60']);
            }
            if ($endBox) {
                $endContent = Html::tag('div', $endContent, ['class' => 'timeline-box']);
            }

            $liContent  = Html::tag('div', $startContent, ['class' => 'timeline-start']);
            $liContent .= $middle;
            $liContent .= Html::tag('div', $endContent, ['class' => 'timeline-end']);

            $html .= Html::tag('li', $liContent);
        }

        return Html::tag('ul', $html, $this->options);
    }
}
