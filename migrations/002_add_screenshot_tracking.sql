-- Migration: 002_Add_Screenshot_Tracking
-- Description: Add screenshot tracking and monitoring features
-- Date: 2026-03-22

-- Screenshots Table
CREATE TABLE IF NOT EXISTS screenshots (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    screenshot_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    file_size INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_time (user_id, screenshot_time)
);

-- Add monitoring settings to activity logs
ALTER TABLE activity_logs ADD COLUMN activity_type VARCHAR(50) AFTER action;
ALTER TABLE activity_logs ADD COLUMN ip_location VARCHAR(100) AFTER ip_address;

-- Create index for activity type
CREATE INDEX IF NOT EXISTS idx_activity_type ON activity_logs(activity_type);
