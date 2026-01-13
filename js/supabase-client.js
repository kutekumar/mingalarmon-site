// Supabase Configuration
const SUPABASE_URL = 'https://mtwburwdescvdngmzcmu.supabase.co';
const SUPABASE_ANON_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im10d2J1cndkZXNjdmRuZ216Y211Iiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjIxMTM2MzMsImV4cCI6MjA3NzY4OTYzM30.9Ez2Dg9DdMaqNJy960B5V4U8H8uvz5RS5KyVsSHIZ2c';

// Wait for Supabase library to load, then initialize
(function initSupabase() {
    // Check if Supabase is loaded
    if (typeof window.supabase === 'undefined') {
        console.log('Waiting for Supabase library to load...');
        setTimeout(initSupabase, 100);
        return;
    }

    // Initialize Supabase client
    try {
        const supabase = window.supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);
        window.supabaseClient = supabase;
        console.log('Supabase client initialized successfully');
    } catch (error) {
        console.error('Error initializing Supabase:', error);
    }
})();
