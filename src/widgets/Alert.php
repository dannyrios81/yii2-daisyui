<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Alert widget.
 *
 * ```php
 * echo Alert::widget([
 *     'body'        => 'Operation completed successfully.',
 *     'type'        => 'alert-success',
 *     'dismissible' => true,
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/alert/
 */
class Alert extends Widget
{
    /**
     * @var string Alert type.
     * Values: alert-info | alert-success | alert-warning | alert-error
     */
    public string $type = 'alert-info';

    /** @var string Main alert content (HTML allowed) */
    public string $body = '';

    /** @var string|null Optional title rendered in bold */
    public ?string $title = null;

    /** @var bool Render a close (×) button */
    public bool $dismissible = false;

    /** @var string Icon HTML to prepend (SVG or text) */
    public string $icon = '';

    /** @var bool Encode body content */
    public bool $encodeBody = true;

    public function run(): string
    {
        $this->addCssClasses('alert', $this->type);
        $this->options['role'] = 'alert';

        $content = '';

        // Icon
        if ($this->icon !== '') {
            $content .= Html::tag('span', $this->icon, ['class' => 'shrink-0']);
        } else {
            $content .= $this->defaultIcon();
        }

        // Body
        $body = $this->encodeBody ? Html::encode($this->body) : $this->body;
        $inner = $this->title !== null
            ? Html::tag('h3', Html::encode($this->title), ['class' => 'font-bold']) . Html::tag('div', $body, ['class' => 'text-xs'])
            : $body;

        $content .= Html::tag('span', $inner);

        // Dismiss button
        if ($this->dismissible) {
            $script = "this.closest('[role=alert]').remove()";
            $content .= Html::button('✕', [
                'class'   => 'btn btn-sm btn-circle btn-ghost ml-auto',
                'onclick' => $script,
                'aria-label' => 'Close',
            ]);
        }

        return Html::tag('div', $content, $this->options);
    }

    private function defaultIcon(): string
    {
        $icons = [
            'alert-info'    => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="h-6 w-6 shrink-0 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
            'alert-success' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            'alert-warning' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>',
            'alert-error'   => '<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        ];

        return $icons[$this->type] ?? $icons['alert-info'];
    }
}
