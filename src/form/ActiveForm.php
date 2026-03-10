<?php

namespace iguazoft\daisyui\form;

use iguazoft\daisyui\DaisyUIAsset;

/**
 * DaisyUI ActiveForm.
 *
 * Extends Yii2's ActiveForm with DaisyUI-styled defaults.
 *
 * ```php
 * $form = ActiveForm::begin(['id' => 'my-form']);
 * echo $form->field($model, 'username');
 * echo $form->field($model, 'email')->textInput(['placeholder' => 'you@example.com']);
 * echo $form->field($model, 'role')->dropdownList($roles);
 * echo $form->field($model, 'active')->toggle();
 * ActiveForm::end();
 * ```
 */
class ActiveForm extends \yii\widgets\ActiveForm
{
    /** @var string Default ActiveField class */
    public $fieldClass = ActiveField::class;

    /** @var array Default field config */
    public $fieldConfig = [
        'template'     => "{label}\n{input}\n{hint}\n{error}",
        'options'      => ['class' => 'form-control w-full mb-4'],
        'labelOptions' => ['class' => 'label'],
        'errorOptions' => ['tag' => 'span', 'class' => 'label-text-alt text-error'],
        'hintOptions'  => ['tag' => 'div', 'class' => 'label-text-alt text-base-content/60 mt-1'],
    ];

    public function init(): void
    {
        parent::init();
        DaisyUIAsset::register($this->view);
    }
}
