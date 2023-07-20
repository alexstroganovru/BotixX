<?php

return [
    /*
     |--------------------------------------------------------------------------
     | Whitelisted IPs configuration
     |--------------------------------------------------------------------------
     |
     | These are the settings for the whitelisted IPs. The array contains
     | the IPs that should not trigger the IP block.
     |
     */
    'whitelisted_ips' => [],

    /*
     |--------------------------------------------------------------------------
     | Blacklisted IPs configuration
     |--------------------------------------------------------------------------
     |
     | These are the settings for the blacklisted IPs. The array contains
     | the IPs that should trigger the IP block.
     |
     */
    'blacklisted_ips' => [
        '62.138.179.199',
    ],

    /*
    |--------------------------------------------------------------------------
    | Blacklisted request strings configuration
    |--------------------------------------------------------------------------
    |
    | These are the settings for the blacklisted request strings. The array contains
    | the strings that should trigger the IP to be blocked.
    |
    */
    'blacklisted_links' => [
        '.env',
        '.vscode',
        '.idea',
        '.husky',
        '.git',
        '.git/HEAD',
        '_ignition/execute-solution',
    ],
];
