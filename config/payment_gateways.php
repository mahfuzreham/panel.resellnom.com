<?php

return [
    'drivers' => [
        'shurjopay' => App\Payments\ShurjoPayGateway::class,
        'stripe' => App\Payments\StripeGateway::class,
    ],
    'labels' => [
        'shurjopay' => 'ShurjoPay',
        'stripe' => 'Stripe',
    ],
];
