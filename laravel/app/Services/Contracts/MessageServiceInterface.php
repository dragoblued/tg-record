<?php

namespace App\Services\Contracts;

interface MessageServiceInterface
{
    // TODO: методы обработки сообщений
    public function process(array $message);
}
