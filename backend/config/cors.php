<?php

return [

    /*
    | Cho phép frontend React (chạy ở cổng khác) gọi API của backend.
    | Địa chỉ frontend lấy từ biến FRONTEND_URL trong file .env.
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [env('FRONTEND_URL', 'http://localhost:5173')],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
