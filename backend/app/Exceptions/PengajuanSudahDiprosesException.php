<?php

namespace App\Exceptions;

class PengajuanSudahDiprosesException extends ApiException
{
    public function __construct()
    {
        parent::__construct('Pengajuan ini sudah diproses.', 'PENGAJUAN_SUDAH_DIPROSES', 409);
    }
}
