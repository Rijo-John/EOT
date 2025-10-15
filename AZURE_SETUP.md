# Azure AD Setup Guide

## Required Azure AD Credentials

To configure Microsoft Azure authentication, you need the following values from your Azure AD app registration:

### 1. Azure AD App Registration Setup

1. Go to [Azure Portal](https://portal.azure.com)
2. Navigate to **Azure Active Directory** > **App registrations**
3. Click **New registration**
4. Fill in:
   - **Name**: Employee Onboarding Tool
   - **Supported account types**: Accounts in this organizational directory only
   - **Redirect URI**: Web - `http://localhost:8000/auth/microsoft/callback`

### 2. Get Required Values

After creating the app registration, collect these values:

#### From Overview page:
- **Application (client) ID** → `AZURE_CLIENT_ID`
- **Directory (tenant) ID** → `AZURE_TENANT_ID`

#### From Certificates & secrets:
- Create a new **Client secret** → `AZURE_CLIENT_SECRET`

### 3. Configure Redirect URIs

In your app registration:
- **Authentication** > **Redirect URIs**:
  - `http://localhost:8000/auth/microsoft/callback`
  - `https://yourdomain.com/auth/microsoft/callback` (for production)

### 4. Set API Permissions

In **API permissions**, add:
- Microsoft Graph > Delegated permissions:
  - `openid`
  - `profile`
  - `email`
  - `User.Read`

### 5. Environment Configuration

Add these to your `.env` file:

```env
# Azure AD Configuration
AZURE_TENANT_ID=your-tenant-id-here
AZURE_CLIENT_ID=your-client-id-here
AZURE_CLIENT_SECRET=your-client-secret-here
AZURE_REDIRECT_URI=http://localhost:8000/auth/microsoft/callback
AZURE_LOGOUT_URI=http://localhost:8000
```

### 6. Files to Configure

The Azure configuration is stored in:
- **Config file**: `config/azure.php` (already created)
- **Environment**: `.env` file (add the values above)
- **Controller**: `app/Http/Controllers/AzureAuthController.php` (to be created)

### 7. Implementation Options

Choose one approach:

#### Option A: Laravel Socialite (Recommended)
```bash
composer require laravel/socialite
composer require socialiteproviders/microsoft
```

#### Option B: Custom Implementation
- Use the config values in `config/azure.php`
- Create `AzureAuthController` to handle OAuth flow
- Implement token exchange and user creation

### 8. Production Considerations

For production deployment:
- Update redirect URIs to your production domain
- Use HTTPS for all URLs
- Store client secret securely
- Consider using Azure Key Vault for secrets

### 9. Testing

After configuration:
1. Update `.env` with your Azure values
2. Clear config cache: `php artisan config:clear`
3. Test login flow at `/auth/microsoft`
4. Verify user creation in database

## Next Steps

1. Get the Azure AD credentials from your IT/Admin
2. Add them to `.env` file
3. Choose implementation approach (Socialite recommended)
4. Test the authentication flow
