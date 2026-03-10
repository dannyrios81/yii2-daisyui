<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Hero widget.
 *
 * ```php
 * echo Hero::widget([
 *     'title'    => 'Hello there',
 *     'subtitle' => 'Provident cupiditate voluptatem et in.',
 *     'actions'  => Button::widget(['label' => 'Get Started', 'variant' => 'btn-primary'])
 *                 . Button::widget(['label' => 'Learn More',  'variant' => 'btn-ghost']),
 * ]);
 *
 * // With background image
 * echo Hero::widget([
 *     'bgImage'  => '/img/hero-bg.jpg',
 *     'title'    => 'Welcome',
 *     'overlayOpacity' => '60',
 * ]);
 *
 * // With side image
 * echo Hero::widget([
 *     'title'    => 'Box Office News!',
 *     'subtitle' => 'Ulamco laboris nisi ut aliquip ex ea commodo.',
 *     'image'    => Html::img('/img/side.png', ['class' => 'max-w-sm rounded-lg shadow-2xl']),
 *     'imageSide' => 'end',
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/hero/
 */
class Hero extends Widget
{
    /** @var string|null Hero title */
    public ?string $title = null;

    /** @var string|null Subtitle / description */
    public ?string $subtitle = null;

    /** @var string|null Actions HTML (buttons, links) */
    public ?string $actions = null;

    /** @var string|null Side image HTML */
    public ?string $image = null;

    /**
     * @var string Side image position.
     * Values: 'start' (left) | 'end' (right)
     */
    public string $imageSide = 'end';

    /** @var string|null Background image URL */
    public ?string $bgImage = null;

    /**
     * @var string Overlay opacity (0–100).
     * Applied when bgImage is set.
     */
    public string $overlayOpacity = '60';

    /** @var string Min-height class. e.g. 'min-h-screen', 'min-h-96' */
    public string $minHeight = 'min-h-screen';

    /** @var string|null Custom hero content HTML (replaces auto-generated content) */
    public ?string $content = null;

    /** @var bool Encode title and subtitle */
    public bool $encode = true;

    public function run(): string
    {
        $this->addCssClasses('hero', $this->minHeight);

        if ($this->bgImage !== null) {
            $this->options['style'] = "background-image: url({$this->bgImage});";
            $this->addCssClasses('bg-cover', 'bg-center');
        }

        $inner = '';

        if ($this->bgImage !== null) {
            $inner .= Html::tag('div', '', ['class' => "hero-overlay bg-opacity-{$this->overlayOpacity}"]);
        }

        if ($this->content !== null) {
            $inner .= Html::tag('div', $this->content, ['class' => 'hero-content']);
        } else {
            $textContent = '';

            if ($this->title !== null) {
                $title = $this->encode ? Html::encode($this->title) : $this->title;
                $textContent .= Html::tag('h1', $title, ['class' => 'text-5xl font-bold']);
            }

            if ($this->subtitle !== null) {
                $sub = $this->encode ? Html::encode($this->subtitle) : $this->subtitle;
                $textContent .= Html::tag('p', $sub, ['class' => 'py-6']);
            }

            if ($this->actions !== null) {
                $textContent .= $this->actions;
            }

            $textBlock = Html::tag('div', $textContent, ['class' => 'max-w-md']);

            if ($this->image !== null) {
                $heroContent = $this->imageSide === 'start'
                    ? $this->image . $textBlock
                    : $textBlock . $this->image;
                $inner .= Html::tag('div', $heroContent, ['class' => 'hero-content flex-col lg:flex-row gap-8']);
            } else {
                $inner .= Html::tag('div', $textBlock, ['class' => 'hero-content text-center']);
            }
        }

        return Html::tag('div', $inner, $this->options);
    }
}
