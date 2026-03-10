<?php
/**
 * Demo view — shows all DaisyUI widgets in action.
 * Place this file in your Yii2 app views directory and create a controller action for it.
 */

use iguazoft\daisyui\widgets\Alert;
use iguazoft\daisyui\widgets\Avatar;
use iguazoft\daisyui\widgets\Badge;
use iguazoft\daisyui\widgets\BottomNav;
use iguazoft\daisyui\widgets\Breadcrumbs;
use iguazoft\daisyui\widgets\Button;
use iguazoft\daisyui\widgets\Card;
use iguazoft\daisyui\widgets\Carousel;
use iguazoft\daisyui\widgets\ChatBubble;
use iguazoft\daisyui\widgets\Collapse;
use iguazoft\daisyui\widgets\Countdown;
use iguazoft\daisyui\widgets\Diff;
use iguazoft\daisyui\widgets\Divider;
use iguazoft\daisyui\widgets\Drawer;
use iguazoft\daisyui\widgets\Dropdown;
use iguazoft\daisyui\widgets\Footer;
use iguazoft\daisyui\widgets\Hero;
use iguazoft\daisyui\widgets\Indicator;
use iguazoft\daisyui\widgets\Join;
use iguazoft\daisyui\widgets\Kbd;
use iguazoft\daisyui\widgets\Mask;
use iguazoft\daisyui\widgets\Menu;
use iguazoft\daisyui\widgets\Modal;
use iguazoft\daisyui\widgets\Navbar;
use iguazoft\daisyui\widgets\Progress;
use iguazoft\daisyui\widgets\RadialProgress;
use iguazoft\daisyui\widgets\Rating;
use iguazoft\daisyui\widgets\Skeleton;
use iguazoft\daisyui\widgets\Stack;
use iguazoft\daisyui\widgets\Stat;
use iguazoft\daisyui\widgets\Steps;
use iguazoft\daisyui\widgets\Swap;
use iguazoft\daisyui\widgets\Tabs;
use iguazoft\daisyui\widgets\ThemeSwitcher;
use iguazoft\daisyui\widgets\Timeline;
use iguazoft\daisyui\widgets\Toast;
use iguazoft\daisyui\widgets\Tooltip;
use iguazoft\daisyui\form\ActiveForm;
use iguazoft\daisyui\grid\GridView;
use yii\helpers\Html;

// ThemeSwitcher handles theme persistence via localStorage
// No need to set data-theme manually here
?>

<!-- ============================================================
     NAVBAR (with ThemeSwitcher toggle + dropdown)
     ============================================================ -->
<?= Navbar::widget([
    'brand'  => Html::a('MyApp', '/', ['class' => 'btn btn-ghost text-xl']),
    'center' => ThemeSwitcher::widget([
        'mode'  => ThemeSwitcher::MODE_TOGGLE,
        'label' => '',
    ]),
    'end'    => ThemeSwitcher::widget([
        'mode'             => ThemeSwitcher::MODE_DROPDOWN,
        'label'            => 'Theme',
        'dropdownPosition' => 'dropdown-end',
        'themes'           => ['light', 'dark', 'cupcake', 'dracula', 'cyberpunk', 'valentine', 'night', 'coffee'],
    ])
    . Button::widget(['label' => 'Login', 'variant' => 'btn-primary', 'size' => 'btn-sm'])
    . Dropdown::widget([
        'label'    => 'Menu',
        'position' => 'dropdown-end',
        'items'    => [
            ['label' => 'Profile',  'url' => '#'],
            ['label' => 'Settings', 'url' => '#'],
            '-',
            ['label' => 'Logout',   'url' => '#'],
        ],
    ]),
]) ?>

