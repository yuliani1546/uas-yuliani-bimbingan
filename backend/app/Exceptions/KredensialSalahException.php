<?php

namespace App\Exceptions;

class KredensialSalahException extends ApiException
{
    public function __construct()
    {
        parent::__construct('NIM/NIP atau password salah.', 'KREDENSIAL_SALAH', 401);
    }
}
