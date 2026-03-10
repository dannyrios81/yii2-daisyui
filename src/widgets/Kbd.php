<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI KBD (Keyboard key) widget.
 *
 * ```php
 * echo Kbd::widget(['key' => 'Ctrl']);
 * echo Kbd::combo(['Ctrl', 'K']);
 * echo Kbd::widget(['key' => 'F5', 'size' => 'kbd-lg']);
 * ```
 *
 * @see https://daisyui.com/components/kbd/
 */
class Kbd extends Widget
{
    /** @var string Key label */
    public string $key = '';

    /**
     * @var string Size modifier.
     * Values: kbd-xs | kbd-sm | kbd-md | kbd-lg
     */
    public string $size = '';

    /** @var bool Encode the key label */
    public bool $encodeKey = true;

    /**
     * Render a keyboard shortcut combination (keys joined by +).
     *
     * @param string[] $keys   Key labels
     * @param string   $size   Size modifier
     * @param string   $separator HTML between keys (default ' + ')
     */
    public static function combo(array $keys, string $size = '', string $separator = ' + '): string
    {
        $parts = [];
        foreach ($keys as $key) {
            $parts[] = static::widget(['key' => $key, 'size' => $size]);
        }
        return implode($separator, $parts);
    }

    public function run(): string
    {
        $this->addCssClasses('kbd', $this->size);
        $label = $this->encodeKey ? Html::encode($this->key) : $this->key;
        return Html::tag('kbd', $label, $this->options);
    }
}
