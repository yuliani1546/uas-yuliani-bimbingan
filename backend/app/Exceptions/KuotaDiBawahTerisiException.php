<?php

namespace App\Exceptions;

class KuotaDiBawahTerisiException extends ApiException
{
    public function __construct()
    {
        parent::__construct(
            'Kuota tidak boleh lebih kecil dari mahasiswa yang sudah disetujui.',
            'KUOTA_DI_BAWAH_TERISI',
            422
        );
    }
}
