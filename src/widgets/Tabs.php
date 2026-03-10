<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Tabs widget.
 *
 * Simple declarative usage:
 * ```php
 * echo Tabs::widget([
 *     'items' => [
 *         ['label' => 'Tab 1', 'content' => '<p>Content 1</p>', 'active' => true],
 *         ['label' => 'Tab 2', 'content' => '<p>Content 2</p>'],
 *         ['label' => 'Tab 3', 'content' => '<p>Content 3</p>', 'disabled' => true],
 *     ],
 * ]);
 * ```
 *
 * With URL-based tabs (no JS, pure HTML):
 * ```php
 * echo Tabs::widget([
 *     'type'  => Tabs::TYPE_LIFTED,
 *     'items' => [
 *         ['label' => 'Profile',  'url' => '/user/profile'],
 *         ['label' => 'Settings', 'url' => '/user/settings', 'active' => true],
 *     ],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/tab/
 */
class Tabs extends Widget
{
    /** Radio-input based tabs with panel content */
    const TYPE_DEFAULT = 'default';

    /** Lifted (bordered card) style */
    const TYPE_LIFTED  = 'tab-lifted';

    /** Bordered bottom line style */
    const TYPE_BORDERED = 'tab-bordered';

    /** Boxed background style */
    const TYPE_BOXED   = 'tab-boxed';

    /**
     * @var array Tab items.
     *
     * Each item accepts:
     *  - label     (string, required) Tab label HTML
     *  - content   (string)           Panel content (used in radio mode)
     *  - url       (string)           URL for anchor-based tabs
     *  - active    (bool)             Mark as active/checked
     *  - disabled  (bool)             Greyed out, non-clickable
     *  - badge     (string)           Badge HTML appended to label
     *  - options   (array)            Extra HTML attrs on the tab input/anchor
     */
    public array $items = [];

    /**
     * @var string Style variant.
     * Use Tabs::TYPE_* constants.
     */
    public string $type = self::TYPE_DEFAULT;

    /**
     * @var string Size modifier.
     * Values: tab-xs | tab-sm | tab-md | tab-lg
     */
    public string $size = '';

    /**
     * @var string Group name for the radio inputs.
     * Auto-generated from widget ID when empty.
     */
    public string $name = '';

    /** @var bool Encode tab labels */
    public bool $encodeLabels = true;

    public function init(): void
    {
        parent::init();

        if ($this->name === '') {
            $this->name = 'tabs-' . $this->getId();
        }
    }

    public function run(): string
    {
        // URL-based tabs (anchor links, no panel content)
        if ($this->isUrlMode()) {
            return $this->renderUrlTabs();
        }

        // Radio-input tabs with content panels
        return $this->renderRadioTabs();
    }

    // -------------------------------------------------------------------------

    private function isUrlMode(): bool
    {
        foreach ($this->items as $item) {
            if (!empty($item['url'])) {
                return true;
            }
        }
        return false;
    }

    /**
     * Renders anchor-based tabs (server-side navigation).
     */
    private function renderUrlTabs(): string
    {
        $wrapClasses = array_filter(['tabs', $this->type, $this->size]);
        $this->options['role'] = 'tablist';
        $this->addCssClasses(...$wrapClasses);

        $html = '';
        foreach ($this->items as $item) {
            $label   = $this->encodeLabels ? Html::encode($item['label'] ?? '') : ($item['label'] ?? '');
            $badge   = $item['badge']    ?? '';
            $url     = $item['url']      ?? '#';
            $opts    = $item['options']  ?? [];
            $active  = !empty($item['active']);
            $disabled = !empty($item['disabled']);

            $tabClasses = array_filter([
                'tab',
                $active   ? 'tab-active'   : '',
                $disabled ? 'tab-disabled'  : '',
            ]);
            Html::addCssClass($opts, $tabClasses);
            $opts['role'] = 'tab';

            if ($disabled) {
                $opts['aria-disabled'] = 'true';
                $opts['tabindex']      = '-1';
            }

            $html .= Html::a($label . $badge, $url, $opts);
        }

        return Html::tag('div', $html, $this->options);
    }

    /**
     * Renders radio-input tabs with inline content panels (pure CSS, no JS).
     */
    private function renderRadioTabs(): string
    {
        $wrapClasses = array_filter(['tabs', $this->type, $this->size]);
        $this->addCssClasses(...$wrapClasses);

        $tabs   = '';
        $panels = '';

        foreach ($this->items as $index => $item) {
            $label    = $this->encodeLabels ? Html::encode($item['label'] ?? '') : ($item['label'] ?? '');
            $badge    = $item['badge']    ?? '';
            $content  = $item['content']  ?? '';
            $active   = !empty($item['active']);
            $disabled = !empty($item['disabled']);
            $opts     = $item['options']  ?? [];
            $panelId  = $this->name . '-panel-' . $index;

            // Radio input
            $inputOptions = [
                'type'       => 'radio',
                'name'       => $this->name,
                'role'       => 'tab',
                'aria-label' => strip_tags($label) . ($badge ? ' ' . strip_tags($badge) : ''),
            ];

            if ($active) {
                $inputOptions['checked'] = true;
            }
            if ($disabled) {
                $inputOptions['disabled'] = true;
            }

            $tabClasses = array_filter(['tab', $disabled ? 'tab-disabled' : '']);
            Html::addCssClass($opts, $tabClasses);

            $tabs .= Html::tag('input', '', array_merge($inputOptions, $opts));

            // Panel — uses CSS :checked + sibling selectors via DaisyUI
            $panelClasses = array_filter([
                'tab-content',
                $this->type === self::TYPE_LIFTED  ? 'rounded-box border-base-300 bg-base-100 p-6' : 'p-4',
            ]);
            $panels .= Html::tag('div', $content, ['id' => $panelId, 'class' => implode(' ', $panelClasses), 'role' => 'tabpanel']);
        }

        return Html::tag('div', $tabs . $panels, $this->options);
    }
}
