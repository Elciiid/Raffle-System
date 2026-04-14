-- Raffle System Migration - Supabase Initialization Script
-- Tables are prefixed with raffle_ as requested.

-- 1. Session Storage
CREATE TABLE IF NOT EXISTS raffle_app_sessions (
    id VARCHAR(255) PRIMARY KEY,
    data TEXT NOT NULL,
    timestamp INTEGER NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_raffle_sessions_timestamp ON raffle_app_sessions(timestamp);

-- 2. User Management
CREATE TABLE IF NOT EXISTS raffle_app_users (
    user_id SERIAL PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL, -- bcrypt hash
    full_name VARCHAR(255),
    role VARCHAR(50) DEFAULT 'user',
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- 3. Prize Inventory
CREATE TABLE IF NOT EXISTS raffle_prizes (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(255),
    winners_count INTEGER DEFAULT 0,
    total_inventory INTEGER DEFAULT 0,
    simultaneous_winners INTEGER DEFAULT 1,
    allow_repeat_wins BOOLEAN DEFAULT FALSE,
    weight_production FLOAT DEFAULT 1.0,
    weight_it FLOAT DEFAULT 1.0,
    weight_office FLOAT DEFAULT 1.0,
    prize VARCHAR(255),
    prize_type VARCHAR(50),
    sort_order INTEGER DEFAULT 0
);

-- 4. Winners History
CREATE TABLE IF NOT EXISTS raffle_winners (
    id SERIAL PRIMARY KEY,
    biometrics_id VARCHAR(50),
    name VARCHAR(255),
    department VARCHAR(100),
    prize_won VARCHAR(255),
    won_at TIMESTAMPTZ DEFAULT NOW()
);

-- 5. Participant Pools
CREATE TABLE IF NOT EXISTS raffle_employees (
    biometricsid VARCHAR(50) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    department VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS raffle_attendance (
    biometricsid VARCHAR(50) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    department VARCHAR(100) NOT NULL,
    scanned_at TIMESTAMPTZ DEFAULT NOW()
);

-- 6. Application State (Replacing raffle_state.json)
CREATE TABLE IF NOT EXISTS raffle_app_state (
    key VARCHAR(100) PRIMARY KEY,
    value JSONB NOT NULL
);

-- MOCK DATA --

-- Insert Admin User (password: password)
INSERT INTO raffle_app_users (username, password, full_name, role)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Admin', 'admin')
ON CONFLICT (username) DO NOTHING;

-- Insert Mock Prizes
INSERT INTO raffle_prizes (title, subtitle, winners_count, total_inventory, simultaneous_winners, allow_repeat_wins, sort_order)
VALUES 
('iPhone 15 Pro', '256GB Natural Titanium', 1, 1, 1, FALSE, 1),
('MacBook Air M2', '13-inch 8GB/256GB', 2, 2, 1, FALSE, 2),
('Sony PlayStation 5', 'Digital Edition with Extra Controller', 3, 3, 1, FALSE, 3),
('Samsung 65" UHD TV', 'Crystal UHD Series 8', 5, 5, 1, FALSE, 4),
('Logitech G Pro Mouse', 'Wireless Gaming Mouse', 10, 10, 2, TRUE, 5);

-- Insert Mock Employees
INSERT INTO raffle_employees (biometricsid, name, department)
VALUES 
('EMP001', 'John Doe', 'Information Technology'),
('EMP002', 'Jane Smith', 'Production'),
('EMP003', 'Robert Brown', 'General Office'),
('EMP004', 'Alice Johnson', 'Production'),
('EMP005', 'Charlie Davis', 'Information Technology'),
('EMP006', 'Eve Wilson', 'Production'),
('EMP007', 'Frank Miller', 'General Office'),
('EMP008', 'Grace Lee', 'Information Technology'),
('EMP009', 'Henry Garcia', 'Production'),
('EMP010', 'Ivy Martinez', 'General Office'),
('EMP011', 'Liam Wilson', 'Production'),
('EMP012', 'Emma Taylor', 'Information Technology'),
('EMP013', 'Noah Anderson', 'Production'),
('EMP014', 'Olivia Thomas', 'General Office'),
('EMP015', 'William Moore', 'Production'),
('EMP016', 'Sophia Jackson', 'Information Technology'),
('EMP017', 'James White', 'Production'),
('EMP018', 'Isabella Harris', 'General Office'),
('EMP019', 'Benjamin Martin', 'Production'),
('EMP020', 'Charlotte Thompson', 'Information Technology'),
('EMP021', 'Lucas Garcia', 'Production'),
('EMP022', 'Mia Martinez', 'General Office'),
('EMP023', 'Mason Robinson', 'Production'),
('EMP024', 'Amelia Clark', 'Information Technology'),
('EMP025', 'Ethan Rodriguez', 'Production'),
('EMP026', 'Harper Lewis', 'General Office'),
('EMP027', 'Alexander Lee', 'Production'),
('EMP028', 'Evelyn Walker', 'Information Technology'),
('EMP029', 'Daniel Hall', 'Production'),
('EMP030', 'Abigail Allen', 'General Office');

-- Insert Mock Attendance (Subset of employees)
INSERT INTO raffle_attendance (biometricsid, name, department)
SELECT biometricsid, name, department FROM raffle_employees LIMIT 20;

-- Initialize Application State
INSERT INTO raffle_app_state (key, value)
VALUES ('current_raffle', '{"is_drawing": false, "timestamp": 0, "current_winners": [], "current_prize": null, "participant_source": "master"}'::jsonb)
ON CONFLICT (key) DO NOTHING;
