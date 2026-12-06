<?php

namespace App\Exceptions;

class KuotaPenuhException extends ApiException
{
    public function __construct()
    {
        parent::__construct('Kuota bimbingan dosen ini sudah penuh.', 'KUOTA_PENUH', 409);
    }
}
