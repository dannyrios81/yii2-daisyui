<?php

namespace iguazoft\daisyui\form;

use yii\helpers\Html;

/**
 * DaisyUI ActiveField.
 *
 * Extends Yii2's ActiveField with DaisyUI component classes for every
 * input type. All standard Yii2 methods work — only the CSS classes change.
 *
 * Additional DaisyUI-specific inputs:
 *
 * ```php
 * // Toggle (checkbox styled as switch)
 * $form->field($model, 'active')->toggle();
 *
 * // Range slider
 * $form->field($model, 'volume')->range(['min' => 0, 'max' => 100]);
 *
 * // Rating (star input)
 * $form->field($model, 'rating')->rating(['max' => 5]);
 *
 * // File input styled
 * $form->field($model, 'avatar')->fileInput();
 * ```
 */
class ActiveField extends \yii\widgets\ActiveField
{
    public $template     = "{label}\n{input}\n{hint}\n{error}";
    public $options      = ['class' => 'form-control w-full mb-4'];
    public $labelOptions = ['class' => 'label'];
    public $errorOptions = ['tag' => 'span', 'class' => 'label-text-alt text-error'];
    public $hintOptions  = ['tag' => 'div', 'class' => 'label-text-alt text-base-content/60 mt-1'];

    // -------------------------------------------------------------------------
    // Overridden standard inputs
    // -------------------------------------------------------------------------

    public function textInput($options = []): static
    {
        Html::addCssClass($options, 'input input-bordered w-full');
        return parent::textInput($options);
    }

    public function passwordInput($options = []): static
    {
        Html::addCssClass($options, 'input input-bordered w-full');
        return parent::passwordInput($options);
    }

    public function textarea($options = []): static
    {
        Html::addCssClass($options, 'textarea textarea-bordered w-full');
        return parent::textarea($options);
    }

    public function dropdownList($items, $options = []): static
    {
        Html::addCssClass($options, 'select select-bordered w-full');
        return parent::dropdownList($items, $options);
    }

    public function fileInput($options = []): static
    {
        Html::addCssClass($options, 'file-input file-input-bordered w-full');
        return parent::fileInput($options);
    }

    public function checkbox($options = [], $enclosedByLabel = true): static
    {
        Html::addCssClass($options, 'checkbox');
        // DaisyUI checkboxes use a horizontal label
        $this->template = "<div class=\"form-control\">\n<label class=\"label cursor-pointer\">\n<span class=\"label-text\">{label}</span>\n{input}\n</label>\n{hint}\n{error}</div>";
        return parent::checkbox($options, false);
    }

    public function radio($options = [], $enclosedByLabel = true): static
    {
        Html::addCssClass($options, 'radio');
        $this->template = "<div class=\"form-control\">\n<label class=\"label cursor-pointer\">\n<span class=\"label-text\">{label}</span>\n{input}\n</label>\n{hint}\n{error}</div>";
        return parent::radio($options, false);
    }

    // -------------------------------------------------------------------------
    // DaisyUI-specific inputs
    // -------------------------------------------------------------------------

    /**
     * Toggle (styled checkbox / switch).
     *
     * @param array  $options   HTML options for the input
     * @param string $color     Color modifier: toggle-primary | toggle-secondary | etc.
     */
    public function toggle(array $options = [], string $color = 'toggle-primary'): static
    {
        Html::addCssClass($options, "toggle {$color}");
        $this->template = "<div class=\"form-control\">\n<label class=\"label cursor-pointer\">\n<span class=\"label-text\">{label}</span>\n{input}\n</label>\n{hint}\n{error}</div>";
        return parent::checkbox($options, false);
    }

    /**
     * Range slider.
     *
     * @param array  $options HTML options (min, max, step, etc.)
     * @param string $color   Color modifier: range-primary | range-secondary | etc.
     */
    public function range(array $options = [], string $color = 'range-primary'): static
    {
        Html::addCssClass($options, "range {$color}");
        return $this->input('range', $options);
    }

    /**
     * Rating (star) input.
     *
     * @param array $options Options. Use 'max' to control max stars (default 5).
     * @param string $color  Color modifier: rating-warning (default) | etc.
     */
    public function rating(array $options = [], string $color = 'rating-warning'): static
    {
        $max    = $options['max'] ?? 5;
        $name   = Html::getInputName($this->model, $this->attribute);
        $value  = Html::getAttributeValue($this->model, $this->attribute);

        $inputs = '';
        for ($i = 1; $i <= $max; $i++) {
            $checked  = ($value == $i);
            $inputs  .= Html::input('radio', $name, $i, [
                'class'   => "mask mask-star-2 {$color}",
                'checked' => $checked,
            ]);
        }

        $ratingDiv = Html::tag('div', $inputs, ['class' => 'rating']);

        $this->parts['{input}'] = $ratingDiv;
        $this->template         = "{label}\n{input}\n{hint}\n{error}";

        return $this;
    }

    // -------------------------------------------------------------------------
    // Variant helpers
    // -------------------------------------------------------------------------

    /**
     * Set input size: input-xs | input-sm | input-md | input-lg
     */
    public function size(string $size): static
    {
        // Applied to the next textInput / textarea call via a stored option.
        // For now, a convenient way is to add a class to the field options.
        Html::addCssClass($this->inputOptions, $size);
        return $this;
    }

    /**
     * Set input color: input-primary | input-secondary | input-accent | etc.
     */
    public function color(string $color): static
    {
        Html::addCssClass($this->inputOptions, $color);
        return $this;
    }

    // -------------------------------------------------------------------------
    // Label wrapper helper (DaisyUI label uses nested spans)
    // -------------------------------------------------------------------------

    protected function renderLabelParts(string $label = null, array $options = []): void
    {
        // Wrap content in label-text span for proper DaisyUI styling
        if ($label !== null) {
            $label = Html::tag('span', $label, ['class' => 'label-text']);
        }

        parent::renderLabelParts($label, $options);
    }
}
