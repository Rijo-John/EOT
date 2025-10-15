<?php

return [
    'title' => 'Employee Onboarding Tool',
    'subtitle' => 'Streamline your employee onboarding process',
    'microsoft_login' => [
        'title' => 'Microsoft Login',
        'button_text' => 'Sign in with Microsoft',
        'description' => 'Use your company Microsoft account to sign in.',
    ],
    'admin_login' => [
        'title' => 'Admin Login',
        'username_label' => 'Username',
        'password_label' => 'Password',
        'button_text' => 'Login',
        'username_placeholder' => 'admin',
        'password_placeholder' => '••••••••',
    ],
    'errors' => [
        'login_failed' => 'Login failed. Please try again or contact support.',
        'azure_config_error' => 'Azure AD configuration error. Please contact your administrator.',
        'azure_secret_expired' => 'Azure AD client secret is invalid or expired. Please contact your administrator.',
        'user_not_found' => 'User account not found in Azure AD. Please contact your administrator.',
        'invalid_credentials' => 'Invalid credentials',
        'email_not_registered' => 'Your email is not registered in our system. Please contact your administrator.',
        'account_inactive' => 'Your account is not active. Please contact your administrator.',
        'no_role_assigned' => 'No role assigned to your account. Please contact your administrator to assign a role.',
        'admin_must_use_local' => 'Admin users must use the local login form.',
        'azure_oauth_error' => 'Azure AD OAuth configuration error. Please contact your administrator.',
        'azure_pkce_error' => 'Azure AD security configuration error. Please contact your administrator.',
    ],
    'success' => [
        'login_successful' => 'Login successful!',
        'welcome_back' => 'Welcome back, :name!',
        'welcome_admin' => 'Welcome back, :name! You have Administrator access.',
    ],
];
