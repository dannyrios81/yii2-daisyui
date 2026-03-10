<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Diff widget.
 *
 * Side-by-side comparison of two elements with a draggable divider.
 *
 * ```php
 * echo Diff::widget([
 *     'first'  => Html::img('/img/before.jpg', ['alt' => 'Before', 'class' => 'w-full']),
 *     'second' => Html::img('/img/after.jpg',  ['alt' => 'After',  'class' => 'w-full']),
 * ]);
 *
 * // Text diff
 * echo Diff::widget([
 *     'first'       => '<p class="text-9xl font-black">OLD</p>',
 *     'second'      => '<p class="text-9xl font-black">NEW</p>',
 *     'firstClass'  => 'bg-base-200 flex items-center justify-center',
 *     'secondClass' => 'bg-primary text-primary-content flex items-center justify-center',
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/diff/
 */
class Diff extends Widget
{
    /** @var string HTML for the first (left) pane */
    public string $first = '';

    /** @var string HTML for the second (right) pane */
    public string $second = '';

    /** @var string Extra classes for the first pane */
    public string $firstClass = '';

    /** @var string Extra classes for the second pane */
    public string $secondClass = '';

    /** @var string Height class (e.g. 'h-64', 'aspect-[16/9]') */
    public string $height = 'h-64';

    public function run(): string
    {
        $this->addCssClasses('diff', $this->height, 'w-full');

        $first  = Html::tag('div', $this->first,  ['class' => trim('diff-item-1 ' . $this->firstClass)]);
        $second = Html::tag('div', $this->second, ['class' => trim('diff-item-2 ' . $this->secondClass)]);
        $resizer = Html::tag('div', '', ['class' => 'diff-resizer']);

        return Html::tag('figure', $first . $second . $resizer, $this->options);
    }
}
