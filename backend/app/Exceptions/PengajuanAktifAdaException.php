<?php

namespace App\Exceptions;

class PengajuanAktifAdaException extends ApiException
{
    public function __construct()
    {
        parent::__construct('Anda masih punya pengajuan aktif.', 'PENGAJUAN_AKTIF_ADA', 409);
    }
}
