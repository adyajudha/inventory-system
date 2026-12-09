<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Feature Flags
    |--------------------------------------------------------------------------
    |
    | Modules that are built but hidden for MVP 1. A disabled module drops
    | out of the navigation, its routes answer 404, and it does no work in the
    | background. Turn one back on from .env without touching the code.
    |
    */

    'registration' => (bool) env('FEATURE_REGISTRATION', false),

    'notifications' => (bool) env('FEATURE_NOTIFICATIONS', false),

    'content_blocks' => (bool) env('FEATURE_CONTENT_BLOCKS', false),

];
