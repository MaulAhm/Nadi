<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Galat asisten AI yang pesannya aman ditampilkan ke pengguna.
 * Rincian teknis dari penyedia tidak pernah dimasukkan ke sini.
 */
class ChatException extends RuntimeException
{
    public function __construct(string $message, public readonly int $status = 502)
    {
        parent::__construct($message);
    }
}
