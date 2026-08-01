<?php

namespace App\Enums;

enum ButtonText: string
{
    case ABOUT_US = 'О нас';
    case WEBAPP_BOOKING = '📅 Записаться онлайн';
    case PD_AGREE = '📋 Прочитать и принять согласие';
    case SLOT_AGREE = '✅ Да, приду';
    case SLOT_DECLINE = '❌ Нет, отменить';
    case READ_AGREE = '📄 Прочитать согласие';
}
