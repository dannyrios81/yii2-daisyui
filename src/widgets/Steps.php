<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Steps widget.
 *
 * Progress indicator for multi-step processes.
 *
 * ```php
 * echo Steps::widget([
 *     'currentStep' => 2,
 *     'items' => [
 *         ['label' => 'Register'],
 *         ['label' => 'Choose plan'],
 *         ['label' => 'Payment'],
 *         ['label' => 'Confirm'],
 *     ],
 * ]);
 * ```
 *
 * With custom data (step number/icon inside the circle):
 * ```php
 * echo Steps::widget([
 *     'currentStep' => 1,
 *     'items' => [
 *         ['label' => 'Step 1', 'data' => '✓'],
 *         ['label' => 'Step 2', 'data' => '★'],
 *         ['label' => 'Step 3'],
 *     ],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/steps/
 */
class Steps extends Widget
{
    /**
     * @var array Step items.
     * Each item:
     *  - label   (string) Text below the circle
     *  - data    (string) Content inside the step circle (default: auto-numbered)
     *  - color   (string) Step color class: step-primary | step-secondary | etc.
     *  - options (array)  Extra HTML attrs on the <li> element
     */
    public array $items = [];

    /**
     * @var int Current active step (1-based).
     * Steps up to this index are rendered as completed (step-primary by default).
     */
    public int $currentStep = 1;

    /**
     * @var string Color for completed steps.
     * Values: step-primary | step-secondary | step-accent | step-success | etc.
     */
    public string $completedColor = 'step-primary';

    /** @var bool Vertical layout */
    public bool $vertical = false;

    /** @var bool Encode labels */
    public bool $encodeLabels = true;

    public function run(): string
    {
        $classes = array_filter([
            'steps',
            $this->vertical ? 'steps-vertical' : 'steps-horizontal',
            'w-full',
        ]);

        $this->addCssClasses(...$classes);

        $html = '';
        foreach ($this->items as $i => $item) {
            $stepNumber = $i + 1;
            $label      = $this->encodeLabels ? Html::encode($item['label'] ?? '') : ($item['label'] ?? '');
            $data       = $item['data']    ?? '';
            $opts       = $item['options'] ?? [];

            $isCompleted = $stepNumber <= $this->currentStep;
            $color       = $item['color'] ?? ($isCompleted ? $this->completedColor : '');

            Html::addCssClass($opts, array_filter(['step', $color]));

            if ($data !== '') {
                $opts['data-content'] = $data;
            }

            $html .= Html::tag('li', $label, $opts);
        }

        return Html::tag('ul', $html, $this->options);
    }
}
