<?php
/**
 * TEMPORARY TEST FILE
 * Delete this after verifying Supabase connection
 */

// Your Supabase credentials
$supabase_url = 'https://oyxfppfhniorhuxbkbyx.supabase.co';
$supabase_key = 'sb_publishable_rk60dgq2zZ5PS9cGPONNsg_Kdnq7BDZ';

echo "<h2>Supabase Connection Test</h2>";

// Test 1: Check if URL is reachable
echo "<h3>Test 1: Ping Supabase</h3>";
$response = wp_remote_get( $supabase_url . '/rest/v1/', array(
    'headers' => array(
        'apikey' => $supabase_key,
        'Authorization' => 'Bearer ' . $supabase_key,
    )
) );

if ( is_wp_error( $response ) ) {
    echo "❌ Error: " . $response->get_error_message() . "<br>";
} else {
    echo "✅ Response Code: " . wp_remote_retrieve_response_code( $response ) . "<br>";
    echo "Response Body: <pre>" . wp_remote_retrieve_body( $response ) . "</pre>";
}

// Test 2: Try to access tickets table
echo "<h3>Test 2: Access Tickets Table</h3>";
$response = wp_remote_get( $supabase_url . '/rest/v1/tickets?limit=1', array(
    'headers' => array(
        'apikey' => $supabase_key,
        'Authorization' => 'Bearer ' . $supabase_key,
    )
) );

if ( is_wp_error( $response ) ) {
    echo "❌ Error: " . $response->get_error_message() . "<br>";
} else {
    $code = wp_remote_retrieve_response_code( $response );
    $body = wp_remote_retrieve_body( $response );
    
    echo "Response Code: " . $code . "<br>";
    echo "Response Body: <pre>" . htmlspecialchars( $body ) . "</pre>";
    
    if ( $code === 200 ) {
        echo "✅ SUCCESS! Tickets table is accessible!<br>";
    } elseif ( $code === 404 ) {
        echo "❌ 404 ERROR: Table 'tickets' not found.<br>";
        echo "→ Go to Supabase SQL Editor and run schema.sql<br>";
    }
}

// Test 3: List all tables
echo "<h3>Test 3: Check What Tables Exist</h3>";
echo "Go to Supabase → SQL Editor and run:<br>";
echo "<code>SELECT table_name FROM information_schema.tables WHERE table_schema = 'public';</code><br>";
echo "This will show you all tables in your database.";
?>
