<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;
use yii\helpers\Json;

/**
 * DaisyUI Countdown widget.
 *
 * Static display:
 * ```php
 * echo Countdown::widget(['hours' => 1, 'minutes' => 30, 'seconds' => 0]);
 * ```
 *
 * Live countdown to a target datetime:
 * ```php
 * echo Countdown::widget([
 *     'targetDate' => '2025-12-31T23:59:59',
 *     'showDays'   => true,
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/countdown/
 */
class Countdown extends Widget
{
    /** @var int|null Static hours value (0–23). Null = use targetDate. */
    public ?int $hours = null;

    /** @var int|null Static minutes value (0–59) */
    public ?int $minutes = null;

    /** @var int|null Static seconds value (0–59) */
    public ?int $seconds = null;

    /** @var int|null Static days value */
    public ?int $days = null;

    /**
     * @var string|null ISO datetime string for live countdown.
     * e.g. '2025-12-31T23:59:59'
     */
    public ?string $targetDate = null;

    /** @var bool Show days section */
    public bool $showDays = false;

    /** @var bool Show hours section */
    public bool $showHours = true;

    /** @var bool Show minutes section */
    public bool $showMinutes = true;

    /** @var bool Show seconds section */
    public bool $showSeconds = true;

    /** @var bool Show labels (days/hours/min/sec) */
    public bool $showLabels = true;

    /** @var string Text size class. e.g. 'text-5xl', 'text-2xl' */
    public string $textSize = 'text-5xl';

    public function init(): void
    {
        parent::init();
    }

    public function run(): string
    {
        $widgetId = $this->options['id'];

        if ($this->targetDate !== null) {
            $this->registerCountdownJs($widgetId);
        }

        $this->addCssClasses('flex', 'gap-5', 'items-center', 'justify-center');

        $html = '';

        if ($this->showDays || $this->days !== null) {
            $val   = $this->days ?? 0;
            $html .= $this->renderUnit($widgetId, 'days', $val, 'days');
        }

        if ($this->showHours) {
            $val   = $this->hours ?? 0;
            $html .= $this->renderUnit($widgetId, 'hours', $val, 'hours');
        }

        if ($this->showMinutes) {
            $val   = $this->minutes ?? 0;
            $html .= $this->renderUnit($widgetId, 'minutes', $val, 'min');
        }

        if ($this->showSeconds) {
            $val   = $this->seconds ?? 0;
            $html .= $this->renderUnit($widgetId, 'seconds', $val, 'sec');
        }

        return Html::tag('div', $html, $this->options);
    }

    private function renderUnit(string $widgetId, string $unit, int $value, string $label): string
    {
        $span = Html::tag('span',
            Html::tag('span', '', [
                'id'    => "{$widgetId}-{$unit}",
                'class' => "countdown {$this->textSize} font-mono font-semibold",
                'style' => "--value:{$value}",
            ])
        );

        if ($this->showLabels) {
            return Html::tag('div', $span . Html::tag('span', $label, ['class' => 'text-xs text-center']), ['class' => 'flex flex-col items-center gap-1']);
        }

        return $span;
    }

    private function registerCountdownJs(string $widgetId): void
    {
        $target = Json::encode($this->targetDate);
        $days   = $this->showDays   ? 'true' : 'false';
        $hours  = $this->showHours  ? 'true' : 'false';
        $mins   = $this->showMinutes ? 'true' : 'false';
        $secs   = $this->showSeconds ? 'true' : 'false';

        $js = <<<JS
(function(){
    var target = new Date({$target});
    var id     = {$this->view->renderFile};

    function update() {
        var now  = new Date();
        var diff = Math.max(0, Math.floor((target - now) / 1000));

        var d = Math.floor(diff / 86400);
        var h = Math.floor((diff % 86400) / 3600);
        var m = Math.floor((diff % 3600)  / 60);
        var s = diff % 60;

        function set(unitId, val) {
            var el = document.getElementById(unitId);
            if (el) el.style.setProperty('--value', val);
        }

        if ({$days})  set('{$widgetId}-days',    d);
        if ({$hours}) set('{$widgetId}-hours',   h);
        if ({$mins})  set('{$widgetId}-minutes', m);
        if ({$secs})  set('{$widgetId}-seconds', s);

        if (diff > 0) requestAnimationFrame(update);
    }
    update();
})();
JS;
        $this->view->registerJs($js);
    }
}
