<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Azure AD Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Microsoft Azure Active Directory authentication.
    | Get these values from your Azure AD app registration.
    |
    */

    'tenant_id' => env('AZURE_TENANT_ID'),
    'client_id' => env('AZURE_CLIENT_ID'),
    'client_secret' => env('AZURE_CLIENT_SECRET'),
    'redirect_uri' => env('AZURE_REDIRECT_URI', env('APP_URL') . '/auth/microsoft/callback'),
    'logout_uri' => env('AZURE_LOGOUT_URI', env('APP_URL')),
    
    // Scopes for Microsoft Graph API
    'scopes' => [
        'openid',
        'profile', 
        'email',
        'offline_access',
        'User.Read'
    ],
    
    // Microsoft Graph API endpoints
    'authorize_url' => 'https://login.microsoftonline.com/{tenant}/oauth2/v2.0/authorize',
    'token_url' => 'https://login.microsoftonline.com/{tenant}/oauth2/v2.0/token',
    'user_info_url' => 'https://graph.microsoft.com/v1.0/me',
];
