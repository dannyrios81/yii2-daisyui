<?php

namespace iguazoft\daisyui;

use yii\base\BootstrapInterface;

/**
 * DaisyUI Bootstrap class.
 *
 * Registers the extension with Yii2. Configured via composer.json "extra.bootstrap".
 *
 * Optional application config:
 * ```php
 * // config/web.php
 * 'components' => [
 *     'view' => [
 *         'theme' => [
 *             'pathMap' => ['@app/views' => '@app/themes/daisyui'],
 *         ],
 *     ],
 * ],
 * 'params' => [
 *     'daisyui' => [
 *         'theme'   => 'light',   // default DaisyUI data-theme
 *         'useCdn'  => true,
 *     ],
 * ],
 * ```
 */
class DaisyUI implements BootstrapInterface
{
    public function bootstrap($app): void
    {
        // Register alias for referencing extension resources
        \Yii::setAlias('@iguazoft/daisyui', dirname(__DIR__) . '/src');

        // Inject data-theme attribute on the <html> tag if configured
        if ($app instanceof \yii\web\Application) {
            $theme = \Yii::$app->params['daisyui']['theme'] ?? null;

            if ($theme !== null) {
                $app->view->on(\yii\base\View::EVENT_BEGIN_PAGE, function () use ($theme) {
                    $script = "document.documentElement.setAttribute('data-theme', " . json_encode($theme) . ");";
                    \Yii::$app->view->registerJs($script, \yii\web\View::POS_HEAD);
                });
            }
        }
    }
}
