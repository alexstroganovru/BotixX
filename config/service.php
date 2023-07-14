<?php

return [
    'ai' => [
        'midJourney' => [
            'api_key' => env('MID_JOURNEY_API_KEY'),

            'channel_id' => env('MID_JOURNEY_CHANNEL_ID'),

            'application_id' => env('MID_JOURNEY_APPLICATION_ID'),
            'session_id' => env('MID_JOURNEY_SESSION_ID'),
            'data_id' => env('MID_JOURNEY_DATA_ID'),
            'data_version' => env('MID_JOURNEY_DATA_VERSION'),
        ],
    ],
];
