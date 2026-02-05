<?php

namespace App\Services\ApiToken;

class ApiTokenGeneratorService
{
    public function generate(): string
    {
        return bin2hex(random_bytes(32));
    }
}
