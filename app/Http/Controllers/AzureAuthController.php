<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use SocialiteProviders\Microsoft\Provider;

class AzureAuthController extends Controller
{
    public function redirectToMicrosoft()
    {
        // Generate PKCE parameters
        $codeVerifier = $this->generateCodeVerifier();
        $codeChallenge = $this->generateCodeChallenge($codeVerifier);
        $state = Str::random(40);
        
        // Store PKCE parameters in session
        Session::put('azure_code_verifier', $codeVerifier);
        Session::put('azure_state', $state);
        
        // Build authorization URL with PKCE
        $params = [
            'client_id' => config('services.microsoft.client_id'),
            'response_type' => 'code',
            'redirect_uri' => config('services.microsoft.redirect'),
            'scope' => 'openid profile User.Read',
            'state' => $state,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
            'prompt' => 'select_account'
        ];
        
        $authUrl = 'https://login.microsoftonline.com/' . config('services.microsoft.tenant') . '/oauth2/v2.0/authorize?' . http_build_query($params);
        
        return redirect($authUrl);
    }

    public function handleMicrosoftCallback(Request $request)
    {
        try {
            // Log the callback request for debugging
            \Log::info('Azure AD callback received', [
                'has_code' => $request->has('code'),
                'has_error' => $request->has('error'),
                'error' => $request->get('error'),
                'error_description' => $request->get('error_description'),
                'state' => $request->get('state'),
                'all_params' => $request->all()
            ]);
            
            // Check if we have the authorization code
            if (!$request->has('code')) {
                \Log::error('Azure AD callback missing authorization code');
                return redirect('/')->with('error', __('welcome.errors.login_failed'));
            }
            
            // Check for error in callback
            if ($request->has('error')) {
                \Log::error('Azure AD callback error: ' . $request->get('error_description', $request->get('error')));
                return redirect('/')->with('error', __('welcome.errors.login_failed'));
            }
            
            // Verify state parameter
            $sessionState = Session::get('azure_state');
            if ($request->get('state') !== $sessionState) {
                \Log::error('Azure AD state mismatch');
                return redirect('/')->with('error', __('welcome.errors.login_failed'));
            }
            
            // Exchange authorization code for access token using PKCE
            $codeVerifier = Session::get('azure_code_verifier');
            $tokenResponse = $this->exchangeCodeForToken($request->get('code'), $codeVerifier);
            
            if (!$tokenResponse || !isset($tokenResponse['access_token'])) {
                \Log::error('Failed to exchange code for token');
                return redirect('/')->with('error', __('welcome.errors.login_failed'));
            }
            
            // Get user info from Microsoft Graph
            $userInfo = $this->getUserInfo($tokenResponse['access_token']);
            
            if (!$userInfo || !isset($userInfo['mail'])) {
                \Log::error('Failed to get user info from Microsoft');
                return redirect('/')->with('error', __('welcome.errors.login_failed'));
            }
            
            \Log::info('Successfully retrieved user from Microsoft', ['email' => $userInfo['mail']]);
            
            // Check if user exists in our database by email
            $user = User::where('email', $userInfo['mail'])->first();
            
            if (!$user) {
                // User doesn't exist in our system
                return redirect('/')->with('error', __('welcome.errors.email_not_registered'));
            }
            
            // Check if user is admin (admin should use local login)
            if ($user->username === 'admin') {
                return redirect('/')->with('error', __('welcome.errors.admin_must_use_local'));
            }
            
            // Check if user is active
            if ($user->emp_status !== 'Active') {
                return redirect('/')->with('error', __('welcome.errors.account_inactive'));
            }
            
            // Check if user has a role assigned
            if (empty($user->role) || $user->role === null) {
                return redirect('/')->with('error', __('welcome.errors.no_role_assigned'));
            }
            
            // Create session for the user
            Session::put('auth_user_id', $user->id);
            Session::put('auth_username', $user->username);
            Session::put('auth_role', $user->role);
            Session::put('auth_email', $user->email);
            Session::put('auth_name', $user->emp_name);
            
            // Clear PKCE session data
            Session::forget(['azure_code_verifier', 'azure_state']);
            
            // Update last login time (optional)
            $user->update(['updated_at' => now()]);
            
            // Check if user is Administrator - they get full admin access
            if ($user->role === 'Administrator') {
                return redirect('/dashboard')->with('status', __('welcome.success.welcome_admin', ['name' => $user->emp_name]));
            }
            
            // Regular users with other roles
            return redirect('/dashboard')->with('status', __('welcome.success.welcome_back', ['name' => $user->emp_name]));
            
        } catch (\Exception $e) {
            \Log::error('Azure AD login error: ' . $e->getMessage());
            \Log::error('Azure AD login error details: ' . $e->getTraceAsString());
            
            // More specific error messages
            $errorMessage = __('welcome.errors.login_failed');
            
            if (strpos($e->getMessage(), 'invalid_client') !== false) {
                $errorMessage = __('welcome.errors.azure_config_error');
            } elseif (strpos($e->getMessage(), 'AADSTS7000222') !== false) {
                $errorMessage = __('welcome.errors.azure_secret_expired');
            } elseif (strpos($e->getMessage(), 'AADSTS50020') !== false) {
                $errorMessage = __('welcome.errors.user_not_found');
            } elseif (strpos($e->getMessage(), 'AADSTS900144') !== false) {
                $errorMessage = __('welcome.errors.azure_oauth_error');
            } elseif (strpos($e->getMessage(), 'AADSTS9002325') !== false) {
                $errorMessage = __('welcome.errors.azure_pkce_error');
            }
            
            return redirect('/')->with('error', $errorMessage);
        }
    }
    
    /**
     * Generate a cryptographically secure code verifier for PKCE
     */
    private function generateCodeVerifier(): string
    {
        return rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
    }
    
    /**
     * Generate code challenge from code verifier
     */
    private function generateCodeChallenge(string $codeVerifier): string
    {
        return rtrim(strtr(base64_encode(hash('sha256', $codeVerifier, true)), '+/', '-_'), '=');
    }
    
    /**
     * Exchange authorization code for access token using PKCE
     */
    private function exchangeCodeForToken(string $code, string $codeVerifier): ?array
    {
        $response = Http::asForm()->post('https://login.microsoftonline.com/' . config('services.microsoft.tenant') . '/oauth2/v2.0/token', [
            'client_id' => config('services.microsoft.client_id'),
            'client_secret' => config('services.microsoft.client_secret'),
            'code' => $code,
            'redirect_uri' => config('services.microsoft.redirect'),
            'grant_type' => 'authorization_code',
            'code_verifier' => $codeVerifier,
        ]);
        
        if ($response->successful()) {
            return $response->json();
        }
        
        \Log::error('Token exchange failed', [
            'status' => $response->status(),
            'body' => $response->body()
        ]);
        
        return null;
    }
    
    /**
     * Get user information from Microsoft Graph API
     */
    private function getUserInfo(string $accessToken): ?array
    {
        $response = Http::withToken($accessToken)->get('https://graph.microsoft.com/v1.0/me');
        
        if ($response->successful()) {
            return $response->json();
        }
        
        \Log::error('Failed to get user info', [
            'status' => $response->status(),
            'body' => $response->body()
        ]);
        
        return null;
    }
}
