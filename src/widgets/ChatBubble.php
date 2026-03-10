<?php

namespace iguazoft\daisyui\widgets;

use yii\helpers\Html;

/**
 * DaisyUI Chat Bubble widget.
 *
 * ```php
 * echo ChatBubble::widget([
 *     'message'    => 'Hello! How are you?',
 *     'name'       => 'Obi-Wan Kenobi',
 *     'time'       => '12:45',
 *     'avatarSrc'  => '/img/user.jpg',
 *     'side'       => 'start',
 * ]);
 *
 * // Sent message (right side)
 * echo ChatBubble::widget([
 *     'message' => 'I am fine, thanks!',
 *     'side'    => 'end',
 *     'color'   => 'chat-bubble-primary',
 * ]);
 * ```
 *
 * @see https://daisyui.com/components/chat/
 */
class ChatBubble extends Widget
{
    /** @var string Message content */
    public string $message = '';

    /**
     * @var string Side of the chat.
     * Values: 'start' (left) | 'end' (right)
     */
    public string $side = 'start';

    /** @var string|null Sender name shown above bubble */
    public ?string $name = null;

    /** @var string|null Timestamp shown below bubble */
    public ?string $time = null;

    /** @var string|null Delivery status: 'Delivered' | 'Seen' | any string */
    public ?string $status = null;

    /** @var string|null Avatar image URL */
    public ?string $avatarSrc = null;

    /** @var string Avatar placeholder initials */
    public string $avatarPlaceholder = '?';

    /**
     * @var string Bubble color class.
     * Values: chat-bubble-primary | chat-bubble-secondary | chat-bubble-accent |
     *         chat-bubble-info | chat-bubble-success | chat-bubble-warning | chat-bubble-error
     */
    public string $color = '';

    /** @var bool Encode message */
    public bool $encodeMessage = true;

    public function run(): string
    {
        $this->addCssClasses('chat', "chat-{$this->side}");

        $html = '';

        // Avatar
        if ($this->avatarSrc !== null) {
            $avatar = Html::tag('div',
                Html::img($this->avatarSrc, ['alt' => $this->name ?? '', 'class' => 'w-10 rounded-full']),
                ['class' => 'w-10 rounded-full overflow-hidden']
            );
            $html .= Html::tag('div', $avatar, ['class' => 'chat-image avatar']);
        }

        // Header (name + time)
        $header = '';
        if ($this->name !== null) {
            $header .= Html::tag('time', Html::encode($this->name), ['class' => 'font-bold']);
        }
        if ($this->time !== null) {
            $header .= Html::tag('time', Html::encode($this->time), ['class' => 'text-xs opacity-50']);
        }
        if ($header !== '') {
            $html .= Html::tag('div', $header, ['class' => 'chat-header flex gap-2 items-baseline']);
        }

        // Bubble
        $message   = $this->encodeMessage ? Html::encode($this->message) : $this->message;
        $bubbleClasses = array_filter(['chat-bubble', $this->color]);
        $html .= Html::tag('div', $message, ['class' => implode(' ', $bubbleClasses)]);

        // Footer (status)
        if ($this->status !== null) {
            $html .= Html::tag('div',
                Html::tag('time', Html::encode($this->status), ['class' => 'text-xs opacity-50']),
                ['class' => 'chat-footer opacity-50']
            );
        }

        return Html::tag('div', $html, $this->options);
    }
}
