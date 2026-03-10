<?php

namespace iguazoft\daisyui\grid;

use yii\helpers\Html;

/**
 * DaisyUI LinkPager.
 *
 * Renders pagination using DaisyUI join + btn classes.
 *
 * @see https://daisyui.com/components/pagination/
 */
class LinkPager extends \yii\widgets\LinkPager
{
    public $options          = ['class' => 'join flex-wrap'];
    public $linkOptions      = ['class' => 'join-item btn btn-sm'];
    public $disabledPageCssClass = 'btn-disabled';
    public $activePageCssClass   = 'btn-active';
    public $prevPageLabel    = '«';
    public $nextPageLabel    = '»';
    public $firstPageLabel   = null;
    public $lastPageLabel    = null;

    public function init(): void
    {
        parent::init();
    }
}
