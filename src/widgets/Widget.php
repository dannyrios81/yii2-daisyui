<?php

namespace iguazoft\daisyui\widgets;

use iguazoft\daisyui\DaisyUIAsset;
use yii\base\Widget as BaseWidget;
use yii\helpers\Html;

/**
 * Base Widget for all DaisyUI components.
 *
 * Automatically registers the DaisyUI asset bundle and provides
 * common helpers for CSS class merging.
 */
abstract class Widget extends BaseWidget
{
    /**
     * @var array HTML options for the root element.
     */
    public array $options = [];

    /**
     * @var bool Whether to automatically register DaisyUI assets.
     */
    public bool $registerAssets = true;

    public function init(): void
    {
        parent::init();

        if ($this->registerAssets) {
            DaisyUIAsset::register($this->view);
        }

        if (!isset($this->options['id'])) {
            $this->options['id'] = $this->getId();
        }
    }

    /**
     * Merges CSS classes into $this->options.
     */
    protected function addCssClasses(string ...$classes): void
    {
        foreach ($classes as $class) {
            if ($class !== '') {
                Html::addCssClass($this->options, $class);
            }
        }
    }

    /**
     * Merges CSS classes into a given options array.
     */
    protected function mergeCssClasses(array &$options, string ...$classes): void
    {
        foreach ($classes as $class) {
            if ($class !== '') {
                Html::addCssClass($options, $class);
            }
        }
    }
}
