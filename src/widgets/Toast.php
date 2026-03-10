<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Toast widget.
 *
 * Renders flash messages from Yii session or custom messages.
 *
 * Auto-renders flash messages:
 * ```php
 * echo Toast::widget(); // reads Yii::$app->session->getAllFlashes()
 * ```
 *
 * Custom messages:
 * ```php
 * echo Toast::widget([
 *     'messages' => [
 *         ['type' => 'alert-success', 'body' => 'Saved!'],
 *         ['type' => 'alert-error',   'body' => 'Something went wrong.'],
 *     ],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/toast/
 */
class Toast extends Widget
{
    /**
     * @var array Custom messages.
     * Each: ['type' => 'alert-*', 'body' => '...', 'dismissible' => true]
     * If empty, flash messages from session are used.
     */
    public array $messages = [];

    /**
     * @var string Horizontal position.
     * Values: toast-start | toast-center | toast-end (default)
     */
    public string $horizontal = 'toast-end';

    /**
     * @var string Vertical position.
     * Values: toast-top | toast-middle | toast-bottom (default)
     */
    public string $vertical = 'toast-bottom';

    /** @var bool Auto-dismiss after timeout (requires JS) */
    public bool $autoDismiss = true;

    /** @var int Auto-dismiss timeout in milliseconds */
    public int $autoDismissTimeout = 4000;

    /** @var bool Read from Yii flash messages */
    public bool $useFlash = true;

    /** Flash key => DaisyUI alert class mapping */
    public array $flashTypeMap = [
        'success' => 'alert-success',
        'error'   => 'alert-error',
        'warning' => 'alert-warning',
        'info'    => 'alert-info',
        'danger'  => 'alert-error',
    ];

    public function run(): string
    {
        $allMessages = $this->messages;

        if ($this->useFlash && \Yii::$app->has('session')) {
            $flashes = \Yii::$app->session->getAllFlashes(true);
            foreach ($flashes as $type => $data) {
                $alertType = $this->flashTypeMap[$type] ?? 'alert-info';
                $items = is_array($data) ? $data : [$data];
                foreach ($items as $body) {
                    $allMessages[] = ['type' => $alertType, 'body' => $body, 'dismissible' => true];
                }
            }
        }

        if (empty($allMessages)) {
            return '';
        }

        $this->addCssClasses('toast', $this->horizontal, $this->vertical);

        $inner = '';
        foreach ($allMessages as $msg) {
            $type        = $msg['type']        ?? 'alert-info';
            $body        = $msg['body']        ?? '';
            $dismissible = $msg['dismissible'] ?? false;

            $inner .= Alert::widget([
                'type'            => $type,
                'body'            => $body,
                'dismissible'     => $dismissible,
                'registerAssets'  => false,
            ]);
        }

        if ($this->autoDismiss) {
            $timeout = $this->autoDismissTimeout;
            $id      = $this->options['id'];
            $this->view->registerJs(
                "setTimeout(function(){ var el = document.getElementById('{$id}'); if(el) el.remove(); }, {$timeout});"
            );
        }

        return Html::tag('div', $inner, $this->options);
    }
}
