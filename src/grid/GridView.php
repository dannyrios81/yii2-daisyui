<?php

namespace iguazoft\daisyui\grid;

use iguazoft\daisyui\DaisyUIAsset;
use iguazoft\daisyui\widgets\Badge;
use yii\helpers\Html;

/**
 * DaisyUI GridView.
 *
 * Extends Yii2's GridView with DaisyUI table styles and a card wrapper.
 *
 * ```php
 * echo GridView::widget([
 *     'dataProvider' => $dataProvider,
 *     'filterModel'  => $searchModel,
 *     'columns'      => [
 *         'id',
 *         'name',
 *         'status:badgeStatus',   // custom format
 *         ['class' => 'yii\grid\ActionColumn'],
 *     ],
 * ]);
 * ```
 */
class GridView extends \yii\grid\GridView
{
    /** @var bool Wrap the grid in a DaisyUI card */
    public bool $card = true;

    /** @var bool Zebra striping */
    public bool $zebra = true;

    /** @var bool Pinned rows on hover */
    public bool $pinRows = false;

    /** @var bool Pinned columns on hover */
    public bool $pinCols = false;

    /** @var string Table size: table-xs | table-sm | table-md | table-lg */
    public string $tableSize = 'table-sm';

    /** @var string Card title (only when $card = true) */
    public string $cardTitle = '';

    /** @var string HTML injected in the card header after the title */
    public string $cardHeaderHtml = '';

    public $tableOptions         = ['class' => 'table'];
    public $headerRowOptions     = [];
    public $filterRowOptions     = ['class' => 'filters'];
    public $summaryOptions       = ['tag' => 'div', 'class' => 'text-sm text-base-content/60 mb-2'];
    public $emptyTextOptions     = ['class' => 'text-center text-base-content/40 py-8'];
    public $pager                = ['class' => \iguazoft\daisyui\grid\LinkPager::class];

    public function init(): void
    {
        parent::init();
        DaisyUIAsset::register($this->view);

        // Build table classes
        $classes = array_filter([
            'table',
            $this->tableSize,
            $this->zebra    ? 'table-zebra'    : '',
            $this->pinRows  ? 'table-pin-rows' : '',
            $this->pinCols  ? 'table-pin-cols' : '',
        ]);

        $this->tableOptions = ['class' => implode(' ', $classes)];
    }

    public function run(): void
    {
        if ($this->card) {
            echo Html::beginTag('div', ['class' => 'card bg-base-100 shadow-xl']);
            echo Html::beginTag('div', ['class' => 'card-body p-0']);

            if ($this->cardTitle !== '' || $this->cardHeaderHtml !== '') {
                echo Html::beginTag('div', ['class' => 'flex items-center justify-between px-6 py-4 border-b border-base-200']);
                if ($this->cardTitle !== '') {
                    echo Html::tag('h2', Html::encode($this->cardTitle), ['class' => 'card-title text-lg']);
                }
                if ($this->cardHeaderHtml !== '') {
                    echo $this->cardHeaderHtml;
                }
                echo Html::endTag('div');
            }

            echo Html::beginTag('div', ['class' => 'overflow-x-auto']);
        }

        parent::run();

        if ($this->card) {
            echo Html::endTag('div'); // overflow-x-auto
            echo Html::endTag('div'); // card-body
            echo Html::endTag('div'); // card
        }
    }
}
