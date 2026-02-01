# Supportify Features - Free vs Paid Comparison

Complete breakdown of features available in Free and Paid plans.

---

## Plan Overview

Supportify includes a built-in feature flag system that allows you to offer different functionality based on plan type. This is designed to be extended with a payment/licensing system.

### Free Plan
Perfect for small websites and personal projects.

### Paid Plan
Unlock all premium features for professional support operations.

---

## Feature Comparison Table

| Feature | Free Plan | Paid Plan | Notes |
|---------|-----------|-----------|-------|
| **Core Ticket System** | ✅ | ✅ | Submit and manage support tickets |
| **Live Chat** | ⚠️ Limited<br/>5 chats/day | ✅ Unlimited | Real-time messaging |
| **Chat History** | ✅ | ✅ | View past conversations |
| **Ticket Priority** | ✅ Basic | ✅ Advanced | Set urgency levels |
| **File Attachments** | ❌ | ✅ | Upload files in tickets/chats |
| **Multiple Agents** | ❌ Single | ✅ Unlimited | Admin user management |
| **Realtime Notifications** | ❌ | ✅ | Instant push notifications |
| **Advanced Filters** | ❌ | ✅ | Filter tickets by multiple criteria |
| **Priority Support** | ❌ | ✅ | Faster response times |
| **Custom Branding** | ❌ | ✅ | Remove "Powered by Supportify" |
| **Analytics Dashboard** | ❌ | ✅ | Support metrics and insights |
| **Auto-Responses** | ❌ | ✅ | Automated welcome messages |
| **Ticket Categories** | ❌ | ✅ | Organize tickets by category |
| **Saved Responses** | ❌ | ✅ | Quick reply templates |
| **Export Data** | ❌ | ✅ | Export tickets as CSV |

---

## Detailed Feature Descriptions

### 1. Core Ticket System ✅ FREE & PAID

**What it does:**
- Users can submit support tickets
- View list of their submitted tickets
- Track ticket status (open, pending, solved, closed)
- Reply to existing tickets

**Free Plan:**
- Basic ticket creation
- Standard priority levels
- Email notifications (optional)

**Paid Plan:**
- Everything in Free +
- Advanced categorization
- Auto-assignment
- SLA tracking

---

### 2. Live Chat ⚠️ LIMITED FREE | ✅ UNLIMITED PAID

**What it does:**
- Real-time messaging between users and support agents
- Floating chat widget
- Message history
- Typing indicators

**Free Plan:**
- **5 chats per day** per user
- Basic chat functionality
- Manual session management

**Paid Plan:**
- **Unlimited chats**
- Proactive chat invitations
- Chat ratings
- Offline message collection

**How the limit works:**
```php
// Free plan: 5 chats/day
Supportify_Features::get_chat_limit(); // Returns 5

// Paid plan: Unlimited
Supportify_Features::get_chat_limit(); // Returns -1 (unlimited)
```

---

### 3. File Attachments ❌ FREE | ✅ PAID

**What it does:**
- Upload images, documents, and files
- Attach files to tickets and chat messages
- Secure file storage in Supabase Storage

**Free Plan:**
- Not available
- Upgrade prompt shown in UI

**Paid Plan:**
- Upload files up to 10MB
- Supported formats: images, PDFs, documents
- Virus scanning (if configured in Supabase)

**Code Example:**
```php
if ( Supportify_Features::is_feature_available( 'file_attachments' ) ) {
    // Show file upload field
} else {
    // Show upgrade prompt
    echo Supportify_Features::get_upgrade_prompt( 'file_attachments' );
}
```

---

### 4. Multiple Agents ❌ FREE | ✅ PAID

**What it does:**
- Support teams with multiple support agents
- Agent assignment to tickets/chats
- Agent performance tracking

**Free Plan:**
- Single admin can respond
- No agent management

**Paid Plan:**
- Unlimited agents
- Assign tickets to specific agents
- Agent workload balancing
- Performance analytics

---

### 5. Realtime Notifications ❌ FREE | ✅ PAID

**What it does:**
- Push notifications for new messages
- Desktop notifications
- Sound alerts
- Unread message badges

**Free Plan:**
- Manual refresh required
- No push notifications

**Paid Plan:**
- Real-time Supabase subscriptions
- Browser push notifications
- Email notifications
- Sound alerts

---

### 6. Advanced Filters ❌ FREE | ✅ PAID

**What it does:**
- Filter tickets by multiple criteria
- Search across all fields
- Save filter presets

**Free Plan:**
- Basic status filtering (open, closed)
- Simple search

**Paid Plan:**
- Filter by:
  - Status
  - Priority
  - Date range
  - Category
  - Agent
  - Custom fields