<div class="container mx-auto p-6 space-y-10">

    <!-- ============================================================
         BREADCRUMBS
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Breadcrumbs</h2>

        <?= Breadcrumbs::widget([
            'links' => [
                ['label' => 'Products', 'url' => '#'],
                ['label' => 'Shoes'],
            ],
        ]) ?>

        <?= Breadcrumbs::widget([
            'homeLabel' => null,
            'links'     => [
                [
                    'label'    => 'Documents',
                    'url'      => '#',
                    'iconHtml' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="h-4 w-4 stroke-current mr-1"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>',
                ],
                [
                    'label'    => 'Reports',
                    'url'      => '#',
                    'iconHtml' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="h-4 w-4 stroke-current mr-1"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>',
                ],
                ['label' => 'Q1 2025'],
            ],
        ]) ?>
    </section>

    <!-- ============================================================
         STATS
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Stats</h2>
        <?= Stat::widget([
            'items' => [
                ['title' => 'Total Users',  'value' => '1,200', 'desc' => '↗︎ 400 (22%)'],
                ['title' => 'Revenue',      'value' => '$48K',  'desc' => 'Jan — Feb'],
                ['title' => 'Active Tasks', 'value' => '38',    'desc' => '↘︎ 3 overdue'],
            ],
        ]) ?>
    </section>

    <!-- ============================================================
         ALERTS
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Alerts</h2>
        <?= Alert::widget(['type' => 'alert-info',    'body' => 'New software update available.']) ?>
        <?= Alert::widget(['type' => 'alert-success', 'title' => 'Success!', 'body' => 'Your changes were saved.', 'dismissible' => true]) ?>
        <?= Alert::widget(['type' => 'alert-warning', 'body' => 'Warning: disk space is running low.']) ?>
        <?= Alert::widget(['type' => 'alert-error',   'body' => 'Error: invalid credentials.', 'dismissible' => true]) ?>
    </section>

    <!-- ============================================================
         BUTTONS & BADGES
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Buttons</h2>
        <div class="flex flex-wrap gap-2">
            <?= Button::widget(['label' => 'Default']) ?>
            <?= Button::widget(['label' => 'Primary',   'variant' => 'btn-primary']) ?>
            <?= Button::widget(['label' => 'Secondary', 'variant' => 'btn-secondary']) ?>
            <?= Button::widget(['label' => 'Accent',    'variant' => 'btn-accent']) ?>
            <?= Button::widget(['label' => 'Ghost',     'variant' => 'btn-ghost']) ?>
            <?= Button::widget(['label' => 'Link',      'variant' => 'btn-link']) ?>
            <?= Button::widget(['label' => 'Outline',   'variant' => 'btn-primary', 'outline' => true]) ?>
            <?= Button::widget(['label' => 'Loading',   'variant' => 'btn-primary', 'loading' => true]) ?>
            <?= Button::widget(['label' => 'Disabled',  'variant' => 'btn-primary', 'disabled' => true]) ?>
        </div>

        <h2 class="text-2xl font-bold mb-4 mt-6">Badges</h2>
        <div class="flex flex-wrap gap-2 items-center">
            <?= Badge::widget(['label' => 'Default']) ?>
            <?= Badge::widget(['label' => 'Primary',   'variant' => 'badge-primary']) ?>
            <?= Badge::widget(['label' => 'Secondary', 'variant' => 'badge-secondary']) ?>
            <?= Badge::widget(['label' => 'Accent',    'variant' => 'badge-accent']) ?>
            <?= Badge::widget(['label' => 'Ghost',     'variant' => 'badge-ghost']) ?>
            <?= Badge::widget(['label' => 'Outline',   'variant' => 'badge-primary', 'outline' => true]) ?>
            <?= Badge::widget(['label' => 'Large',     'variant' => 'badge-success', 'size' => 'badge-lg']) ?>
        </div>
    </section>

    <!-- ============================================================
         PROGRESS
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Progress</h2>
        <?= Progress::widget(['value' => 20,  'max' => 100, 'color' => 'progress-primary',   'showLabel' => true]) ?>
        <?= Progress::widget(['value' => 50,  'max' => 100, 'color' => 'progress-secondary', 'showLabel' => true]) ?>
        <?= Progress::widget(['value' => 80,  'max' => 100, 'color' => 'progress-success',   'showLabel' => true]) ?>
        <?= Progress::widget(['indeterminate' => true, 'color' => 'progress-warning']) ?>
    </section>

    <!-- ============================================================
         CARDS
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Cards</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <?= Card::widget([
                'title'   => 'Basic Card',
                'body'    => 'A simple card with title, body and an action button.',
                'actions' => Button::widget(['label' => 'Buy Now', 'variant' => 'btn-primary']),
            ]) ?>

            <?= Card::widget([
                'title'   => 'Image Card',
                'image'   => 'https://daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.jpg',
                'body'    => 'Shoes! They are made from 80% synthetic materials.',
                'actions' => Button::widget(['label' => 'Add to Cart', 'variant' => 'btn-primary']),
            ]) ?>

            <?php Card::begin(['compact' => true]) ?>
                <h2 class="card-title">Begin/End Mode</h2>
                <p>You control the content inside the card body.</p>
                <div class="card-actions justify-end mt-4">
                    <?= Button::widget(['label' => 'Action', 'variant' => 'btn-accent', 'size' => 'btn-sm']) ?>
                </div>
            <?php Card::end() ?>
        </div>
    </section>

    <!-- ============================================================
         TABS
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Tabs</h2>

        <!-- Default (radio + panels) -->
        <h3 class="text-lg font-semibold mb-2">Default (content panels)</h3>
        <?= Tabs::widget([
            'items' => [
                [
                    'label'   => 'Tab 1',
                    'content' => '<p>Tab 1 content — Lorem ipsum dolor sit amet consectetur.</p>',
                    'active'  => true,
                ],
                [
                    'label'   => 'Tab 2',
                    'content' => '<p>Tab 2 content — Sed do eiusmod tempor incididunt ut labore.</p>',
                ],
                [
                    'label'    => 'Disabled',
                    'content'  => '',
                    'disabled' => true,
                ],
            ],
        ]) ?>

        <!-- Lifted style -->
        <h3 class="text-lg font-semibold mt-6 mb-2">Lifted (card border)</h3>
        <?= Tabs::widget([
            'type'  => Tabs::TYPE_LIFTED,
            'items' => [
                [
                    'label'   => 'Overview',
                    'content' => '<p>Overview content with card border styling.</p>',
                    'active'  => true,
                ],
                [
                    'label'   => 'Analytics',
                    'content' => '<p>Analytics data goes here.</p>',
                ],
                [
                    'label'   => 'Settings',
                    'content' => '<p>Settings panel.</p>',
                ],
            ],
        ]) ?>

        <!-- Boxed style -->
        <h3 class="text-lg font-semibold mt-6 mb-2">Boxed</h3>
        <?= Tabs::widget([
            'type'  => Tabs::TYPE_BOXED,
            'items' => [
                ['label' => 'Profile',   'url' => '#', 'active' => true],
                ['label' => 'Settings',  'url' => '#'],
                ['label' => 'Billing',   'url' => '#'],
            ],
        ]) ?>
    </section>

    <!-- ============================================================
         THEME SWITCHER (grid)
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Theme Switcher — Grid</h2>
        <p class="text-sm text-base-content/60 mb-4">
            Click any swatch to apply the theme. Selection persists via <code>localStorage</code>.
        </p>
        <?= ThemeSwitcher::widget([
            'mode'   => ThemeSwitcher::MODE_GRID,
            'themes' => ['light', 'dark', 'cupcake', 'bumblebee', 'emerald', 'corporate',
                         'synthwave', 'retro', 'cyberpunk', 'valentine', 'halloween',
                         'aqua', 'dracula', 'night', 'coffee', 'winter'],
        ]) ?>
    </section>

    <!-- ============================================================
         COLLAPSE / ACCORDION
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Accordion</h2>
        <?= Collapse::widget(['title' => 'What is DaisyUI?', 'body' => 'DaisyUI is a component library for Tailwind CSS.', 'name' => 'faq', 'type' => 'radio', 'open' => true]) ?>
        <?= Collapse::widget(['title' => 'Is it free?',      'body' => 'Yes, DaisyUI is open-source and free to use.',    'name' => 'faq', 'type' => 'radio']) ?>
        <?= Collapse::widget(['title' => 'Does it work with Yii2?', 'body' => 'Yes! With this extension it works perfectly.', 'name' => 'faq', 'type' => 'radio']) ?>
    </section>

    <!-- ============================================================
         MODAL
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Modal</h2>
        <?= Html::button('Open Modal', [
            'onclick' => "document.getElementById('demo-modal').showModal()",
            'class'   => 'btn btn-primary',
        ]) ?>

        <?= Modal::widget([
            'options'  => ['id' => 'demo-modal'],
            'title'    => 'Confirm Delete',
            'body'     => 'Are you sure you want to delete this record? This action cannot be undone.',
            'actions'  => Html::button('Cancel',  ['class' => 'btn', 'onclick' => "document.getElementById('demo-modal').close()"])
                        . Html::button('Delete',  ['class' => 'btn btn-error']),
        ]) ?>
    </section>

    <!-- ============================================================
         FORM
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Form (ActiveForm)</h2>
        <?php
        // Demo with a simple stdClass model
        $model = new class extends \yii\base\Model {
            public $name     = '';
            public $email    = '';
            public $message  = '';
            public $role     = '';
            public $active   = true;
            public $volume   = 50;
            public $rating   = 3;

            public function rules() {
                return [
                    [['name', 'email'], 'required'],
                    ['email', 'email'],
                ];
            }
        };
        ?>
        <?php $form = ActiveForm::begin(['id' => 'demo-form']) ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <?= $form->field($model, 'name')->textInput(['placeholder' => 'John Doe']) ?>
                <?= $form->field($model, 'email')->textInput(['placeholder' => 'john@example.com']) ?>
                <?= $form->field($model, 'role')->dropdownList([
                    'admin'  => 'Administrator',
                    'editor' => 'Editor',
                    'viewer' => 'Viewer',
                ], ['prompt' => '-- Select Role --']) ?>
                <?= $form->field($model, 'volume')->range(['min' => 0, 'max' => 100, 'step' => 5]) ?>
            </div>
            <?= $form->field($model, 'message')->textarea(['rows' => 4, 'placeholder' => 'Your message...']) ?>
            <?= $form->field($model, 'active')->toggle() ?>
            <?= $form->field($model, 'rating')->rating(['max' => 5]) ?>

            <div class="mt-4 flex gap-2">
                <?= Button::widget(['label' => 'Submit', 'variant' => 'btn-primary', 'options' => ['type' => 'submit']]) ?>
                <?= Button::widget(['label' => 'Reset',  'variant' => 'btn-ghost',   'options' => ['type' => 'reset']]) ?>
            </div>
        <?php ActiveForm::end() ?>
    </section>

    <!-- ============================================================
         AVATAR
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Avatar</h2>
        <div class="flex flex-wrap gap-4 items-center">
            <?= Avatar::widget(['src' => 'https://daisyui.com/images/stock/photo-1534528741775-53994a69daeb.jpg', 'alt' => 'User', 'size' => 'w-16']) ?>
            <?= Avatar::widget(['src' => 'https://daisyui.com/images/stock/photo-1534528741775-53994a69daeb.jpg', 'ring' => 'ring-primary', 'online' => true, 'size' => 'w-16']) ?>
            <?= Avatar::widget(['placeholder' => 'JD', 'color' => 'bg-primary text-primary-content', 'size' => 'w-16']) ?>
            <?= Avatar::widget(['placeholder' => 'AB', 'color' => 'bg-secondary text-secondary-content', 'size' => 'w-12', 'offline' => true]) ?>
        </div>
        <div class="mt-4">
            <h3 class="text-lg font-semibold mb-2">Group</h3>
            <?= Avatar::group([
                ['src' => 'https://daisyui.com/images/stock/photo-1534528741775-53994a69daeb.jpg', 'size' => 'w-12'],
                ['src' => 'https://daisyui.com/images/stock/photo-1534528741775-53994a69daeb.jpg', 'size' => 'w-12'],
                ['placeholder' => '+3', 'color' => 'bg-neutral text-neutral-content', 'size' => 'w-12'],
            ]) ?>
        </div>
    </section>

    <!-- ============================================================
         CAROUSEL
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Carousel</h2>
        <?= Carousel::widget([
            'arrows'      => true,
            'dots'        => true,
            'slideHeight' => 'h-48',
            'items'       => [
                ['src' => 'https://daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.jpg', 'alt' => 'Slide 1'],
                ['src' => 'https://daisyui.com/images/stock/photo-1554995207-c18c203602cb.jpg',    'alt' => 'Slide 2'],
                ['src' => 'https://daisyui.com/images/stock/photo-1494891848038-7bd202a2afeb.jpg',  'alt' => 'Slide 3'],
            ],
        ]) ?>
    </section>

    <!-- ============================================================
         CHAT BUBBLE
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Chat Bubble</h2>
        <?= ChatBubble::widget(['message' => 'Hi! How are you?', 'name' => 'Obi-Wan', 'time' => '12:45', 'side' => 'start']) ?>
        <?= ChatBubble::widget(['message' => "I'm doing great! How about you?", 'side' => 'end', 'color' => 'chat-bubble-primary', 'time' => '12:46', 'status' => 'Seen']) ?>
        <?= ChatBubble::widget(['message' => 'Great to hear!', 'side' => 'start', 'name' => 'Obi-Wan']) ?>
    </section>

    <!-- ============================================================
         COUNTDOWN
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Countdown</h2>
        <?= Countdown::widget(['hours' => 1, 'minutes' => 30, 'seconds' => 45, 'showDays' => false]) ?>
    </section>

    <!-- ============================================================
         DIFF
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Diff</h2>
        <?= Diff::widget([
            'first'       => '<p class="text-9xl font-black flex items-center justify-center h-full">OLD</p>',
            'second'      => '<p class="text-9xl font-black flex items-center justify-center h-full">NEW</p>',
            'firstClass'  => 'bg-base-200 flex items-center justify-center',
            'secondClass' => 'bg-primary text-primary-content flex items-center justify-center',
            'height'      => 'h-40',
        ]) ?>
    </section>

    <!-- ============================================================
         DIVIDER
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Divider</h2>
        <?= Divider::widget(['label' => 'OR']) ?>
        <?= Divider::widget(['label' => 'Section', 'color' => 'divider-primary']) ?>
        <div class="flex h-16 items-center">
            <?= Divider::widget(['vertical' => true, 'label' => '|']) ?>
        </div>
    </section>

    <!-- ============================================================
         HERO
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Hero</h2>
        <?= Hero::widget([
            'minHeight' => 'min-h-48',
            'title'     => 'Hello there',
            'subtitle'  => 'Provident cupiditate voluptatem et in. Quaerat fugiat ut assumenda excepturi exercitationem.',
            'actions'   => Button::widget(['label' => 'Get Started', 'variant' => 'btn-primary'])
                         . Button::widget(['label' => 'Learn More',  'variant' => 'btn-ghost']),
        ]) ?>
    </section>

    <!-- ============================================================
         INDICATOR
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Indicator</h2>
        <div class="flex flex-wrap gap-6">
            <?= Indicator::widget([
                'content'   => Button::widget(['label' => 'Inbox', 'variant' => 'btn-primary']),
                'indicator' => Badge::widget(['label' => '99+', 'variant' => 'badge-error', 'registerAssets' => false]),
                'position'  => 'indicator-top indicator-end',
            ]) ?>
            <?= Indicator::widget([
                'content'   => '<div class="bg-base-300 grid w-32 h-20 place-items-center rounded">Card</div>',
                'indicator' => Badge::widget(['label' => 'New', 'variant' => 'badge-success', 'registerAssets' => false]),
                'position'  => 'indicator-bottom indicator-center',
            ]) ?>
        </div>
    </section>

    <!-- ============================================================
         JOIN
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Join</h2>
        <?= Join::widget([
            'items' => [
                '<button class="btn join-item">«</button>',
                '<button class="btn join-item btn-active">1</button>',
                '<button class="btn join-item">2</button>',
                '<button class="btn join-item">3</button>',
                '<button class="btn join-item">»</button>',
            ],
        ]) ?>
        <div class="mt-4">
            <?= Join::widget([
                'items' => [
                    '<input class="input input-bordered join-item" placeholder="Search…">',
                    '<button class="btn btn-primary join-item">Go</button>',
                ],
            ]) ?>
        </div>
    </section>

    <!-- ============================================================
         KBD
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">KBD (Keyboard)</h2>
        <div class="flex flex-wrap gap-4 items-center">
            <?= Kbd::widget(['key' => 'Ctrl']) ?>
            <?= Kbd::widget(['key' => 'Alt']) ?>
            <?= Kbd::widget(['key' => 'Del']) ?>
            <?= Kbd::combo(['Ctrl', 'Shift', 'K']) ?>
        </div>
    </section>

    <!-- ============================================================
         MASK
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Mask</h2>
        <div class="flex flex-wrap gap-4">
            <?= Mask::widget(['src' => 'https://daisyui.com/images/stock/photo-1534528741775-53994a69daeb.jpg', 'shape' => 'mask-squircle',  'size' => 'w-24 h-24']) ?>
            <?= Mask::widget(['src' => 'https://daisyui.com/images/stock/photo-1534528741775-53994a69daeb.jpg', 'shape' => 'mask-heart',     'size' => 'w-24 h-24']) ?>
            <?= Mask::widget(['src' => 'https://daisyui.com/images/stock/photo-1534528741775-53994a69daeb.jpg', 'shape' => 'mask-hexagon',   'size' => 'w-24 h-24']) ?>
            <?= Mask::widget(['src' => 'https://daisyui.com/images/stock/photo-1534528741775-53994a69daeb.jpg', 'shape' => 'mask-star-2',    'size' => 'w-24 h-24']) ?>
            <?= Mask::widget(['src' => 'https://daisyui.com/images/stock/photo-1534528741775-53994a69daeb.jpg', 'shape' => 'mask-triangle',  'size' => 'w-24 h-24']) ?>
        </div>
    </section>

    <!-- ============================================================
         MENU
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Menu</h2>
        <div class="max-w-xs">
            <?= Menu::widget([
                'items' => [
                    ['label' => 'Home',     'url' => '#', 'active' => true],
                    ['label' => 'About',    'url' => '#'],
                    '-',
                    [
                        'label' => 'Admin',
                        'items' => [
                            ['label' => 'Users',    'url' => '#'],
                            ['label' => 'Settings', 'url' => '#'],
                        ],
                    ],
                    ['label' => 'Disabled', 'url' => '#', 'disabled' => true],
                ],
            ]) ?>
        </div>
    </section>

    <!-- ============================================================
         RADIAL PROGRESS
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Radial Progress</h2>
        <div class="flex flex-wrap gap-6">
            <?= RadialProgress::widget(['value' => 20, 'color' => 'text-primary']) ?>
            <?= RadialProgress::widget(['value' => 60, 'color' => 'text-secondary', 'size' => '8rem', 'thickness' => '8px']) ?>
            <?= RadialProgress::widget(['value' => 100, 'color' => 'text-success', 'label' => 'Done!']) ?>
        </div>
    </section>

    <!-- ============================================================
         RATING (standalone)
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Rating</h2>
        <?= Rating::widget(['value' => 3, 'max' => 5]) ?>
        <?= Rating::widget(['value' => 4.5, 'max' => 5, 'half' => true, 'color' => 'mask-star-2 bg-warning']) ?>
        <?= Rating::widget(['value' => 2, 'max' => 5, 'interactive' => true, 'name' => 'demo-rating', 'color' => 'mask-heart bg-error']) ?>
    </section>

    <!-- ============================================================
         SKELETON
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Skeleton</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <?= Skeleton::card() ?>
            <div class="space-y-3 p-4">
                <div class="flex gap-4 items-center">
                    <?= Skeleton::widget(['shape' => 'circle', 'size' => 'w-16 h-16']) ?>
                    <div class="flex-1 space-y-2">
                        <?= Skeleton::widget(['size' => 'w-full h-4']) ?>
                        <?= Skeleton::widget(['size' => 'w-3/4 h-4']) ?>
                    </div>
                </div>
                <?= Skeleton::list(rows: 3) ?>
            </div>
        </div>
    </section>

    <!-- ============================================================
         STACK
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Stack</h2>
        <?= Stack::widget([
            'items' => [
                '<div class="card bg-primary text-primary-content w-36 shadow"><div class="card-body p-4">A</div></div>',
                '<div class="card bg-secondary text-secondary-content w-36 shadow"><div class="card-body p-4">B</div></div>',
                '<div class="card bg-accent text-accent-content w-36 shadow"><div class="card-body p-4">C</div></div>',
            ],
        ]) ?>
    </section>

    <!-- ============================================================
         STEPS
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Steps</h2>
        <?= Steps::widget([
            'currentStep' => 2,
            'items'       => [
                ['label' => 'Register'],
                ['label' => 'Choose plan'],
                ['label' => 'Payment'],
                ['label' => 'Confirm'],
            ],
        ]) ?>
        <div class="mt-4">
            <?= Steps::widget([
                'currentStep'    => 3,
                'completedColor' => 'step-success',
                'items'          => [
                    ['label' => 'Cart',     'data' => '1'],
                    ['label' => 'Shipping', 'data' => '2'],
                    ['label' => 'Review',   'data' => '3'],
                    ['label' => 'Pay',      'data' => '4'],
                ],
            ]) ?>
        </div>
    </section>

    <!-- ============================================================
         SWAP
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Swap</h2>
        <div class="flex gap-6 items-center">
            <?= Swap::widget(['on' => 'ON', 'off' => 'OFF']) ?>
            <?= Swap::widget([
                'rotate' => true,
                'on'  => '<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>',
                'off' => '<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>',
                'options' => ['class' => 'btn btn-ghost btn-circle swap'],
            ]) ?>
        </div>
    </section>

    <!-- ============================================================
         TIMELINE
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Timeline</h2>
        <?= Timeline::widget([
            'items' => [
                ['start' => '1984', 'middle' => '★', 'end' => 'First Macintosh', 'active' => true],
                ['start' => '1998', 'middle' => '●', 'end' => 'iMac G3', 'endDesc' => 'Colorful translucent design.'],
                ['start' => '2001', 'middle' => '◆', 'end' => 'iPod'],
                ['start' => '2007', 'middle' => '■', 'end' => 'iPhone', 'endDesc' => 'Revolutionized smartphones.'],
            ],
        ]) ?>
    </section>

    <!-- ============================================================
         TOOLTIP
         ============================================================ -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Tooltip</h2>
        <div class="flex flex-wrap gap-4">
            <?= Tooltip::widget(['tip' => 'Default tooltip', 'content' => Button::widget(['label' => 'Hover top'])]) ?>
            <?= Tooltip::widget(['tip' => 'Bottom!', 'content' => Button::widget(['label' => 'Hover bottom']), 'position' => 'tooltip-bottom']) ?>
            <?= Tooltip::widget(['tip' => 'Right side', 'content' => Button::widget(['label' => 'Hover right']), 'position' => 'tooltip-right', 'color' => 'tooltip-primary']) ?>
            <?= Tooltip::widget(['tip' => 'Always open', 'content' => Badge::widget(['label' => 'Open']), 'open' => true, 'color' => 'tooltip-error']) ?>
        </div>
    </section>

    <!-- ============================================================
         TOAST (flash messages)
         ============================================================ -->
    <?= Toast::widget([
        'messages' => [
            ['type' => 'alert-success', 'body' => 'Record saved successfully!', 'dismissible' => true],
        ],
    ]) ?>

    <!-- ============================================================
         BOTTOM NAV (fixed — visible at bottom of viewport)
         ============================================================ -->
    <?= BottomNav::widget([
        'fixed' => false,
        'items' => [
            [
                'label'  => 'Home',
                'url'    => '#',
                'active' => true,
                'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
            ],
            [
                'label' => 'Search',
                'url'   => '#',
                'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>',
            ],
            [
                'label' => 'Profile',
                'url'   => '#',
                'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>',
            ],
        ],
    ]) ?>

</div>

<!-- ============================================================
     FOOTER
     ============================================================ -->
<?= Footer::widget([
    'columns' => [
        [
            'title' => 'Services',
            'items' => [
                ['label' => 'Branding',    'url' => '#'],
                ['label' => 'Design',      'url' => '#'],
                ['label' => 'Marketing',   'url' => '#'],
                ['label' => 'Development', 'url' => '#'],
            ],
        ],
        [
            'title' => 'Company',
            'items' => [
                ['label' => 'About us',  'url' => '#'],
                ['label' => 'Contact',   'url' => '#'],
                ['label' => 'Jobs',      'url' => '#'],
                ['label' => 'Press Kit', 'url' => '#'],
            ],
        ],
        [
            'title' => 'Legal',
            'items' => [
                ['label' => 'Terms of Use',      'url' => '#'],
                ['label' => 'Privacy Policy',    'url' => '#'],
                ['label' => 'Cookie Policy',     'url' => '#'],
            ],
        ],
    ],
    'copyright' => '© ' . date('Y') . ' DaisyUI for Yii2. MIT License.',
]) ?>
