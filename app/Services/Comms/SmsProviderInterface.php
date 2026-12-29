<?php

namespace App\Services\Comms;

interface SmsProviderInterface
{
    public function send(string $to, string $message): array;
}
