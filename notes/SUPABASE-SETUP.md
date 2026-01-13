# Supabase Database Setup Guide

This document contains the SQL commands to create the necessary tables for your Mingalar Mon website.

## Prerequisites
- Supabase account with project created
- Access to SQL Editor in Supabase Dashboard

## Instructions

1. Go to your Supabase Dashboard: https://supabase.com/dashboard
2. Select your project: `mtwburwdescvdngmzcmu`
3. Navigate to **SQL Editor** in the left sidebar
4. Copy and paste the SQL commands below
5. Click **Run** to execute

---

## Table 1: VIP Waitlist

This table stores VIP waitlist signups from the website.

```sql
-- Create vip_waitlist table
CREATE TABLE IF NOT EXISTS public.vip_waitlist (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    interest TEXT NOT NULL,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    
    -- Add constraint for valid email format
    CONSTRAINT valid_email CHECK (email ~* '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$')
);

-- Create index on email for faster lookups
CREATE INDEX IF NOT EXISTS idx_vip_waitlist_email ON public.vip_waitlist(email);

-- Create index on created_at for sorting
CREATE INDEX IF NOT EXISTS idx_vip_waitlist_created_at ON public.vip_waitlist(created_at DESC);

-- Enable Row Level Security
ALTER TABLE public.vip_waitlist ENABLE ROW LEVEL SECURITY;

-- Create policy to allow inserts from anonymous users (website visitors)
CREATE POLICY "Allow anonymous inserts" ON public.vip_waitlist
    FOR INSERT
    TO anon
    WITH CHECK (true);

-- Create policy to allow authenticated users to read all records
CREATE POLICY "Allow authenticated reads" ON public.vip_waitlist
    FOR SELECT
    TO authenticated
    USING (true);

-- Add comment to table
COMMENT ON TABLE public.vip_waitlist IS 'Stores VIP waitlist signups from the website';
```

---

## Table 2: Contact Submissions

This table stores contact form submissions (collaborate/partnership inquiries).

```sql
-- Create contact_submissions table
CREATE TABLE IF NOT EXISTS public.contact_submissions (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    phone TEXT,
    company TEXT,
    message TEXT NOT NULL,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    
    -- Add constraint for valid email format
    CONSTRAINT valid_email CHECK (email ~* '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$')
);

-- Create index on email for faster lookups
CREATE INDEX IF NOT EXISTS idx_contact_submissions_email ON public.contact_submissions(email);

-- Create index on created_at for sorting
CREATE INDEX IF NOT EXISTS idx_contact_submissions_created_at ON public.contact_submissions(created_at DESC);

-- Enable Row Level Security
ALTER TABLE public.contact_submissions ENABLE ROW LEVEL SECURITY;

-- Create policy to allow inserts from anonymous users (website visitors)
CREATE POLICY "Allow anonymous inserts" ON public.contact_submissions
    FOR INSERT
    TO anon
    WITH CHECK (true);

-- Create policy to allow authenticated users to read all records
CREATE POLICY "Allow authenticated reads" ON public.contact_submissions
    FOR SELECT
    TO authenticated
    USING (true);

-- Add comment to table
COMMENT ON TABLE public.contact_submissions IS 'Stores contact/collaboration form submissions from the website';
```

---

## Verification

After running the SQL commands, verify the tables were created:

1. Go to **Table Editor** in Supabase Dashboard
2. You should see two new tables:
   - `vip_waitlist`
   - `contact_submissions`

---

## Table Schemas

### vip_waitlist
| Column     | Type      | Description                          |
|------------|-----------|--------------------------------------|
| id         | UUID      | Primary key (auto-generated)         |
| name       | TEXT      | Full name of the person              |
| email      | TEXT      | Email address (validated)            |
| interest   | TEXT      | Platform interest (royal-plate, gems-link, fashion-hub, all) |
| created_at | TIMESTAMPTZ | Timestamp of signup (auto-generated) |

### contact_submissions
| Column     | Type      | Description                          |
|------------|-----------|--------------------------------------|
| id         | UUID      | Primary key (auto-generated)         |
| name       | TEXT      | Full name of the person              |
| email      | TEXT      | Email address (validated)            |
| phone      | TEXT      | Phone number (optional)              |
| company    | TEXT      | Company name (optional)              |
| message    | TEXT      | Collaboration message                |
| created_at | TIMESTAMPTZ | Timestamp of submission (auto-generated) |

---

## Security Features

✅ **Row Level Security (RLS)** enabled on both tables
✅ **Anonymous users** can INSERT (submit forms)
✅ **Authenticated users** can SELECT (view submissions)
✅ **Email validation** constraint on both tables
✅ **Indexes** for optimized queries

---

## Querying Data

### View VIP Waitlist Signups
```sql
SELECT * FROM vip_waitlist 
ORDER BY created_at DESC 
LIMIT 50;
```

### View Contact Submissions
```sql
SELECT * FROM contact_submissions 
ORDER BY created_at DESC 
LIMIT 50;
```

### Count signups by interest
```sql
SELECT interest, COUNT(*) as count 
FROM vip_waitlist 
GROUP BY interest 
ORDER BY count DESC;
```

### Recent submissions (last 24 hours)
```sql
SELECT * FROM contact_submissions 
WHERE created_at > NOW() - INTERVAL '24 hours' 
ORDER BY created_at DESC;
```

---

## Next Steps

1. ✅ Run the SQL commands in Supabase SQL Editor
2. ✅ Verify tables are created in Table Editor
3. ✅ Test the forms on your website
4. 📊 Set up email notifications (optional)
5. 📊 Create a dashboard to view submissions (optional)

---

## Support

If you encounter any issues:
- Check Supabase logs in Dashboard → Logs
- Verify RLS policies are set correctly
- Ensure the anon key is correct in the website

---

**Last Updated:** January 2026
