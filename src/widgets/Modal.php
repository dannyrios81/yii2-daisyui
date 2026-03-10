<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Modal widget (uses <dialog> element).
 *
 * ```php
 * // Trigger button
 * echo Html::button('Open Modal', [
 *     'onclick' => "document.getElementById('my-modal').showModal()",
 *     'class'   => 'btn btn-primary',
 * ]);
 *
 * // Modal
 * echo Modal::widget([
 *     'id'      => 'my-modal',
 *     'title'   => 'Confirm Action',
 *     'body'    => 'Are you sure you want to delete this item?',
 *     'actions' => '<button class="btn btn-error">Delete</button>',
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/modal/
 */
class Modal extends Widget
{
    /** @var string Modal title */
    public string $title = '';

    /** @var string|null Modal body content */
    public ?string $body = null;

    /** @var string|null HTML for the modal-action section */
    public ?string $actions = null;

    /** @var bool Show close button (×) in the top-right */
    public bool $showClose = true;

    /** @var bool Close when clicking the backdrop */
    public bool $closeOnBackdrop = true;

    /** @var string Responsive size modifier */
    public string $size = '';

    /** @var array Options for the box div */
    public array $boxOptions = [];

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
        $this->options['class'] = 'modal';

        if ($this->beginEndMode) {
            $boxClasses = array_filter(['modal-box', $this->size]);
            $boxOptions = array_merge(
                ['class' => implode(' ', $boxClasses)],
                $this->boxOptions
            );

            echo Html::beginTag('dialog', $this->options);

            if ($this->closeOnBackdrop) {
                // Clicking the backdrop (<form method="dialog">) closes the modal
                echo Html::beginTag('form', ['method' => 'dialog', 'class' => 'modal-backdrop']);
                echo Html::button('close', ['class' => 'btn btn-sm btn-circle btn-ghost absolute right-2 top-2', 'aria-label' => 'Close']);
                echo Html::endTag('form');
            }

            echo Html::beginTag('div', $boxOptions);

            if ($this->showClose) {
                echo Html::button('✕', [
                    'class'      => 'btn btn-sm btn-circle btn-ghost absolute right-2 top-2',
                    'onclick'    => "this.closest('dialog').close()",
                    'aria-label' => 'Close',
                    'type'       => 'button',
                ]);
            }

            if ($this->title !== '') {
                echo Html::tag('h3', Html::encode($this->title), ['class' => 'font-bold text-lg']);
            }
        }
    }

    public function run(): string
    {
        if ($this->beginEndMode) {
            $html  = Html::endTag('div');   // modal-box
            $html .= Html::endTag('dialog'); // dialog
            return $html;
        }

        return $this->renderModal();
    }

    private function renderModal(): string
    {
        $boxClasses = array_filter(['modal-box', $this->size]);
        $boxOptions = array_merge(
            ['class' => implode(' ', $boxClasses)],
            $this->boxOptions
        );

        $inner = '';

        if ($this->showClose) {
            $inner .= Html::button('✕', [
                'class'      => 'btn btn-sm btn-circle btn-ghost absolute right-2 top-2',
                'onclick'    => "this.closest('dialog').close()",
                'aria-label' => 'Close',
                'type'       => 'button',
            ]);
        }

        if ($this->title !== '') {
            $inner .= Html::tag('h3', Html::encode($this->title), ['class' => 'font-bold text-lg']);
        }

        if ($this->body !== null) {
            $inner .= Html::tag('p', $this->body, ['class' => 'py-4']);
        }

        if ($this->actions !== null) {
            $inner .= Html::tag('div', $this->actions, ['class' => 'modal-action']);
        }

        $box = Html::tag('div', $inner, $boxOptions);

        $backdrop = '';
        if ($this->closeOnBackdrop) {
            $backdrop = Html::tag('form', '', ['method' => 'dialog', 'class' => 'modal-backdrop']);
        }

        return Html::tag('dialog', $box . $backdrop, $this->options);
    }
}
