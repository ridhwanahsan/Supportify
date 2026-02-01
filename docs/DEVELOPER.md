# Supportify Developer Documentation

Complete developer guide for extending and customizing the Supportify plugin.

---

## Table of Contents

1. [Plugin Architecture](#plugin-architecture)
2. [File Structure](#file-structure)
3. [Core Classes](#core-classes)
4. [Hooks & Filters](#hooks--filters)
5. [Extending Functionality](#extending-functionality)
6. [Security Best Practices](#security-best-practices)
7. [Coding Standards](#coding-standards)
8. [Contributing Guidelines](#contributing-guidelines)

---

## Plugin Architecture

Supportify follows WordPress plugin best practices with clean OOP architecture.

### Design Patterns

- **Singleton Pattern**: Main plugin class
- **Dependency Injection**: Pass dependencies through constructors
- **Hook Loader**: Centralized hook management
- **Facade Pattern**: Supabase API wrapper
- **Strategy Pattern**: Feature flags system

### Data Flow

```
WordPress Request
    ↓
Supportify Main Class
    ↓
├── Admin (if admin area)
│   ├── Settings Pages
│   ├── Dashboard Views
│   └── AJAX Handlers
    ↓
├── Public (if frontend)
│   ├── Shortcodes
│   ├── Widgets
│   └── AJAX Handlers
    ↓
Supabase API Wrapper
    ↓
Supabase REST API
    ↓
PostgreSQL Database
```

---

## File Structure

```
supportify/
├── supportify.php              # Main plugin file
├── uninstall.php               # Uninstall cleanup
├── README.txt                  # WordPress.org readme
│
├── includes/                   # Core classes
│   ├── class-supportify.php    # Main plugin class
│   ├── class-supportify-loader.php
│   ├── class-supportify-activator.php
│   ├── class-supportify-deactivator.php
│   ├── class-supportify-supabase-api.php
│   ├── class-supportify-user-mapper.php
│   ├── class-supportify-features.php
│   └── class-supportify-ajax.php
│
├── admin/                      # Admin-specific functionality
│   ├── class-supportify-admin.php
│   ├── class-supportify-settings.php
│   ├── class-supportify-chat-admin.php
│   ├── class-supportify-tickets-admin.php
│   ├── class-supportify-plan-settings.php
│   └── class-supportify-debug.php
│
├── public/                     # Public-facing functionality
│   ├── class-supportify-public.php
│   ├── class-supportify-chat-widget.php
│   └── class-supportify-ticket-form.php
│
├── assets/                     # Frontend assets
│   ├── css/
│   │   ├── admin.css
│   │   └── public.css
│   └── js/
│       ├── admin.js
│       ├── chat-widget.js
│       └── tickets.js
│
├── database/                   # Database schema
│   ├── schema.sql
│   └── rls-policies.sql
│
└── docs/                       # Documentation
    ├── SUPABASE_SETUP.md
    ├── FEATURES.md
    └── DEVELOPER.md (this file)
```

---

## Core Classes

### 1. Supportify (Main Class)

**File**: `includes/class-supportify.php`

**Purpose**: Orchestrates the plugin lifecycle

**Key Methods**:
```php
__construct()              // Initialize plugin
load_dependencies()        // Include required files
define_admin_hooks()       // Register admin hooks
define_public_hooks()      // Register public hooks
run()                      // Execute the plugin
```

**Usage**:
```php
$plugin = new Supportify();
$plugin->run();
```

---

### 2. Supportify_Loader

**File**: `includes/class-supportify-loader.php`

**Purpose**: Centralized hook management

**Key Methods**:
```php
add_action( $hook, $component, $callback, $priority, $accepted_args )
add_filter( $hook, $component, $callback, $priority, $accepted_args )
run()  // Register all hooks with WordPress
```

**Usage**:
```php
$loader = new Supportify_Loader();
$loader->add_action( 'wp_footer', $component, 'method_name' );
$loader->run();
```

---

### 3. Supportify_Supabase_API

**File**: `includes/class-supportify-supabase-api.php`

**Purpose**: Wrapper for Supabase REST API

**Key Methods**:
```php
validate_connection()             // Test Supabase connection
select( $table, $args )           // SELECT query
insert( $table, $data )           // INSERT query
update( $table, $data, $where )   // UPDATE query
delete( $table, $where )          // DELETE query
is_ready()                        // Check if configured
get_client_config()               // Get config for JS client
```

**Usage**:
```php
$api = new Supportify_Supabase_API();

// Check if ready
if ( $api->is_ready() ) {
    
    // Select data
    $tickets = $api->select( 'tickets', array(
        'eq' => array( 'status' => 'open' ),
        'limit' => 10
    ) );
    
    // Insert data
    $result = $api->insert( 'tickets', array(
        'subject' => 'New ticket',
        'status' => 'open'
    ) );
}
```

---

### 4. Supportify_Features

**File**: `includes/class-supportify-features.php`

**Purpose**: Manage free vs paid features

**Key Methods**:
```php
is_paid_plan()                    // Check if paid plan
is_feature_available( $feature )  // Check feature availability
get_chat_limit()                  // Get chat limit
can_create_chat()                 // Validate chat creation
get_upgrade_prompt( $feature )    // Get upgrade message
get_feature_comparison()          // Get feature table data
```

**Usage**:
```php
// Check plan
if ( Supportify_Features::is_paid_plan() ) {
    // Paid features
}

// Check specific feature
if ( Supportify_Features::is_feature_available( 'file_attachments' ) ) {
    // Show file upload
} else {
    echo Supportify_Features::get_upgrade_prompt( 'file_attachments' );
}
```

---

### 5. Supportify_User_Mapper

**File**: `includes/class-supportify-user-mapper.php`

**Purpose**: Map WordPress users to Supabase

**Key Methods**:
```php
get_current_user_identifier()     // Get user or guest ID
get_guest_session_id()            // Generate/retrieve session
get_user_display_name( $user )    // Get display name
get_user_email( $user )           // Get email
get_site_identifier()             // Get site URL
get_supabase_user_data( $user )   // Format for Supabase
```

**Usage**:
```php
$user = Supportify_User_Mapper::get_current_user_identifier();
// Returns: array( 'type' => 'user', 'id' => 123 )
// OR:      array( 'type' => 'guest', 'id' => 'guest_xxx' )

$data = Supportify_User_Mapper::get_supabase_user_data( $user );
// Returns complete data for insert
```

---

## Hooks & Filters

### Custom Actions

```php
// Fired when chat session is created
do_action( 'supportify_chat_created', $chat_id, $user_identifier );

// Fired when ticket is created
do_action( 'supportify_ticket_created', $ticket_id, $user_id );

// Fired when message is sent
do_action( 'supportify_message_sent', $message_id, $type );
```

### Custom Filters

```php
// Modify chat widget HTML
apply_filters( 'supportify_chat_widget_html', $html );

// Modify ticket form fields
apply_filters( 'supportify_ticket_form_fields', $fields );

// Modify feature availability
apply_filters( 'supportify_feature_available', $available, $feature );

// Modify Supabase API headers
apply_filters( 'supportify_api_headers', $headers );
```

### Usage Examples

**Add custom action when ticket is created**:
```php
add_action( 'supportify_ticket_created', 'my_custom_notification', 10, 2 );

function my_custom_notification( $ticket_id, $user_id ) {
    // Send Slack notification
    // Log to custom system
    // Trigger automation
}
```

**Modify chat widget appearance**:
```php
add_filter( 'supportify_chat_widget_html', 'my_custom_widget' );

function my_custom_widget( $html ) {
    // Add custom CSS class
    $html = str_replace( 'supportify-chat-widget', 'supportify-chat-widget my-custom-class', $html );
    return $html;
}
```

---

## Extending Functionality

### Add Custom Ticket Field

**Step 1**: Add field to form

```php
add_filter( 'supportify_ticket_form_fields', 'add_department_field' );

function add_department_field( $fields ) {
    $fields['department'] = array(
        'type' => 'select',
        'label' => 'Department',
        'options' => array(
            'sales' => 'Sales',
            'support' => 'Support',
            'billing' => 'Billing'
        )
    );
    return $fields;
}
```

**Step 2**: Save field data

```php
add_action( 'supportify_ticket_created', 'save_department_field', 10, 2 );

function save_department_field( $ticket_id, $user_id ) {
    if ( isset( $_POST['department'] ) ) {
        $department = sanitize_text_field( $_POST['department'] );
        // Save to Supabase or WordPress meta
    }
}
```

---

### Add Custom Feature Flag

**Step 1**: Define feature in `class-supportify-features.php`:

```php
public static function get_available_features() {
    $features = array( 'basic_tickets', 'basic_chat' );
    
    if ( self::is_paid_plan() ) {
        $features[] = 'custom_branding';  // Add new feature
    }
    
    return $features;
}
```

**Step 2**: Check feature in your code:

```php
if ( Supportify_Features::is_feature_available( 'custom_branding' ) ) {
    // Show branding options
}
```

---

### Create Custom Admin Page

**Step 1**: Create class file `admin/class-supportify-analytics.php`:

```php
class Supportify_Analytics {
    public function render_page() {
        ?>
        <div class="wrap">
            <h1>Support Analytics</h1>
            <!-- Your custom content -->
        </div>
        <?php
    }
}
```

**Step 2**: Register menu in `class-supportify-admin.php`:

```php
add_submenu_page(
    'supportify',
    'Analytics',
    'Analytics',
    'manage_options',
    'supportify-analytics',
    array( new Supportify_Analytics(), 'render_page' )
);
```

---

### Add Custom AJAX Handler

**Step 1**: Register action in `class-supportify-ajax.php`:

```php
add_action( 'wp_ajax_supportify_custom_action', array( $this, 'custom_action' ) );
```

**Step 2**: Create handler method:

```php
public function custom_action() {
    check_ajax_referer( 'supportify_public_nonce', 'nonce' );
    
    // Your logic here
    $data = array( 'result' => 'success' );
    
    wp_send_json_success( $data );
}
```

**Step 3**: Call from JavaScript:

```javascript
jQuery.ajax({
    url: supportifyPublic.ajax_url,
    type: 'POST',
    data: {
        action: 'supportify_custom_action',
        nonce: supportifyPublic.nonce
    },
    success: function(response) {
        console.log(response);
    }
});
```

---

## Security Best Practices

### 1. Input Sanitization

**Always sanitize user input**:
```php
$subject = sanitize_text_field( $_POST['subject'] );
$message = sanitize_textarea_field( $_POST['message'] );
$email = sanitize_email( $_POST['email'] );
$url = esc_url_raw( $_POST['url'] );
```

### 2. Output Escaping

**Always escape output**:
```php
echo esc_html( $user_input );
echo esc_attr( $attribute );
echo esc_url( $link );
echo wp_kses_post( $html_content );
```

### 3. Nonce Validation

**Always verify nonces**:
```php
// In form:
wp_nonce_field( 'supportify_action', 'supportify_nonce' );

// In handler:
if ( ! wp_verify_nonce( $_POST['supportify_nonce'], 'supportify_action' ) ) {
    wp_die( 'Security check failed' );
}
```

### 4. Capability Checks

**Always check user capabilities**:
```php
if ( ! current_user_can( 'manage_options' ) ) {
    wp_die( 'Unauthorized access' );
}
```

### 5. SQL Injection Prevention

**Use Supabase API, not raw SQL**:
```php
// ✅ GOOD: Use API wrapper
$api->select( 'tickets', array( 'eq' => array( 'id' => $id ) ) );

// ❌ BAD: Never build raw queries
// $sql = "SELECT * FROM tickets WHERE id = " . $_GET['id'];
```

### 6. CSRF Protection

**All forms must have nonces**:
```php
<form method="post">
    <?php wp_nonce_field( 'supportify_form', 'supportify_nonce' ); ?>
    <!-- form fields -->
</form>
```

---

## Coding Standards

### WordPress Coding Standards

Follow [WordPress PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/):

- **Indentation**: Tabs, not spaces
- **Braces**: Opening brace on same line
- **Naming**: `lowercase_with_underscores`
- **Class names**: `Class_Name_With_Underscores`

### PHPDoc Comments

**All functions must have PHPDoc**:
```php
/**
 * Short description.
 *
 * Long description if needed.
 *
 * @since  1.0.0
 * @param  string $param1 Description.
 * @param  int    $param2 Description.
 * @return bool   True on success, false on failure.
 */
public function my_function( $param1, $param2 ) {
    //...
}
```

### File Headers

**All files must have headers**:
```php
/**
 * Description of file.
 *
 * More details if needed.
 *
 * @package    Supportify
 * @subpackage Supportify/includes
 * @since      1.0.0
 */
```

---

## Contributing Guidelines

### Submitting Issues

1. Check existing issues first
2. Provide clear reproduction steps
3. Include WordPress/PHP versions
4. Include error messages/logs

### Submitting Pull Requests

1. Fork the repository
2. Create feature branch: `git checkout -b feature/my-feature`
3. Follow coding standards
4. Test thoroughly
5. Commit with clear messages
6. Submit PR with description

### Testing Checklist

Before submitting:

- [ ] Follows WordPress coding standards
- [ ] All inputs sanitized
- [ ] All outputs escaped
- [ ] Nonces verified
- [ ] Capabilities checked
- [ ] No PHP errors/warnings
- [ ] Tested with WordPress 5.8+
- [ ] Tested with PHP 7.4+
- [ ] Compatible with common themes
- [ ] Tested on mobile devices

---

## Additional Resources

- **WordPress Plugin Handbook**: [developer.wordpress.org/plugins](https://developer.wordpress.org/plugins/)
- **Supabase Documentation**: [supabase.com/docs](https://supabase.com/docs)
- **WordPress Coding Standards**: [developer.wordpress.org/coding-standards](https://developer.wordpress.org/coding-standards/)

---

**Happy coding! 🚀**
