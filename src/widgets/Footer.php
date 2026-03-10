<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Footer widget.
 *
 * ```php
 * echo Footer::widget([
 *     'columns' => [
 *         [
 *             'title' => 'Services',
 *             'items' => [
 *                 ['label' => 'Branding',   'url' => '#'],
 *                 ['label' => 'Design',     'url' => '#'],
 *                 ['label' => 'Marketing',  'url' => '#'],
 *             ],
 *         ],
 *         [
 *             'title' => 'Company',
 *             'items' => [
 *                 ['label' => 'About us',  'url' => '#'],
 *                 ['label' => 'Contact',   'url' => '#'],
 *             ],
 *         ],
 *     ],
 *     'copyright' => '© 2025 MyApp. All rights reserved.',
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/footer/
 */
class Footer extends Widget
{
    /**
     * @var array Column groups.
     * Each column:
     *  - title  (string) Column heading (span with footer-title class)
     *  - items  (array)  Links: ['label' => '', 'url' => '', 'options' => []]
     *  - html   (string) Raw HTML instead of auto-generated links
     */
    public array $columns = [];

    /** @var string|null Copyright text shown below the columns */
    public ?string $copyright = null;

    /** @var string|null Logo HTML shown in the footer */
    public ?string $logo = null;

    /** @var string|null Description text below the logo */
    public ?string $description = null;

    /** @var bool Centered layout */
    public bool $center = false;

    /** @var bool Encode column item labels */
    public bool $encodeLabels = true;

    public function run(): string
    {
        $this->addCssClasses('footer', 'bg-neutral', 'text-neutral-content', 'p-10');

        if ($this->center) {
            $this->addCssClasses('footer-center');
        }

        $html = '';

        // Logo + description column
        if ($this->logo !== null || $this->description !== null) {
            $aside  = $this->logo ?? '';
            $aside .= $this->description !== null
                ? Html::tag('p', Html::encode($this->description))
                : '';
            $html  .= Html::tag('aside', $aside);
        }

        // Link columns
        foreach ($this->columns as $column) {
            $colHtml = '';

            if (!empty($column['title'])) {
                $colHtml .= Html::tag('h6', Html::encode($column['title']), ['class' => 'footer-title']);
            }

            if (!empty($column['html'])) {
                $colHtml .= $column['html'];
            } else {
                foreach ($column['items'] ?? [] as $item) {
                    $label = $this->encodeLabels ? Html::encode($item['label'] ?? '') : ($item['label'] ?? '');
                    $colHtml .= Html::a($label, $item['url'] ?? '#', array_merge(['class' => 'link link-hover'], $item['options'] ?? []));
                }
            }

            $html .= Html::tag('nav', $colHtml);
        }

        $footerHtml = Html::tag('footer', $html, $this->options);

        // Copyright row
        if ($this->copyright !== null) {
            $footerHtml .= Html::tag('footer',
                Html::tag('aside', Html::encode($this->copyright)),
                ['class' => 'footer footer-center bg-base-300 text-base-content p-4']
            );
        }

        return $footerHtml;
    }
}
