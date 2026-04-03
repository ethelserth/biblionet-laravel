<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Biblionet API Credentials
    |--------------------------------------------------------------------------
    |
    | Your username and password for the Biblionet web service. These are the
    | same credentials you use to log in to biblionet.gr. API access must be
    | approved by Biblionet before these will work.
    |
    | For local development and testing you may use the public test credentials:
    | username: testuser / password: testpsw
    |
    */

    'username' => env('BIBLIONET_USERNAME', ''),
    'password' => env('BIBLIONET_PASSWORD', ''),

    /*
    |--------------------------------------------------------------------------
    | HTTP Timeout
    |--------------------------------------------------------------------------
    |
    | The number of seconds to wait for a response from the Biblionet API
    | before giving up. Biblionet's server can be slow on large requests
    | such as fetching all titles for a busy month.
    |
    */

    'timeout' => env('BIBLIONET_TIMEOUT', 30),

];