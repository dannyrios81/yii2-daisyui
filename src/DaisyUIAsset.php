<?php

namespace iguazoft\daisyui;

use yii\web\AssetBundle;

/**
 * DaisyUI Asset Bundle
 *
 * Registers Tailwind CSS and DaisyUI via CDN.
 * For production, consider using a local build with PostCSS.
 *
 * @property string $version DaisyUI version to load
 */
class DaisyUIAsset extends AssetBundle
{
    /** @var string DaisyUI version */
    public string $daisyuiVersion = '4';

    /** @var string Tailwind CDN version */
    public string $tailwindVersion = '3';

    /** @var bool Use CDN (true) or local build (false) */
    public bool $useCdn = true;

    /** @var string|null Local CSS path relative to @webroot (when useCdn = false) */
    public ?string $localCssPath = null;

    public $depends = [];

    public function init(): void
    {
        parent::init();

        $view = \Yii::$app->view;

        if ($this->useCdn) {
            // Tailwind CSS Play CDN (development only)
            $view->registerJsFile(
                'https://cdn.tailwindcss.com',
                ['position' => \yii\web\View::POS_HEAD]
            );

            // DaisyUI via CDN
            $view->registerCssFile(
                "https://cdn.jsdelivr.net/npm/daisyui@{$this->daisyuiVersion}/dist/full.min.css",
                ['rel' => 'stylesheet', 'type' => 'text/css']
            );

            // Configure Tailwind to work with DaisyUI
            $view->registerJs(
                'tailwind.config = { plugins: [] }',
                \yii\web\View::POS_HEAD
            );
        } elseif ($this->localCssPath) {
            $view->registerCssFile($this->localCssPath);
        }
    }
}
