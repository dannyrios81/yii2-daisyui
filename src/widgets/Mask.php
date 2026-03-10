<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Mask widget.
 *
 * Clips images or elements into predefined shapes.
 *
 * ```php
 * echo Mask::widget([
 *     'src'   => '/img/photo.jpg',
 *     'shape' => 'mask-hexagon',
 *     'size'  => 'w-24 h-24',
 * ]);
 *
 * // Custom content instead of image
 * echo Mask::widget([
 *     'content' => '<div class="bg-primary w-full h-full flex items-center justify-center text-white">★</div>',
 *     'shape'   => 'mask-heart',
 *     'size'    => 'w-32 h-32',
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/mask/
 */
class Mask extends Widget
{
    /** @var string|null Image URL */
    public ?string $src = null;

    /** @var string Image alt */
    public string $alt = '';

    /** @var string|null Custom content HTML (used when src is null) */
    public ?string $content = null;

    /**
     * @var string Mask shape class.
     * Values: mask-squircle | mask-heart | mask-hexagon | mask-hexagon-2 |
     *         mask-decagon | mask-pentagon | mask-diamond | mask-square |
     *         mask-circle | mask-parallelogram | mask-parallelogram-2 |
     *         mask-parallelogram-3 | mask-parallelogram-4 | mask-star | mask-star-2 |
     *         mask-triangle | mask-triangle-2 | mask-triangle-3 | mask-triangle-4
     */
    public string $shape = 'mask-squircle';

    /** @var string Width + height classes. e.g. 'w-24 h-24' */
    public string $size = 'w-24 h-24';

    public function run(): string
    {
        if ($this->src !== null) {
            // Apply mask directly to the img tag
            Html::addCssClass($this->options, ['mask', $this->shape, $this->size]);
            return Html::img($this->src, array_merge(['alt' => $this->alt], $this->options));
        }

        $this->addCssClasses('mask', $this->shape, $this->size);
        return Html::tag('div', $this->content ?? '', $this->options);
    }
}
