# Supabase Setup Guide for Supportify

Complete step-by-step guide to set up Supabase for the Supportify WordPress plugin.

---

## Table of Contents

1. [Create Supabase Account](#1-create-supabase-account)
2. [Create New Project](#2-create-new-project)
3. [Run Database Schema](#3-run-database-schema)
4. [Configure RLS Policies](#4-configure-rls-policies)
5. [Get API Credentials](#5-get-api-credentials)
6. [Configure WordPress Plugin](#6-configure-wordpress-plugin)
7. [Test Connection](#7-test-connection)
8. [Troubleshooting](#troubleshooting)

---

## 1. Create Supabase Account

1. Visit [supabase.com](https://supabase.com)
2. Click **"Start your project"** or **"Sign In"**
3. Sign up with:
   - GitHub (recommended)
   - Google
   - Email

**Cost:** Supabase offers a generous free tier:
- 500 MB database storage
- 1 GB file storage
- 2 million row reads per month
- Perfect for most WordPress sites!

---

## 2. Create New Project

1. After logging in, click **"New Project"**
2. Fill in project details:
   - **Organization**: Select or create one
   - **Name**: e.g., "MySite Support"
   - **Database Password**: Create a strong password (SAVE THIS!)
   - **Region**: Choose closest to your users for best performance
   - **Pricing Plan**: Start with Free tier

3. Click **"Create new project"**
4. Wait 2-3 minutes for project provisioning

---

## 3. Run Database Schema

### Step 3.1: Open SQL Editor

1. In your Supabase project dashboard, find the left sidebar
2. Click **"SQL Editor"**
3. Click **"New query"**

### Step 3.2: Execute Schema

1. On your WordPress server, navigate to:
   ```
   /wp-content/plugins/supportify/database/schema.sql
   ```

2. Open the file and copy ALL the SQL code

3. Paste it into the Supabase SQL Editor

4. Click **"Run"** (bottom right corner)

5. You should see: **"Success. No rows returned"**

### Step 3.3: Verify Tables Created

1. In the left sidebar, click **"Table Editor"**
2. You should see 4 new tables:
   - `tickets`
   - `messages`
   - `live_chats`
   - `chat_messages`

3. Click on each table to verify structure

---

## 4. Configure RLS Policies

### What is RLS?

Row Level Security (RLS) protects your data by controlling who can read/write each row. For Supportify, we use permissive policies since WordPress handles authentication.

### Step 4.1: Run RLS SQL

1. Go back to **SQL Editor**
2. Click **"New query"**
3. Open this file on your server:
   ```
   /wp-content/plugins/supportify/database/rls-policies.sql
   ```

4. Copy ALL the SQL code
5. Paste into Supabase SQL Editor
6. Click **"Run"**

### Step 4.2: Verify RLS is Enabled

1. In the left sidebar, click **"Authentication"** → **"Policies"**
2. You should see policies for all 4 tables:
   - `tickets` - 3 policies (INSERT, SELECT, UPDATE)
   - `messages` - 2 policies (INSERT, SELECT)
   - `live_chats` - 3 policies (INSERT, SELECT, UPDATE)
   - `chat_messages` - 2 policies (INSERT, SELECT)

---

## 5. Get API Credentials

### Step 5.1: Navigate to API Settings

1. Click the **Settings** icon (⚙️) in the left sidebar
2. Click **"API"** in the Settings menu

### Step 5.2: Copy Project URL

1. Find the **"Project URL"** section
2. Copy the URL (format: `https://xxxxxxxxxxxxx.supabase.co`)
3. **Save this** - you'll need it for WordPress

### Step 5.3: Copy anon (public) Key

1. Scroll down to **"Project API keys"**
2. Find **"anon public"** key
3. Click the **Copy** button
4. **Save this** - you'll need it for WordPress

⚠️ **IMPORTANT**: 
- Use **anon** key, NOT service_role key
- The service_role key bypasses RLS and should NEVER be used in WordPress
- The anon key is safe to expose in frontend JavaScript

---

## 6. Configure WordPress Plugin

### Step 6.1: Access Plugin Settings

1. Log in to your WordPress admin dashboard
2. Navigate to **Supportify** → **Settings** in the left menu

### Step 6.2: Enter Credentials

1. **Supabase Project URL**: Paste the URL you copied (Step 5.2)
2. **Supabase API Key**: Paste the anon key you copied (Step 5.3)

### Step 6.3: Save Settings

1. Click **"Save & Test Connection"**
2. Wait for validation...

---

## 7. Test Connection

### Successful Connection

You should see a **green success message**:
> ✓ Successfully connected to Supabase!

If successful:
- Your settings are saved
- The plugin can communicate with Supabase
- You're ready to use live chat and tickets!

### Connection Failed

If you see an error, see [Troubleshooting](#troubleshooting) below.

---

## Troubleshooting

### Error: "Connection failed: 404 Not Found"

**Cause**: Project URL is incorrect

**Fix**:
1. Go back to Supabase → Settings → API
2. Verify the Project URL format
3. Make sure you copied the entire URL including `https://`
4. Remove any trailing slashes

### Error: "Connection failed: 401 Unauthorized"

**Cause**: API key is incorrect or invalid

**Fix**:
1. Return to Supabase → Settings → API
2. Copy the **anon (public) key** again
3. Verify you didn't copy the service_role key by mistake
4. Make sure you copied the entire key (it's very long!)

### Error: "Connection failed: relation 'tickets' does not exist"

**Cause**: Database schema wasn't executed

**Fix**:
1. Go to Supabase → SQL Editor
2. Re-run the `schema.sql` file
3. Check for error messages in the SQL output
4. Verify tables exist in Table Editor

### Error: "Connection failed: permission denied for table tickets"

**Cause**: RLS policies not configured correctly

**Fix**:
1. Go to Supabase → SQL Editor
2. Re-run the `rls-policies.sql` file
3. Verify RLS is enabled in Authentication → Policies

### Error: "CORS policy" or "Cross-Origin Request Blocked"

**Cause**: Browser security blocking requests

**Fix**:
1. This shouldn't happen with correctly configured Supabase
2. Check your WordPress site uses HTTPS if Supabase project requires it
3. Clear browser cache and try again

### Tables Not Showing in Table Editor

**Possible Causes**:
- SQL didn't execute successfully
- SQL had syntax errors
- Wrong schema selected

**Fix**:
1. In Table Editor, make sure you're viewing **"public"** schema
2. Re-run schema.sql and check for errors
3. Try refreshing the page

---

## Verification Checklist

Before using Supportify, verify:

- [ ] Supabase project created successfully
- [ ] 4 tables exist: `tickets`, `messages`, `live_chats`, `chat_messages`
- [ ] RLS policies applied to all tables
- [ ] Project URL copied correctly
- [ ] anon API key copied (not service_role!)
- [ ] WordPress connection test passes
- [ ] Green success message in Supportify settings

---

## Next Steps

Once connected successfully:

1. **Configure Chat Settings**:
   - Go to **Supportify** → **Live Chat**
   - Customize welcome message
   - Enable auto-embed if desired

2. **Configure Ticket Settings**:
   - Go to **Supportify** → **Ticket Settings**
   - Set default priority
   - Configure notification email

3. **Add Shortcodes**:
   - Live Chat: `[supportify_chat]`
   - Tickets: `[supportify_tickets]`

4. **Test Functionality**:
   - Submit a test ticket
   - Send a test chat message
   - Verify admin dashboard shows data

---

## Need Help?

- **Documentation**: See plugin docs folder
- **Supabase Docs**: [supabase.com/docs](https://supabase.com/docs)
- **Support**: Contact plugin support

---

## Security Best Practices

✅ **DO**:
- Use the anon (public) API key
- Enable RLS on all tables
- Keep your database password secure
- Use HTTPS on your WordPress site

❌ **DON'T**:
- Never use service_role key in WordPress
- Don't disable RLS
- Don't share your database password
- Don't commit credentials to version control

---

**Setup Complete! 🎉**

Your Supportify plugin is now connected to Supabase and ready to provide amazing customer support!
