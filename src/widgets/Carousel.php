<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Carousel widget.
 *
 * ```php
 * echo Carousel::widget([
 *     'items' => [
 *         ['src' => '/img/1.jpg', 'alt' => 'Slide 1'],
 *         ['src' => '/img/2.jpg', 'alt' => 'Slide 2'],
 *         ['content' => '<div class="...">Custom HTML</div>'],
 *     ],
 * ]);
 * ```
 *
 * With navigation arrows:
 * ```php
 * echo Carousel::widget([
 *     'arrows' => true,
 *     'items'  => [
 *         ['src' => '/img/1.jpg'],
 *         ['src' => '/img/2.jpg'],
 *     ],
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/carousel/
 */
class Carousel extends Widget
{
    /**
     * @var array Carousel items.
     * Each item:
     *  - src     (string) Image URL
     *  - alt     (string) Image alt
     *  - content (string) Custom HTML (replaces image)
     *  - id      (string) Custom ID for the slide anchor
     */
    public array $items = [];

    /**
     * @var string Scroll snap direction.
     * Values: 'start' | 'center' | 'end'
     */
    public string $snap = 'start';

    /** @var bool Vertical carousel */
    public bool $vertical = false;

    /** @var bool Show previous/next arrow buttons (using anchor links) */
    public bool $arrows = false;

    /** @var bool Show dot indicator buttons below */
    public bool $dots = false;

    /** @var string Width class for each slide. e.g. 'w-full', 'w-96' */
    public string $slideWidth = 'w-full';

    /** @var string Height class for each slide. e.g. 'h-64', 'h-96' */
    public string $slideHeight = 'h-64';

    public function run(): string
    {
        $classes = array_filter([
            'carousel',
            "carousel-{$this->snap}",
            $this->vertical ? 'carousel-vertical' : '',
            'w-full',
        ]);

        $this->addCssClasses(...$classes);

        $wrapperId = $this->options['id'];
        $slides    = '';
        $dotsHtml  = '';
        $total     = count($this->items);

        foreach ($this->items as $i => $item) {
            $slideId  = $item['id'] ?? "{$wrapperId}-slide-{$i}";
            $prevId   = $i > 0          ? ($this->items[$i - 1]['id'] ?? "{$wrapperId}-slide-" . ($i - 1)) : ($this->items[$total - 1]['id'] ?? "{$wrapperId}-slide-" . ($total - 1));
            $nextId   = $i < $total - 1 ? ($this->items[$i + 1]['id'] ?? "{$wrapperId}-slide-" . ($i + 1)) : ($this->items[0]['id'] ?? "{$wrapperId}-slide-0");

            $inner = '';
            if ($this->arrows) {
                $inner .= Html::tag('div',
                    Html::a('❮', "#{$prevId}", ['class' => 'btn btn-circle btn-sm']) .
                    Html::a('❯', "#{$nextId}", ['class' => 'btn btn-circle btn-sm']),
                    ['class' => 'absolute left-5 right-5 top-1/2 flex -translate-y-1/2 transform justify-between']
                );
            }

            if (!empty($item['content'])) {
                $inner .= $item['content'];
            } else {
                $inner .= Html::img($item['src'] ?? '', ['alt' => $item['alt'] ?? '', 'class' => 'w-full h-full object-cover']);
            }

            $slides .= Html::tag('div', $inner, [
                'id'    => $slideId,
                'class' => "carousel-item relative {$this->slideWidth} {$this->slideHeight}",
            ]);

            if ($this->dots) {
                $dotsHtml .= Html::a((string)($i + 1), "#{$slideId}", ['class' => 'btn btn-xs']);
            }
        }

        $html = Html::tag('div', $slides, $this->options);

        if ($this->dots && $dotsHtml !== '') {
            $html .= Html::tag('div', $dotsHtml, ['class' => 'flex justify-center w-full py-2 gap-2']);
        }

        return $html;
    }
}
