=== Supportify - Live Chat & Support Tickets ===
Contributors: yourname
Tags: live chat, support tickets, supabase, customer support, helpdesk
Requires at least: 5.8
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Live Chat & Support Ticket System powered by Supabase. Realtime messaging, user support, and ticket management.

== Description ==

**Supportify** is a modern, production-ready WordPress plugin that integrates Supabase to provide powerful live chat and support ticket functionality for your website.

= Key Features =

* **Live Chat Widget** - Beautiful, responsive chat widget with realtime messaging
* **Support Ticket System** - Complete ticket management for customer support
* **Supabase Integration** - Uses your own Supabase project for data storage
* **Realtime Messaging** - Instant message delivery using Supabase Realtime
* **User & Guest Support** - Works for both logged-in users and guests
* **Free & Paid Plans** - Built-in feature flags for different plan levels
* **WordPress Standards** - Follows WordPress.org coding standards and security best practices
* **Clean OOP Architecture** - Well-organized, extensible code structure

= How It Works =

1. Create a free Supabase account at [supabase.com](https://supabase.com)
2. Create a new Supabase project
3. Run the provided SQL schema in your Supabase SQL Editor
4. Copy your Project URL and anon key
5. Enter credentials in the Supportify settings page
6. Start chatting and managing tickets!

= Use Cases =

* **Customer Support** - Provide real-time support to your customers
* **Lead Generation** - Capture leads through live chat
* **Help Desk** - Manage support requests efficiently
* **E-commerce Support** - Help customers with purchase questions
* **Technical Support** - Provide technical assistance to users

= Privacy & Data =

Each site owner connects their OWN Supabase project. Your data stays in your Supabase database - we don't store or access your data.

== Installation ==

= Automatic Installation =

1. Log in to your WordPress admin panel
2. Navigate to Plugins > Add New
3. Search for "Supportify"
4. Click "Install Now" and then "Activate"

= Manual Installation =

1. Download the plugin ZIP file
2. Log in to your WordPress admin panel
3. Navigate to Plugins > Add New > Upload Plugin
4. Choose the ZIP file and click "Install Now"
5. Click "Activate Plugin"

= After Installation =

1. Navigate to **Supportify > Settings** in your WordPress admin
2. Follow the Supabase setup guide (see Setup Guide section)
3. Configure your chat and ticket settings
4. Add shortcodes to your pages or enable auto-embed

== Supabase Setup Guide ==

= Step 1: Create Supabase Project =

1. Go to [supabase.com](https://supabase.com) and sign up/log in
2. Click "New Project"
3. Choose your organization and project name
4. Select a database password (save this!)
5. Choose your region
6. Click "Create new project"

= Step 2: Run SQL Schema =

1. In your Supabase project, click "SQL Editor" in the sidebar
2. Create a new query
3. Open the file `/wp-content/plugins/supportify/database/schema.sql`
4. Copy all the SQL code
5. Paste it into the Supabase SQL Editor
6. Click "Run" to execute
7. Verify that 4 tables were created: `tickets`, `messages`, `live_chats`, `chat_messages`

= Step 3: Configure RLS Policies =

1. In the SQL Editor, create another new query
2. Open the file `/wp-content/plugins/supportify/database/rls-policies.sql`
3. Copy all the SQL code
4. Paste and click "Run"
5. Verify that Row Level Security is enabled on all tables

= Step 4: Get API Credentials =

1. In your Supabase project, click "Settings" (gear icon)
2. Click "API" in the Settings menu
3. Copy your **Project URL** (e.g., `https://xxxxx.supabase.co`)
4. Copy your **anon public** API key (starts with `eyJhbG...`)
5. **NEVER use the service_role key!**

= Step 5: Configure WordPress Plugin =

1. In WordPress admin, go to **Supportify > Settings**
2. Paste your Project URL
3. Paste your anon (public) API Key
4. Click "Save & Test Connection"
5. You should see a success message!

== Frequently Asked Questions ==

= Do I need a Supabase account? =

Yes. Supportify requires you to connect your own Supabase project. Supabase offers a generous free tier that works great for most websites.

= Is my data secure? =

Yes! Security is enforced through:
- WordPress nonces and capability checks
- Supabase Row Level Security (RLS) policies
- Input sanitization and output escaping
- The anon key is safe to expose (it's public by design)
- NEVER use the service_role key in WordPress

= Can guests (non-logged-in users) use the chat? =

Yes! The plugin supports both WordPress users and guest users through session IDs stored in cookies.

= What's the difference between Free and Paid plans? =

The plugin includes feature flags for limiting functionality:

**Free Plan:**
- Basic ticket system
- Live chat (5 per day limit)
- Basic features

**Paid Plan:**
- Unlimited live chat
- File attachments
- Multiple agents
- Realtime notifications
- Advanced filters

*Note: Payment processing is not included. The feature flags are designed to be extended with a licensing system.*

= Can I customize the chat widget appearance? =

Yes! The widget uses CSS classes that you can override in your theme's custom CSS:
- `.supportify-chat-widget` - Main container
- `.supportify-chat-toggle` - Toggle button
- `.supportify-chat-window` - Chat window
- `.supportify-message` - Individual messages

= How do I add the chat widget to my site? =

Two ways:
1. **Auto-embed**: Enable in Settings > Live Chat Settings
2. **Shortcode**: Add `[supportify_chat]` to any page

= How do I add the ticket form? =

Use the shortcode: `[supportify_tickets]`

= Does it work with multisite? =

Yes! Each site connects to its own Supabase project. The `wp_site_url` field separates data between sites.

= What happens if Supabase is down? =

The plugin gracefully handles errors and displays user-friendly messages. Chat and ticket forms will show error states.

= Can I translate the plugin? =

Yes! The plugin is translation-ready with the text domain `supportify`. Use WPML, Polylang, or Loco Translate.

== Screenshots ==

1. Admin Settings Page - Configure Supabase connection
2. Live Chat Widget - Beautiful floating chat button
3. Chat Window - Realtime messaging interface
4. Ticket Submission Form - User-friendly ticket form
5. Admin Tickets Dashboard - Manage all support tickets
6. Feature Comparison - Free vs Paid plans

== Shortcodes ==

= Live Chat Widget =

`[supportify_chat]`

Displays the live chat widget. Can also be auto-embedded via settings.

= Support Tickets =

`[supportify_tickets]`

Displays the ticket submission form and user's ticket list.

== Changelog ==

= 1.0.0 - 2024-02-01 =
* Initial release
* Live chat with Supabase Realtime
* Support ticket system
* WordPress user and guest support
* Free/Paid feature flags
* Complete admin dashboard
* Responsive design
* Security best practices

== Upgrade Notice ==

= 1.0.0 =
Initial release of Supportify. Requires Supabase account (free tier available).

== Additional Information ==

= Support =

For support, please visit our [documentation](https://supportify.io/docs) or [contact us](https://supportify.io/contact).

= Contributing =

This plugin is open source! Contribute on [GitHub](https://github.com/yourname/supportify).

= Requirements =

* WordPress 5.8 or higher
* PHP 7.4 or higher
* Supabase account (free tier available)

= Credits =

* Built with [Supabase](https://supabase.com)
* Uses the Supabase JavaScript client library
* Follows WordPress coding standards

== Privacy Policy ==

Supportify does not collect or store any user data on external servers. All data is stored in YOUR Supabase project that you control. Please refer to Supabase's privacy policy for information about data storage on their platform.
