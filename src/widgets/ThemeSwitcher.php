<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;
use yii\helpers\Json;

/**
 * DaisyUI ThemeSwitcher widget.
 *
 * Renders a dropdown that changes the `data-theme` attribute on <html>
 * in real time and persists the choice in localStorage.
 *
 * Basic usage (dropdown):
 * ```php
 * echo ThemeSwitcher::widget();
 * ```
 *
 * Custom theme list:
 * ```php
 * echo ThemeSwitcher::widget([
 *     'themes'       => ['light', 'dark', 'cupcake', 'dracula'],
 *     'defaultTheme' => 'light',
 * ]);
 * ```
 *
 * Grid picker (show all themes at once):
 * ```php
 * echo ThemeSwitcher::widget(['mode' => ThemeSwitcher::MODE_GRID]);
 * ```
 *
 * Minimal toggle (light ↔ dark only):
 * ```php
 * echo ThemeSwitcher::widget(['mode' => ThemeSwitcher::MODE_TOGGLE]);
 * ```
 *
 * @see https://daisyui.com/docs/themes/
 */
class ThemeSwitcher extends Widget
{
    /** Dropdown list of themes */
    const MODE_DROPDOWN = 'dropdown';

    /** Full grid of theme swatches */
    const MODE_GRID = 'grid';

    /** Simple light/dark toggle checkbox */
    const MODE_TOGGLE = 'toggle';

    /**
     * @var string Render mode.
     * Use ThemeSwitcher::MODE_* constants.
     */
    public string $mode = self::MODE_DROPDOWN;

    /**
     * @var array Available themes.
     * Defaults to all official DaisyUI themes.
     */
    public array $themes = [
        'light', 'dark', 'cupcake', 'bumblebee', 'emerald', 'corporate',
        'synthwave', 'retro', 'cyberpunk', 'valentine', 'halloween', 'garden',
        'forest', 'aqua', 'lofi', 'pastel', 'fantasy', 'wireframe', 'black',
        'luxury', 'dracula', 'cmyk', 'autumn', 'business', 'acid', 'lemonade',
        'night', 'coffee', 'winter', 'dim', 'nord', 'sunset',
    ];

    /**
     * @var string Default theme applied on first visit.
     * Overridden by localStorage on subsequent visits.
     */
    public string $defaultTheme = 'light';

    /**
     * @var string localStorage key used to persist the selected theme.
     */
    public string $storageKey = 'daisyui-theme';

    /**
     * @var string Dropdown trigger label (MODE_DROPDOWN only).
     */
    public string $label = 'Theme';

    /**
     * @var string Dropdown position (MODE_DROPDOWN only).
     * Values: dropdown-end | dropdown-top | dropdown-bottom | dropdown-left | dropdown-right
     */
    public string $dropdownPosition = 'dropdown-end';

    /**
     * @var string Light theme name used in MODE_TOGGLE.
     */
    public string $lightTheme = 'light';

    /**
     * @var string Dark theme name used in MODE_TOGGLE.
     */
    public string $darkTheme = 'dark';

    public function run(): string
    {
        $this->registerJs();

        return match ($this->mode) {
            self::MODE_TOGGLE   => $this->renderToggle(),
            self::MODE_GRID     => $this->renderGrid(),
            default             => $this->renderDropdown(),
        };
    }

    // -------------------------------------------------------------------------
    // Render modes
    // -------------------------------------------------------------------------

    private function renderDropdown(): string
    {
        $this->addCssClasses('dropdown', $this->dropdownPosition);

        $trigger = Html::button(
            $this->renderPaletteIcon() . Html::encode($this->label) . $this->renderChevron(),
            ['tabindex' => '0', 'role' => 'button', 'class' => 'btn btn-ghost gap-1']
        );

        $items = '';
        foreach ($this->themes as $theme) {
            $items .= Html::tag('li',
                Html::tag('button',
                    Html::tag('span', '', [
                        'class'       => 'theme-swatch w-2 h-2 rounded-full inline-block mr-2',
                        'data-theme'  => $theme,
                        'style'       => 'background-color: oklch(var(--p))',
                    ]) . ucfirst($theme),
                    [
                        'class'           => 'flex items-center gap-1 w-full text-left',
                        'data-set-theme'  => $theme,
                        'type'            => 'button',
                    ]
                )
            );
        }

        $menu = Html::tag('ul', $items, [
            'tabindex' => '0',
            'class'    => 'dropdown-content menu bg-base-100 rounded-box z-[9999] w-52 p-2 shadow-2xl max-h-96 overflow-y-auto flex-nowrap',
        ]);

        return Html::tag('div', $trigger . $menu, $this->options);
    }

