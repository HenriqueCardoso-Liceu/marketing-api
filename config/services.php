<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'meta' => [
        'access_token' => env('META_ACCESS_TOKEN'),
        'accounts' => [
            ['id' => '185496109582193', 'name' => 'Liceu Brasil'],
            ['id' => '689041216147072', 'name' => 'Colégio Itaquá (CONTINGÊNCIA)'],
            ['id' => '2995123880781648', 'name' => 'FISK SUZANO'],
            ['id' => '2168887503468328', 'name' => 'Liceu da Beleza Arujá'],
            ['id' => '1116256633008968', 'name' => 'Colégio Itaquá'],
            ['id' => '3542869715847463', 'name' => 'Colégio DÓ RÉ MI'],
            ['id' => '3854176348214890', 'name' => 'Escola Pequeno Príncipe e Pequena Princesa'],
        ],
        'verify_token' => env('META_VERIFY_TOKEN'),
        'app_secret' => env('META_APP_SECRET'),
        'page_token' => env('META_PAGE_ACCESS_TOKEN'),
    ],

    // App Meta de captura CTWA ("Rede Liceu") — separado do app do Lead Ads.
    'ctwa' => [
        'app_secret' => env('CTWA_APP_SECRET'),
        'verify_token' => env('CTWA_VERIFY_TOKEN'),
    ],

    // API de Conversões (CAPI) — token de integração direta por unidade/pixel,
    // gerado em Events Manager > Conjunto de dados > Configurações > Configurar
    // integração direta. Adicionar uma unidade por vez conforme for configurada.
    'meta_capi' => [
        'col-liceu-suzano' => [
            'pixel_id' => '4655636931386000',
            'access_token' => env('META_CAPI_ACCESS_TOKEN_SUZANO'),
            'test_event_code' => env('META_CAPI_TEST_EVENT_CODE_SUZANO'),
        ],
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // Chave para rotas administrativas (App\Http\Middleware\ApiKeyGuard) — incidente 10/11/2026
    'internal_api' => [
        'key' => env('INTERNAL_API_KEY'),
        // Padrão "true" (falha fechada): se a variável sumir do .env, as rotas continuam bloqueadas.
        'enforce' => (bool) env('INTERNAL_API_KEY_ENFORCE', true),
    ],

];
