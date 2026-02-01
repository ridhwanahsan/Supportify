-- ============================================
-- Supportify Row Level Security (RLS) Policies
-- ============================================
-- Purpose: Configure security policies for Supabase tables
-- IMPORTANT: These policies are designed for use with WordPress authentication
-- Version: 1.0.0
-- ============================================

-- ============================================
-- IMPORTANT SECURITY NOTES
-- ============================================
--
-- 1. WordPress users are NOT authenticated to Supabase
--    - WordPress handles authentication via sessions and nonces
--    - Supabase receives requests with the anon (public) key
--    - Security is enforced through WordPress capability checks
--
-- 2. RLS policies are PERMISSIVE by design
--    - They allow the anon key to read/write data
--    - WordPress validates permissions before making requests
--    - This is a hybrid security model: WordPress + Supabase RLS
--
-- 3. NEVER use the service_role key in WordPress
--    - Only use the anon (public) key
--    - The anon key is safe to expose in frontend JavaScript
--
-- 4. Multi-site filtering is done at the application level
--    - WordPress includes wp_site_url in all queries
--    - This prevents data leakage between sites using the same Supabase project
--
-- ============================================

-- ============================================
-- ENABLE ROW LEVEL SECURITY
-- ============================================

ALTER TABLE tickets ENABLE ROW LEVEL SECURITY;
ALTER TABLE messages ENABLE ROW LEVEL SECURITY;
ALTER TABLE live_chats ENABLE ROW LEVEL SECURITY;
ALTER TABLE chat_messages ENABLE ROW LEVEL SECURITY;

-- ============================================
-- TICKETS TABLE POLICIES
-- ============================================

-- Policy: Allow anon to insert tickets
-- WordPress validates user permissions before insertion
CREATE POLICY "Allow anon to insert tickets" ON tickets
    FOR INSERT TO anon
    WITH CHECK (true);

-- Policy: Allow anon to select tickets
-- WordPress filters results by user/site
CREATE POLICY "Allow anon to select tickets" ON tickets
    FOR SELECT TO anon
    USING (true);

-- Policy: Allow anon to update tickets
-- WordPress validates admin permissions before updates
CREATE POLICY "Allow anon to update tickets" ON tickets
    FOR UPDATE TO anon
    USING (true)
    WITH CHECK (true);

-- Policy: Allow anon to delete tickets (optional)
-- Uncomment if you want to allow ticket deletion
-- CREATE POLICY "Allow anon to delete tickets" ON tickets
--     FOR DELETE TO anon
--     USING (true);

-- ============================================
-- MESSAGES TABLE POLICIES
-- ============================================

-- Policy: Allow anon to insert messages
CREATE POLICY "Allow anon to insert messages" ON messages
    FOR INSERT TO anon
    WITH CHECK (true);

-- Policy: Allow anon to select messages
CREATE POLICY "Allow anon to select messages" ON messages
    FOR SELECT TO anon
    USING (true);

-- Note: Messages are typically not updated or deleted
-- If needed, add UPDATE and DELETE policies similar to tickets

-- ============================================
-- LIVE_CHATS TABLE POLICIES
-- ============================================

-- Policy: Allow anon to insert live chats
CREATE POLICY "Allow anon to insert live_chats" ON live_chats
    FOR INSERT TO anon
    WITH CHECK (true);

-- Policy: Allow anon to select live chats
CREATE POLICY "Allow anon to select live_chats" ON live_chats
    FOR SELECT TO anon
    USING (true);

-- Policy: Allow anon to update live chats
-- Needed for status updates
CREATE POLICY "Allow anon to update live_chats" ON live_chats
    FOR UPDATE TO anon
    USING (true)
    WITH CHECK (true);

-- ============================================
-- CHAT_MESSAGES TABLE POLICIES
-- ============================================

-- Policy: Allow anon to insert chat messages
CREATE POLICY "Allow anon to insert chat_messages" ON chat_messages
    FOR INSERT TO anon
    WITH CHECK (true);

-- Policy: Allow anon to select chat messages
-- This is needed for real-time subscriptions
CREATE POLICY "Allow anon to select chat_messages" ON chat_messages
    FOR SELECT TO anon
    USING (true);

-- ============================================
-- ALTERNATIVE: RESTRICTIVE POLICIES (Optional)
-- ============================================
--
-- If you want tighter RLS policies (not recommended for this use case),
-- you can create more restrictive policies. However, this requires
-- passing authentication tokens from WordPress to Supabase.
--
-- Example restricted policy for tickets (DO NOT USE unless you implement auth):
--
-- CREATE POLICY "Users can only view their own tickets" ON tickets
--     FOR SELECT TO anon
--     USING (
--         wp_site_url = current_setting('request.headers.x-site-url', true)
--         AND (
--             wp_user_id = current_setting('request.headers.x-user-id', true)::integer
--             OR current_setting('request.headers.x-is-admin', true) = 'true'
--         )
--     );
--
-- This approach requires:
-- 1. Sending custom headers (X-Site-URL, X-User-ID, X-Is-Admin) with every request
-- 2. Validating those headers server-side (which WordPress cannot do with anon key)
-- 3. Much more complex implementation
--
-- For this reason, we use the permissive approach and rely on WordPress security.

-- ============================================
-- TESTING POLICIES
-- ============================================
--
-- After applying these policies, test them by:
--
-- 1. Connect to Supabase using your anon key
-- 2. Try to SELECT data: Should work
-- 3. Try to INSERT data: Should work
-- 4. Try to UPDATE data: Should work
--
-- The actual data filtering happens in WordPress, not in Supabase RLS.

-- ============================================
-- VERIFICATION QUERIES
-- ============================================
--
-- Check if RLS is enabled:
-- SELECT schemaname, tablename, rowsecurity FROM pg_tables WHERE schemaname = 'public';
--
-- List all policies:
-- SELECT * FROM pg_policies WHERE schemaname = 'public';

-- ============================================
-- RLS POLICIES CONFIGURED SUCCESSFULLY
-- ============================================
-- Remember: WordPress handles authentication and authorization.
-- These RLS policies allow the anon key to function.
-- Always validate permissions in WordPress before making Supabase requests.
-- ============================================
