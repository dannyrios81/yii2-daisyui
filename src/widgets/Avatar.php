<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Avatar widget.
 *
 * ```php
 * // Simple avatar
 * echo Avatar::widget(['src' => '/img/user.jpg', 'alt' => 'User']);
 *
 * // With ring and online indicator
 * echo Avatar::widget([
 *     'src'    => '/img/user.jpg',
 *     'ring'   => 'ring-primary',
 *     'online' => true,
 *     'size'   => 'w-16',
 * ]);
 *
 * // Placeholder (initials)
 * echo Avatar::widget(['placeholder' => 'JD', 'color' => 'bg-primary text-primary-content']);
 *
 * // Group
 * echo Avatar::group([
 *     ['src' => '/img/1.jpg'],
 *     ['src' => '/img/2.jpg'],
 *     ['placeholder' => '+3'],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/avatar/
 */
class Avatar extends Widget
{
    /** @var string|null Image URL */
    public ?string $src = null;

    /** @var string Image alt text */
    public string $alt = '';

    /** @var string|null Placeholder text (initials) shown when no src */
    public ?string $placeholder = null;

    /** @var string Placeholder background + text color classes */
    public string $color = 'bg-neutral text-neutral-content';

    /**
     * @var string Avatar size (Tailwind width class).
     * e.g. 'w-10', 'w-16', 'w-24'
     */
    public string $size = 'w-12';

    /** @var string Border radius: 'rounded-full' | 'rounded-xl' | 'rounded' | 'rounded-none' */
    public string $rounded = 'rounded-full';

    /**
     * @var string Ring color class.
     * e.g. 'ring-primary', 'ring-secondary'. Empty = no ring.
     */
    public string $ring = '';

    /** @var string Ring offset class. e.g. 'ring-offset-base-100' */
    public string $ringOffset = 'ring-offset-base-100';

    /** @var bool Show green online indicator */
    public bool $online = false;

    /** @var bool Show grey offline indicator */
    public bool $offline = false;

    /**
     * Render a group of overlapping avatars.
     *
     * @param array $avatars Array of Avatar config arrays
     * @param array $options Options for the wrapper div
     */
    public static function group(array $avatars, array $options = []): string
    {
        Html::addCssClass($options, 'avatar-group -space-x-6');
        $html = '';
        foreach ($avatars as $config) {
            $config['registerAssets'] = false;
            $html .= static::widget($config);
        }
        return Html::tag('div', $html, $options);
    }

    public function run(): string
    {
        $wrapClasses = array_filter([
            'avatar',
            $this->placeholder !== null ? 'placeholder' : '',
            $this->online  ? 'online'  : '',
            $this->offline ? 'offline' : '',
        ]);

        $this->addCssClasses(...$wrapClasses);

        $innerClasses = array_filter([
            $this->size,
            $this->rounded,
            $this->ring !== '' ? "ring {$this->ring} ring-offset-2 {$this->ringOffset}" : '',
            $this->placeholder !== null ? $this->color : '',
        ]);

        $innerHtml = $this->src !== null
            ? Html::img($this->src, ['alt' => $this->alt])
            : Html::tag('span', Html::encode($this->placeholder ?? ''), ['class' => 'text-xl']);

        return Html::tag('div',
            Html::tag('div', $innerHtml, ['class' => implode(' ', $innerClasses)]),
            $this->options
        );
    }
}
