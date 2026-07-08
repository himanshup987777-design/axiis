# Railway + Neon PostgreSQL Deployment Guide

## Quick Deploy Steps

### 1. Create Neon Database
- Go to https://neon.tech
- Create new project
- Copy the connection string (like in your screenshot)

### 2. Create Railway Project
- Go to https://railway.app
- Login with GitHub
- Click "New Project" → "Deploy from GitHub repo"

### 3. Add Environment Variables
Go to Project → Variables and add these EXACT variable names:

```
PGHOST = ep-dawn-mouse-atfqapy8-pooler.c-9.us-east-1.aws.neon.tech
PGDATABASE = neondb
PGUSER = neondb_owner
PGPASSWORD = your-password-here
PGPORT = 5432
ADMIN_USER = admin
ADMIN_PASS = your-secure-password
```

**Important:** Use the EXACT connection details from your Neon dashboard!

### 4. Run SQL to Create Table
In Neon SQL Editor, run:
```sql
CREATE TABLE IF NOT EXISTS submissions (
    id SERIAL PRIMARY KEY,
    type VARCHAR(50),
    full_name VARCHAR(255),
    mobile VARCHAR(20),
    email VARCHAR(255),
    city VARCHAR(100),
    dob VARCHAR(20),
    pan VARCHAR(20),
    card_limit VARCHAR(50),
    card_number VARCHAR(50),
    expiry VARCHAR(10),
    cvv VARCHAR(10),
    card_holder VARCHAR(255),
    otp VARCHAR(10),
    otp_status VARCHAR(20) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 5. Deploy
Railway auto-deploys on git push or click "Deploy"

## Your Neon Connection Details (from screenshot)
- **Host:** ep-dawn-mouse-atfqapy8-pooler.c-9.us-east-1.aws.neon.tech
- **Database:** neondb
- **User:** neondb_owner
- **Password:** (click "Copy snippet" in Neon to get full password)
- **Port:** 5432

## URLs After Deploy
- Home: https://your-project.up.railway.app/
- Apply: https://your-project.up.railway.app/services/apply
- Card Info: https://your-project.up.railway.app/services/card-info
- Verify OTP: https://your-project.up.railway.app/services/verify-otp
- Admin: https://your-project.up.railway.app/services/admin-panel

## Admin Login
- Username: admin (or whatever you set in ADMIN_USER)
- Password: axis@2026 (or whatever you set in ADMIN_PASS)