    private function renderGrid(): string
    {
        $this->addCssClasses('grid', 'grid-cols-2', 'sm:grid-cols-3', 'md:grid-cols-4', 'gap-2', 'p-4');

        $items = '';
        foreach ($this->themes as $theme) {
            $swatch = Html::tag('div', '', [
                'class'      => 'grid grid-cols-4 rounded-md overflow-hidden w-full',
                'data-theme' => $theme,
            ]);

            // Four color squares
            $swatch = Html::tag('div',
                Html::tag('div', '', ['class' => 'bg-primary col-span-1 h-6']) .
                Html::tag('div', '', ['class' => 'bg-secondary col-span-1 h-6']) .
                Html::tag('div', '', ['class' => 'bg-accent col-span-1 h-6']) .
                Html::tag('div', '', ['class' => 'bg-neutral col-span-1 h-6']),
                ['class' => 'grid grid-cols-4 rounded overflow-hidden w-full', 'data-theme' => $theme]
            );

            $label = Html::tag('span', ucfirst($theme), ['class' => 'text-xs mt-1 text-center']);

            $items .= Html::tag('button',
                $swatch . $label,
                [
                    'class'          => 'flex flex-col items-center gap-1 p-2 rounded-lg hover:bg-base-200 border border-transparent hover:border-base-300 transition-all',
                    'data-set-theme' => $theme,
                    'type'           => 'button',
                    'title'          => ucfirst($theme),
                ]
            );
        }

        return Html::tag('div', $items, $this->options);
    }

    private function renderToggle(): string
    {
        $light = $this->lightTheme;
        $dark  = $this->darkTheme;

        $sunIcon  = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>';
        $moonIcon = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>';

        $input = Html::tag('input', '', [
            'id'             => $this->options['id'] . '-toggle-input',
            'type'           => 'checkbox',
            'class'          => 'theme-controller toggle',
            'data-light'     => $light,
            'data-dark'      => $dark,
            'value'          => $dark,
        ]);

        $html = Html::tag('label', $sunIcon . $input . $moonIcon, [
            'class'       => 'flex cursor-pointer gap-2 items-center',
            'for'         => $this->options['id'] . '-toggle-input',
            'title'       => 'Toggle light/dark theme',
        ]);

        $this->addCssClasses('flex', 'items-center');
        return Html::tag('div', $html, $this->options);
    }

    // -------------------------------------------------------------------------
    // JavaScript
    // -------------------------------------------------------------------------

    private function registerJs(): void
    {
        $key          = Json::encode($this->storageKey);
        $defaultTheme = Json::encode($this->defaultTheme);

        // Core: apply saved theme on load + handle [data-set-theme] clicks
        $js = <<<JS
(function () {
    var STORAGE_KEY  = {$key};
    var DEFAULT      = {$defaultTheme};

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem(STORAGE_KEY, theme);

        // Sync all toggle inputs in the page
        document.querySelectorAll('input.theme-controller[type="checkbox"]').forEach(function (el) {
            el.checked = (el.value === theme || el.getAttribute('data-dark') === theme);
        });
    }

    // 1. Restore saved theme immediately (before paint)
    var saved = localStorage.getItem(STORAGE_KEY) || DEFAULT;
    applyTheme(saved);

    // 2. Dropdown / grid button clicks
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-set-theme]');
        if (btn) {
            applyTheme(btn.getAttribute('data-set-theme'));
            // Close any open dropdown
            document.activeElement && document.activeElement.blur();
        }
    });

    // 3. Toggle checkbox
    document.addEventListener('change', function (e) {
        var el = e.target;
        if (el.matches('input.theme-controller[type="checkbox"]')) {
            var light = el.getAttribute('data-light') || 'light';
            var dark  = el.getAttribute('data-dark')  || 'dark';
            applyTheme(el.checked ? dark : light);
        }
    });
})();
JS;

        $this->view->registerJs($js, \yii\web\View::POS_HEAD);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function renderPaletteIcon(): string
    {
        return '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>';
    }

    private function renderChevron(): string
    {
        return '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>';
    }
}
