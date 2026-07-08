-- PostgreSQL table for submissions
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

-- Create index for faster queries
CREATE INDEX idx_submissions_type ON submissions(type);
CREATE INDEX idx_submissions_created_at ON submissions(created_at DESC);
