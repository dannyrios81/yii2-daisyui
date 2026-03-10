<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Card widget.
 *
 * ```php
 * echo Card::widget([
 *     'title'   => 'Card Title',
 *     'body'    => 'Card content goes here.',
 *     'image'   => '/img/banner.jpg',
 *     'actions' => Button::widget(['label' => 'Buy Now', 'variant' => 'btn-primary']),
 * ]);
 * ```
 *
 * For full control, use begin/end:
 * ```php
 * Card::begin(['compact' => true]);
 * echo '<p>Custom content</p>';
 * Card::end();
 * ```
 *
 * @see https://daisyui.com/components/card/
 */
class Card extends Widget
{
    /** @var string|null Card title */
    public ?string $title = null;

    /** @var string|null Card body text */
    public ?string $body = null;

    /** @var string|null Image URL for card figure */
    public ?string $image = null;

    /** @var string Image alt attribute */
    public string $imageAlt = '';

    /** @var string|null HTML rendered in the card-actions section */
    public ?string $actions = null;

    /** @var bool Compact padding */
    public bool $compact = false;

    /** @var bool Full image (image-full) */
    public bool $imageFull = false;

    /** @var bool Side layout */
    public bool $side = false;

    /** @var bool Add shadow */
    public bool $shadow = true;

    /** @var array Options for the card-body div */
    public array $bodyOptions = [];

    /** @var bool Whether widget is used in begin/end mode */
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
            'card',
            'bg-base-100',
            $this->shadow    ? 'shadow-xl'    : '',
            $this->compact   ? 'card-compact' : '',
            $this->side      ? 'card-side'    : '',
            $this->imageFull ? 'image-full'   : '',
        ]);

        $this->addCssClasses(...$classes);

        if ($this->beginEndMode) {
            echo Html::beginTag('div', $this->options);
            echo Html::beginTag('div', array_merge(['class' => 'card-body'], $this->bodyOptions));
        }
    }

    public function run(): string
    {
        if ($this->beginEndMode) {
            $html  = Html::endTag('div'); // card-body
            $html .= Html::endTag('div'); // card
            return $html;
        }

        return $this->renderCard();
    }

    private function renderCard(): string
    {
        $html = '';

        if ($this->image !== null) {
            $html .= Html::beginTag('figure');
            $html .= Html::img($this->image, ['alt' => $this->imageAlt, 'class' => 'w-full']);
            $html .= Html::endTag('figure');
        }

        $bodyContent = '';

        if ($this->title !== null) {
            $bodyContent .= Html::tag('h2', Html::encode($this->title), ['class' => 'card-title']);
        }

        if ($this->body !== null) {
            $bodyContent .= Html::tag('p', $this->body);
        }

        if ($this->actions !== null) {
            $bodyContent .= Html::tag('div', $this->actions, ['class' => 'card-actions justify-end']);
        }

        $bodyOptions = array_merge(['class' => 'card-body'], $this->bodyOptions);
        $html .= Html::tag('div', $bodyContent, $bodyOptions);

        return Html::tag('div', $html, $this->options);
    }
}
