<?php

namespace App\Enums;

enum CallbackAction: string
{
    case BOOKING_CONFIRM_YES = 'booking_confirm_yes_';
    case BOOKING_CONFIRM_NO = 'booking_confirm_no_';

    public function withId(int $id): string
    {
        return $this->value . $id;
    }

    public function extractId(string $callbackData): string
    {
        return str_replace($this->value, '', $callbackData);
    }
}
