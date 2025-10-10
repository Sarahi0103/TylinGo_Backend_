<?php

return [
    /*
    |--------------------------------------------------------------------------
    | MercadoPago Access Token
    |--------------------------------------------------------------------------
    |
    | This is your MercadoPago access token. In TEST mode, use your TEST token.
    | In PRODUCTION mode, use your PRODUCTION token.
    |
    */
    'access_token' => env('MERCADOPAGO_ACCESS_TOKEN', 'TEST-635247075767379-101000-c91905da2c6ca5c5a2815938233f608e-1184626980'),

    /*
    |--------------------------------------------------------------------------
    | MercadoPago Public Key
    |--------------------------------------------------------------------------
    |
    | This is your MercadoPago public key. Used for frontend integrations.
    |
    */
    'public_key' => env('MERCADOPAGO_PUBLIC_KEY', 'TEST-44b36956-1157-427c-973d-fcf66aa1d765'),

    /*
    |--------------------------------------------------------------------------
    | Notification URL
    |--------------------------------------------------------------------------
    |
    | URL where MercadoPago will send payment notifications (webhooks).
    |
    */
    'notification_url' => env('MERCADOPAGO_NOTIFICATION_URL', env('APP_URL') . '/api/v1/mercadopago/webhook'),

    /*
    |--------------------------------------------------------------------------
    | Back URLs
    |--------------------------------------------------------------------------
    |
    | URLs where the user will be redirected after payment.
    |
    */
    'back_urls' => [
        'success' => env('MERCADOPAGO_SUCCESS_URL', env('FRONTEND_URL', 'http://localhost:5173') . '/pago-exitoso'),
        'failure' => env('MERCADOPAGO_FAILURE_URL', env('FRONTEND_URL', 'http://localhost:5173') . '/pago-fallido'),
        'pending' => env('MERCADOPAGO_PENDING_URL', env('FRONTEND_URL', 'http://localhost:5173') . '/pago-pendiente'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    |
    | Default currency for transactions. 
    | Examples: ARS (Argentina), BRL (Brasil), COP (Colombia), MXN (Mexico), USD (USA)
    |
    */
    'currency' => env('MERCADOPAGO_CURRENCY', 'MXN'),

    /*
    |--------------------------------------------------------------------------
    | Statement Descriptor
    |--------------------------------------------------------------------------
    |
    | Text that will appear on the buyer's credit card statement.
    |
    */
    'statement_descriptor' => env('MERCADOPAGO_STATEMENT_DESCRIPTOR', 'TYLINGO SHOP'),
];
