<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Navbar widget.
 *
 * ```php
 * echo Navbar::widget([
 *     'brand'  => Html::a('MyApp', '/', ['class' => 'btn btn-ghost text-xl']),
 *     'start'  => '<a class="btn btn-ghost">Home</a><a class="btn btn-ghost">About</a>',
 *     'end'    => Button::widget(['label' => 'Login', 'variant' => 'btn-primary', 'size' => 'btn-sm']),
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/navbar/
 */
class Navbar extends Widget
{
    /**
     * @var string HTML for the start (left) section.
     * Typically the brand/logo.
     */
    public string $brand = '';

    /**
     * @var string HTML for extra items in the start section.
     * Rendered after brand in navbar-start.
     */
    public string $start = '';

    /**
     * @var string HTML for the center section (navbar-center).
     */
    public string $center = '';

    /**
     * @var string HTML for the end (right) section (navbar-end).
     */
    public string $end = '';

    /** @var bool Add bg-base-100 and shadow */
    public bool $sticky = false;

    /** @var bool Wrap in a sticky top-0 z-50 container */
    public bool $stickyTop = false;

    public function run(): string
    {
        $this->addCssClasses('navbar', 'bg-base-100');

        if ($this->sticky || $this->stickyTop) {
            $this->addCssClasses('sticky', 'top-0', 'z-50', 'shadow');
        }

        $html = '';

        // Navbar-start: brand + start items
        if ($this->brand !== '' || $this->start !== '') {
            $html .= Html::tag('div', $this->brand . $this->start, ['class' => 'navbar-start']);
        }

        // Navbar-center
        if ($this->center !== '') {
            $html .= Html::tag('div', $this->center, ['class' => 'navbar-center']);
        }

        // Navbar-end
        if ($this->end !== '') {
            $html .= Html::tag('div', $this->end, ['class' => 'navbar-end']);
        }

        return Html::tag('div', $html, $this->options);
    }
}
