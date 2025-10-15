# Azure AD Login Troubleshooting Guide

## 🚨 Current Issue: "Login failed. Please try again or contact support."

### **Error Details:**
- **Error Code**: `AADSTS7000222`
- **Error Message**: "The provided client secret keys for app 'df4daa3e-aef0-43cc-b4d9-44ff150e1c88' are expired"
- **Status**: `401 Unauthorized`

## 🔧 **Solution Steps:**

### **Step 1: Regenerate Client Secret in Azure AD**

1. **Go to Azure Portal**: https://portal.azure.com
2. **Navigate to**: Azure Active Directory > App registrations
3. **Find your app**: "Employee Onboarding Tool" (Client ID: df4daa3e-aef0-43cc-b4d9-44ff150e1c88)
4. **Go to**: Certificates & secrets
5. **Delete the old secret** (if it exists)
6. **Click**: "New client secret"
7. **Add description**: "EOT Production Secret - New"
8. **Choose expiration**: 24 months (recommended)
9. **Click**: "Add"
10. **IMPORTANT**: Copy the secret value immediately (it won't be shown again)

### **Step 2: Update .env File**

Replace the old client secret with the new one:

```env
# Old (expired)
AZURE_CLIENT_SECRET=CGU8Q~aXmbaRuFeREjcv7jgCnKP9q8Z0wtiz4bd.

# New (replace with your new secret)
AZURE_CLIENT_SECRET=your-new-client-secret-here
```

### **Step 3: Clear Cache and Test**

```bash
php artisan config:clear
php artisan cache:clear
```

### **Step 4: Test Configuration**

Visit: `http://localhost:8000/test-azure`

This should show:
```json
{
  "status": "success",
  "message": "Azure AD configuration is working!",
  "redirect_url": "https://login.microsoftonline.com/...",
  "config": {
    "client_id": "df4daa3e-aef0-43cc-b4d9-44ff150e1c88",
    "tenant_id": "eec115d2-8418-4d66-8e18-b4283ffca2b1",
    "redirect_uri": "http://localhost:8000/auth/callback"
  }
}
```

## 🔍 **Common Issues and Solutions:**

### **Issue 1: Client Secret Expired**
- **Error**: `AADSTS7000222`
- **Solution**: Generate new client secret in Azure AD

### **Issue 2: Invalid Client Secret**
- **Error**: `invalid_client`
- **Solution**: Check if secret was copied correctly (no extra spaces/characters)

### **Issue 3: Wrong Redirect URI**
- **Error**: `AADSTS50011`
- **Solution**: Ensure redirect URI in Azure AD matches exactly: `http://localhost:8000/auth/callback`

### **Issue 4: User Not Found in Azure AD**
- **Error**: `AADSTS50020`
- **Solution**: Ensure user exists in the Azure AD tenant

### **Issue 5: App Registration Issues**
- **Error**: `AADSTS700016`
- **Solution**: Check if app registration exists and is properly configured

## 📋 **Verification Checklist:**

- [ ] Client secret regenerated in Azure AD
- [ ] New client secret added to `.env` file
- [ ] Config cache cleared
- [ ] Test route shows success
- [ ] User exists in both Azure AD and local database
- [ ] User has `emp_status = "Active"` and `role = "Administrator"`
- [ ] Redirect URI matches in Azure AD: `http://localhost:8000/auth/callback`

## 🧪 **Test User Details:**

**Email**: sooraj.r@thinkpalm.com
**Local Database Requirements**:
- `emp_status = "Active"`
- `role = "Administrator"`
- Email must match exactly

## 📞 **If Issues Persist:**

1. **Check Laravel Logs**: `storage/logs/laravel.log`
2. **Verify Azure AD App Registration**:
   - Client ID: df4daa3e-aef0-43cc-b4d9-44ff150e1c88
   - Tenant ID: eec115d2-8418-4d66-8e18-b4283ffca2b1
   - Redirect URI: http://localhost:8000/auth/callback
3. **Contact Azure AD Administrator** for app registration issues

## 🎯 **Expected Flow After Fix:**

1. User clicks "Sign in with Microsoft"
2. Redirected to Microsoft login page
3. User enters credentials
4. Microsoft redirects back to `/auth/callback`
5. System validates user and creates session
6. User redirected to dashboard with admin access

---

**Note**: The most common cause of this error is an expired client secret. Generate a new one in Azure AD and update your `.env` file.
