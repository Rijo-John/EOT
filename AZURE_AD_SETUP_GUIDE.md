# Microsoft Azure AD Setup Guide for Employee Onboarding Tool

## 🚀 Quick Setup Checklist

### 1. Azure AD App Registration Setup

#### Step 1: Create App Registration
1. Go to [Azure Portal](https://portal.azure.com)
2. Navigate to **Azure Active Directory** > **App registrations**
3. Click **New registration**
4. Fill in the details:
   - **Name**: `Employee Onboarding Tool`
   - **Supported account types**: `Accounts in this organizational directory only`
   - **Redirect URI**: `Web` - `http://localhost:8000/auth/callback`

#### Step 2: Get Required Credentials
After creating the app registration, collect these values:

**From Overview page:**
- **Application (client) ID** → This is your `AZURE_CLIENT_ID`
- **Directory (tenant) ID** → This is your `AZURE_TENANT_ID`

**From Certificates & secrets:**
1. Click **New client secret**
2. Add description: `EOT Production Secret`
3. Choose expiration (recommend 24 months)
4. Click **Add**
5. **Copy the secret value immediately** → This is your `AZURE_CLIENT_SECRET`

#### Step 3: Configure Redirect URIs
1. Go to **Authentication** in your app registration
2. Under **Redirect URIs**, add:
   - `http://localhost:8000/auth/callback` (for development)
   - `https://yourdomain.com/auth/callback` (for production)

#### Step 4: Set API Permissions
1. Go to **API permissions**
2. Click **Add a permission**
3. Select **Microsoft Graph**
4. Choose **Delegated permissions**
5. Add these permissions:
   - `openid`
   - `profile`
   - `email`
   - `User.Read`
6. Click **Add permissions**
7. Click **Grant admin consent** (if you have admin rights)

### 2. Environment Configuration

Add these values to your `.env` file:

```env
# Azure AD Configuration
AZURE_CLIENT_ID=your-application-client-id-here
AZURE_CLIENT_SECRET=your-client-secret-here
AZURE_TENANT_ID=your-tenant-id-here
AZURE_REDIRECT_URI=http://localhost:8000/auth/callback
```

### 3. Test the Configuration

1. Clear config cache: `php artisan config:clear`
2. Visit: `http://localhost:8000`
3. Click "Sign in with Microsoft"
4. You should be redirected to Microsoft login
5. After login, you'll be redirected back to the dashboard

## 🔧 Troubleshooting

### Common Issues:

#### 1. "Invalid redirect URI" Error
- **Solution**: Make sure the redirect URI in Azure AD matches exactly: `http://localhost:8000/auth/callback`
- Check for trailing slashes or HTTP vs HTTPS mismatches

#### 2. "Application not found" Error
- **Solution**: Verify your `AZURE_CLIENT_ID` is correct
- Make sure the app registration exists in the correct tenant

#### 3. "Invalid client secret" Error
- **Solution**: Generate a new client secret in Azure AD
- Make sure you copied the secret value (not the secret ID)

#### 4. "Insufficient privileges" Error
- **Solution**: Make sure you have the required API permissions
- Grant admin consent if needed

#### 5. User not found in system
- **Solution**: Make sure the user's email exists in your `users` table
- Run the sync command to populate users: `php artisan sync:heads-data`

## 📋 Required Information from Your IT Team

Ask your IT administrator for:

1. **Tenant ID** (Directory ID)
2. **Client ID** (Application ID)
3. **Client Secret** (from Certificates & secrets)
4. **Confirmation** that the redirect URI is configured
5. **API permissions** are granted

## 🔒 Security Considerations

### Production Deployment:
1. **Use HTTPS**: Always use HTTPS in production
2. **Secure Secrets**: Store client secret securely (consider Azure Key Vault)
3. **Regular Rotation**: Rotate client secrets regularly
4. **Monitor Access**: Enable Azure AD audit logs
5. **Limit Permissions**: Only grant necessary API permissions

### Environment Variables:
```env
# Development
AZURE_REDIRECT_URI=http://localhost:8000/auth/callback

# Production
AZURE_REDIRECT_URI=https://yourdomain.com/auth/callback
```

## 🎯 How It Works

1. **User clicks "Sign in with Microsoft"**
2. **Redirected to Microsoft login page**
3. **User enters credentials**
4. **Microsoft redirects back with authorization code**
5. **Laravel exchanges code for user info**
6. **System checks if user exists in database**
7. **Validates user status and role**
8. **Creates session and redirects to dashboard**

## 🔐 Role-Based Access Control

### **Administrator Users:**
- Users with `role = "Administrator"` and `emp_status = "Active"`
- Get full admin access through Microsoft login
- Can access all admin menus and functions
- Same privileges as local admin user

### **Regular Users:**
- Users with any other role (HR Manager, Recruiter, etc.)
- Get standard user access
- Limited menu options based on their role

### **Blocked Users:**
- Users with `role = NULL` or empty role
- Users with `emp_status != "Active"`
- Users with username "admin" (must use local login)
- Users not in the database

### **Error Messages:**
- **No role**: "No role assigned to your account. Please contact your administrator to assign a role."
- **Inactive**: "Your account is not active. Please contact your administrator."
- **Not found**: "Your email is not registered in our system. Please contact your administrator."
- **Admin user**: "Admin users must use the local login form."

## 📞 Support

If you encounter issues:
1. Check the Laravel logs: `storage/logs/laravel.log`
2. Verify Azure AD configuration
3. Test with a known user account
4. Contact your IT administrator for Azure AD issues

## ✅ Verification Checklist

- [ ] Azure AD app registration created
- [ ] Client ID, Client Secret, and Tenant ID obtained
- [ ] Redirect URI configured correctly
- [ ] API permissions granted
- [ ] Environment variables set in `.env`
- [ ] Config cache cleared
- [ ] Test login with a valid user account
- [ ] User exists in local database (via sync)

---

**Note**: This setup allows non-admin users to login with their Microsoft accounts. Admin users must still use the local login form for security reasons.
