<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Rekening Tujuan Transfer
    |--------------------------------------------------------------------------
    |
    | Ditampilkan kepada pelanggan di halaman pembayaran. Nilai bawaan hanya
    | contoh. Isi rekening yang sebenarnya di file .env.
    |
    */

    'bank' => env('PAYMENT_BANK', 'Bank Contoh'),
    'account_number' => env('PAYMENT_ACCOUNT_NUMBER', '000-000-0000'),
    'account_name' => env('PAYMENT_ACCOUNT_NAME', 'Minisoccer'),

];
