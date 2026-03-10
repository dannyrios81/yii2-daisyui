<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Collapse (Accordion) widget.
 *
 * Single item:
 * ```php
 * echo Collapse::widget([
 *     'title' => 'Click to expand',
 *     'body'  => 'Hidden content here.',
 * ]);
 * ```
 *
 * Accordion (multiple Collapses with the same `name`):
 * ```php
 * foreach ($items as $item) {
 *     echo Collapse::widget([
 *         'title' => $item['title'],
 *         'body'  => $item['body'],
 *         'name'  => 'my-accordion',
 *         'type'  => 'radio',
 *     ]);
 * }
 * ```
 *
 * @see https://daisyui.com/components/collapse/
 */
class Collapse extends Widget
{
    /** @var string Collapse title */
    public string $title = '';

    /** @var string Collapse body content */
    public string $body = '';

    /** @var bool Start open */
    public bool $open = false;

    /** @var bool Add arrow indicator */
    public bool $arrow = false;

    /** @var bool Add plus/minus indicator */
    public bool $plus = false;

    /** @var bool Add border and bg */
    public bool $bordered = true;

    /**
     * @var string Input type for accordion behaviour.
     * Values: 'checkbox' (default) | 'radio'
     */
    public string $type = 'checkbox';

    /** @var string|null Name attribute for radio-based accordions */
    public ?string $name = null;

    public function run(): string
    {
        $classes = array_filter([
            'collapse',
            $this->bordered ? 'collapse-bordered bg-base-100' : '',
            $this->arrow    ? 'collapse-arrow'                 : '',
            $this->plus     ? 'collapse-plus'                  : '',
        ]);

        $this->addCssClasses(...$classes);

        $inputOptions = ['type' => $this->type];
        if ($this->name !== null) {
            $inputOptions['name'] = $this->name;
        }
        if ($this->open) {
            $inputOptions['checked'] = true;
        }

        $html  = Html::input($this->type, null, null, $inputOptions);
        $html .= Html::tag('div', Html::encode($this->title), ['class' => 'collapse-title font-medium']);
        $html .= Html::tag('div', $this->body, ['class' => 'collapse-content']);

        return Html::tag('div', $html, $this->options);
    }
}
