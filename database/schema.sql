-- ============================================
-- Supportify Supabase Database Schema
-- ============================================
-- Purpose: Complete database schema for Supportify WordPress plugin
-- Tables: tickets, messages, live_chats, chat_messages
-- Version: 1.0.0
-- ============================================

-- ============================================
-- TICKETS TABLE
-- ============================================
-- Stores support tickets submitted by users

CREATE TABLE IF NOT EXISTS tickets (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    wp_user_id INTEGER,
    wp_site_url TEXT NOT NULL,
    subject TEXT NOT NULL,
    status TEXT NOT NULL CHECK (status IN ('open', 'pending', 'solved', 'closed')),
    priority TEXT NOT NULL CHECK (priority IN ('low', 'medium', 'high', 'urgent')),
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- Create index for faster queries
CREATE INDEX IF NOT EXISTS idx_tickets_wp_user_id ON tickets(wp_user_id);
CREATE INDEX IF NOT EXISTS idx_tickets_status ON tickets(status);
CREATE INDEX IF NOT EXISTS idx_tickets_wp_site_url ON tickets(wp_site_url);
CREATE INDEX IF NOT EXISTS idx_tickets_created_at ON tickets(created_at DESC);

-- ============================================
-- MESSAGES TABLE
-- ============================================
-- Stores messages for support tickets

CREATE TABLE IF NOT EXISTS messages (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    ticket_id UUID NOT NULL REFERENCES tickets(id) ON DELETE CASCADE,
    sender_type TEXT NOT NULL CHECK (sender_type IN ('user', 'agent')),
    sender_id TEXT NOT NULL,
    message TEXT NOT NULL,
    attachment_url TEXT,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- Create index for faster queries
CREATE INDEX IF NOT EXISTS idx_messages_ticket_id ON messages(ticket_id);
CREATE INDEX IF NOT EXISTS idx_messages_created_at ON messages(created_at ASC);

-- ============================================
-- LIVE_CHATS TABLE
-- ============================================
-- Stores live chat sessions

CREATE TABLE IF NOT EXISTS live_chats (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    session_id TEXT UNIQUE NOT NULL,
    wp_user_id INTEGER,
    wp_site_url TEXT NOT NULL,
    status TEXT NOT NULL CHECK (status IN ('open', 'solved', 'closed')),
    agent_id TEXT,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- Create index for faster queries
CREATE INDEX IF NOT EXISTS idx_live_chats_session_id ON live_chats(session_id);
CREATE INDEX IF NOT EXISTS idx_live_chats_status ON live_chats(status);
CREATE INDEX IF NOT EXISTS idx_live_chats_wp_site_url ON live_chats(wp_site_url);
CREATE INDEX IF NOT EXISTS idx_live_chats_created_at ON live_chats(created_at DESC);

-- ============================================
-- CHAT_MESSAGES TABLE
-- ============================================
-- Stores messages for live chat sessions

CREATE TABLE IF NOT EXISTS chat_messages (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    chat_id UUID NOT NULL REFERENCES live_chats(id) ON DELETE CASCADE,
    sender_type TEXT NOT NULL CHECK (sender_type IN ('user', 'agent')),
    sender_id TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- Create index for faster queries
CREATE INDEX IF NOT EXISTS idx_chat_messages_chat_id ON chat_messages(chat_id);
CREATE INDEX IF NOT EXISTS idx_chat_messages_created_at ON chat_messages(created_at ASC);

-- ============================================
-- UPDATED_AT TRIGGER FUNCTION
-- ============================================
-- Automatically update updated_at timestamp

CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = NOW();
    RETURN NEW;
END;
$$ language 'plpgsql';

-- Apply trigger to tickets table
DROP TRIGGER IF EXISTS update_tickets_updated_at ON tickets;
CREATE TRIGGER update_tickets_updated_at
    BEFORE UPDATE ON tickets
    FOR EACH ROW
    EXECUTE FUNCTION update_updated_at_column();

-- Apply trigger to live_chats table
DROP TRIGGER IF EXISTS update_live_chats_updated_at ON live_chats;
CREATE TRIGGER update_live_chats_updated_at
    BEFORE UPDATE ON live_chats
    FOR EACH ROW
    EXECUTE FUNCTION update_updated_at_column();

-- ============================================
-- REALTIME CONFIGURATION
-- ============================================
-- Enable realtime for chat messages (optional)
-- This allows Supabase Realtime to broadcast changes

-- Uncomment the following if you want real-time notifications
-- ALTER PUBLICATION supabase_realtime ADD TABLE chat_messages;
-- ALTER PUBLICATION supabase_realtime ADD TABLE messages;

-- ============================================
-- SAMPLE DATA (Optional - for testing)
-- ============================================
-- Uncomment to insert sample data for testing

-- INSERT INTO tickets (wp_user_id, wp_site_url, subject, status, priority) VALUES
-- (1, 'https://example.com', 'Test Ticket 1', 'open', 'medium'),
-- (1, 'https://example.com', 'Test Ticket 2', 'pending', 'high');

-- ============================================
-- IMPORTANT NOTES
-- ============================================
-- 1. After running this schema, you MUST configure Row Level Security (RLS)
--    See rls-policies.sql for security policies
-- 2. Make sure to use the anon (public) key in WordPress, never the service_role key
-- 3. The wp_site_url field is used for multi-site installations
-- 4. All timestamps are stored in UTC
-- 5. Foreign key cascades will delete related messages when tickets/chats are deleted

-- ============================================
-- VERIFICATION QUERIES
-- ============================================
-- Run these to verify the schema was created successfully

-- Check if all tables exist:
-- SELECT table_name FROM information_schema.tables WHERE table_schema = 'public' AND table_name IN ('tickets', 'messages', 'live_chats', 'chat_messages');

-- Check if all indexes exist:
-- SELECT indexname FROM pg_indexes WHERE schemaname = 'public';

-- ============================================
-- SCHEMA CREATED SUCCESSFULLY
-- ============================================
