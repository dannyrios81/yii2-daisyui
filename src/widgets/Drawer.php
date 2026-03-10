<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Drawer widget.
 *
 * Creates a sidebar panel that slides in from the left or right.
 * Uses a hidden checkbox to control open/close state (no JS required for basic use).
 *
 * ```php
 * Drawer::begin([
 *     'id'          => 'main-drawer',
 *     'sideContent' => Menu::widget(['items' => [...]]),
 * ]);
 *
 * // Main page content goes here
 * echo '<div class="p-6">Main content</div>';
 *
 * Drawer::end();
 * ```
 *
 * Toggle button (place anywhere in main content):
 * ```html
 * <label for="main-drawer" class="btn btn-primary drawer-button">Open menu</label>
 * ```
 *
 * @see https://daisyui.com/components/drawer/
 */
class Drawer extends Widget
{
    /** @var string Side panel content HTML */
    public string $sideContent = '';

    /** @var string Overlay content above the side panel (optional header/close button) */
    public string $sideHeader = '';

    /** @var bool Open from the right side */
    public bool $end = false;

    /** @var bool Always show sidebar (desktop layout) */
    public bool $open = false;

    /** @var bool lg:drawer-open — auto-open on large screens */
    public bool $openOnLg = false;

    /** @var string Width of the sidebar. e.g. 'w-64', 'w-80' */
    public string $sideWidth = 'w-64';

    /** @var array Options for the sidebar content wrapper */
    public array $sideOptions = [];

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

        $drawerId = $this->options['id'];

        $classes = array_filter([
            'drawer',
            $this->end       ? 'drawer-end'    : '',
            $this->open      ? 'drawer-open'   : '',
            $this->openOnLg  ? 'lg:drawer-open' : '',
        ]);

        $this->addCssClasses(...$classes);

        if ($this->beginEndMode) {
            // Hidden checkbox toggle
            echo Html::beginTag('div', $this->options);
            echo Html::input('checkbox', null, null, [
                'id'    => "{$drawerId}-toggle",
                'class' => 'drawer-toggle',
            ]);
            // Main content wrapper
            echo Html::beginTag('div', ['class' => 'drawer-content flex flex-col']);
        }
    }

    public function run(): string
    {
        if ($this->beginEndMode) {
            $drawerId = $this->options['id'];

            $html  = Html::endTag('div'); // drawer-content

            // Side panel
            $sideOpts = array_merge(
                ['class' => 'drawer-side z-40'],
                $this->sideOptions
            );

            $overlay = Html::tag('label', '', [
                'for'        => "{$drawerId}-toggle",
                'aria-label' => 'close sidebar',
                'class'      => 'drawer-overlay',
            ]);

            $sideInner = $this->sideHeader !== ''
                ? Html::tag('div', $this->sideHeader, ['class' => 'p-4 border-b border-base-200']) . $this->sideContent
                : $this->sideContent;

            $sidePanel = Html::tag('aside',
                $sideInner,
                ['class' => "bg-base-100 min-h-full {$this->sideWidth}"]
            );

            $html .= Html::tag('div', $overlay . $sidePanel, $sideOpts);
            $html .= Html::endTag('div'); // drawer

            return $html;
        }

        return $this->renderInline();
    }

    private function renderInline(): string
    {
        $drawerId = $this->options['id'];

        $toggle = Html::input('checkbox', null, null, [
            'id'    => "{$drawerId}-toggle",
            'class' => 'drawer-toggle',
        ]);

        $mainSlot = Html::tag('div', '', ['class' => 'drawer-content']);

        $overlay = Html::tag('label', '', [
            'for'        => "{$drawerId}-toggle",
            'aria-label' => 'close sidebar',
            'class'      => 'drawer-overlay',
        ]);

        $sideInner = $this->sideHeader !== ''
            ? Html::tag('div', $this->sideHeader, ['class' => 'p-4 border-b border-base-200']) . $this->sideContent
            : $this->sideContent;

        $sidePanel = Html::tag('aside', $sideInner, ['class' => "bg-base-100 min-h-full {$this->sideWidth}"]);
        $side      = Html::tag('div', $overlay . $sidePanel, ['class' => 'drawer-side z-40']);

        return Html::tag('div', $toggle . $mainSlot . $side, $this->options);
    }
}
