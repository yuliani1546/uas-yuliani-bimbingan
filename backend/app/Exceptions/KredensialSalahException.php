<?php

namespace App\Exceptions;

use RuntimeException;

class KredensialSalahException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('NIM/NIP atau password salah.');
    }
}