- Save custom filter views

---

### 7. Custom Branding ❌ FREE | ✅ PAID

**What it does:**
- Customize chat widget colors
- Upload custom logo
- Remove "Powered by Supportify" branding

**Free Plan:**
- Default Supportify branding
- Standard colors

**Paid Plan:**
- Full color customization
- Custom CSS support
- White-label option

---

## Implementing Feature Flags

### For Plugin Developers

The feature flag system is implemented in `includes/class-supportify-features.php`.

#### Check if Feature is Available

```php
// Check specific feature
if ( Supportify_Features::is_feature_available( 'file_attachments' ) ) {
    // Feature is available
    show_file_upload_field();
} else {
    // Feature not available
    echo Supportify_Features::get_upgrade_prompt( 'file_attachments' );
}
```

#### Check Plan Type

```php
// Check if paid plan
if ( Supportify_Features::is_paid_plan() ) {
    // User has paid plan
} else {
    // User has free plan
}
```

#### Get Chat Limit

```php
$limit = Supportify_Features::get_chat_limit();

if ( $limit === -1 ) {
    echo 'Unlimited chats';
} else {
    echo "You can create {$limit} chats per day";
}
```

---

## Upgrade Process

### For Site Owners

1. **View Current Plan**:
   - Go to **Supportify** → **Plan & Features**
   - See your current plan and feature comparison

2. **Upgrade (Manual)**:
   - Currently, upgrades are manual
   - Toggle plan in admin for testing
   - Production would integrate with payment gateway

3. **Future: Licensing Integration**:
   - Payment gateway (Stripe, PayPal)
   - License key validation
   - Automatic plan upgrades
   - Subscription management

### For Developers: Adding Payment Integration

To add payment processing:

1. **Create License System**:
   ```php
   // Check license validity
   $license = get_option( 'supportify_license_key' );
   $is_valid = your_license_validation( $license );
   
   if ( $is_valid ) {
       update_option( 'supportify_plan', array( 'plan_type' => 'paid' ) );
   }
   ```

2. **Add Payment Gateway**:
   - Integrate Stripe/PayPal
   - Handle webhooks for subscription status
   - Update plan based on payment

3. **Remote License Server**:
   - API endpoint to validate licenses
   - Track active installations
   - Handle renewals/expiration

---

## Testing Features

### Switch Plans for Testing

1. Go to **Supportify** → **Plan & Features**
2. Under "Change Plan (Testing)", select:
   - **Free Plan** - to test limitations
   - **Paid Plan** - to test full features
3. Click "Update Plan"
4. Test features in frontend

**Note**: This is for development/testing only. In production, use proper licensing.

---

## Future Features (Roadmap)

### Planned for Paid Plan:

- **AI-Powered Responses**: Suggest replies using AI
- **Multi-Language Support**: Translate chats in real-time
- **Video Chat**: Screen sharing and video calls
- **Chatbot Integration**: Automated responses
- **Knowledge Base**: Self-service help articles
- **CSAT Surveys**: Customer satisfaction ratings
- **Slack Integration**: Receive chats in Slack
- **Mobile App**: iOS and Android support

---

## Pricing Suggestions

While the plugin doesn't include payment processing, here are suggested pricing tiers:

### Free Plan
- $0/month
- Perfect for personal sites
- 5 chats/day limit
- Basic support

### Pro Plan
- $29/month or $290/year
- Small businesses
- Unlimited chats
- All features included
- Email support

### Business Plan
- $99/month or $990/year
- Growing companies
- Everything in Pro
- Priority support
- Custom integrations
- Dedicated account manager

---

## FAQ

### Can I upgrade/downgrade anytime?

*In a production setup with licensing:*
- Yes, upgrade anytime
- Downgrades effective at end of billing period
- Pro-rated refunds available

### What happens to my data if I downgrade?

*All your data remains in Supabase:*
- Tickets and chats are preserved
- Features are just disabled in the UI
- No data loss

### Can I test paid features before buying?

*Development mode:*
- Yes! Use the plan toggle in settings
- Test all features locally
- No payment required for testing

### Do you offer refunds?

*Future licensing system:*
- 14-day money-back guarantee
- No questions asked
- Full refund policy

---

## Summary

The Supportify feature flag system provides a solid foundation for offering tiered plans. While payment processing isn't included, the code is structured to easily integrate with any licensing or payment system.

**For site owners**: Start with the Free plan and upgrade when you need more features.

**For developers**: Extend the feature flag system to integrate with your preferred payment gateway and licensing solution.

---

**Need Help?**

- Check the main `README.txt` for documentation
- See `DEVELOPER.md` for extending the plugin
- Contact support for assistance
