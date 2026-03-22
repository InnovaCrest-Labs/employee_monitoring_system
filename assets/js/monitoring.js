/**
 * Employee Monitoring System - Screenshot & Activity Tracking
 * This module handles periodic screenshots and activity logging
 */

class EmployeeMonitoring {
    constructor(config = {}) {
        this.screenshotInterval = config.screenshotInterval || 30 * 60 * 1000; // 30 minutes
        this.enableScreenshots = config.enableScreenshots !== false;
        this.apiEndpoint = config.apiEndpoint || '../api/monitoring.php';
        this.isMonitoring = false;
        this.lastActivityTime = Date.now();
        
        this.init();
    }
    
    init() {
        console.log('Employee Monitoring System initialized');
        
        // Start monitoring if screenshots enabled
        if (this.enableScreenshots) {
            this.startMonitoring();
        }
        
        // Track user activity
        this.setupActivityTracking();
    }
    
    startMonitoring() {
        if (this.isMonitoring) return;
        
        this.isMonitoring = true;
        console.log('Monitoring started. Screenshot interval: ' + (this.screenshotInterval / 60000) + ' minutes');
        
        // First screenshot immediately
        this.captureAndUploadScreenshot();
        
        // Then at intervals
        setInterval(() => {
            this.captureAndUploadScreenshot();
        }, this.screenshotInterval);
    }
    
    async captureAndUploadScreenshot() {
        try {
            // Check if html2canvas is available
            if (typeof html2canvas === 'undefined') {
                console.log('html2canvas not available. Skipping screenshot.');
                return;
            }
            
            const canvas = await html2canvas(document.body, {
                allowTaint: true,
                useCORS: true,
                backgroundColor: '#ffffff'
            });
            
            const imageData = canvas.toDataURL('image/png');
            
            await this.uploadScreenshot(imageData);
        } catch (error) {
            console.error('Screenshot capture error:', error);
        }
    }
    
    async uploadScreenshot(imageData) {
        try {
            const response = await fetch(this.apiEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'upload_screenshot',
                    screenshot: imageData,
                    screenshot_time: new Date().toISOString()
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                console.log('Screenshot uploaded successfully');
                this.logActivity('Screenshot', 'Periodic screenshot captured');
            } else {
                console.error('Screenshot upload failed:', result.message);
            }
        } catch (error) {
            console.error('Screenshot upload error:', error);
        }
    }
    
    setupActivityTracking() {
        // Track mouse movements
        document.addEventListener('mousemove', () => {
            this.lastActivityTime = Date.now();
        });
        
        // Track keyboard input
        document.addEventListener('keypress', () => {
            this.lastActivityTime = Date.now();
        });
        
        // Track clicks
        document.addEventListener('click', () => {
            this.lastActivityTime = Date.now();
        });
        
        // Track page visibility
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.logActivity('Page Hidden', 'User switched to another tab/window');
            } else {
                this.logActivity('Page Visible', 'User returned to application');
            }
        });
    }
    
    async logActivity(type, details = '') {
        try {
            const response = await fetch(this.apiEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'log_activity',
                    activity_type: type,
                    details: details
                })
            });
            
            const result = await response.json();
            return result.success;
        } catch (error) {
            console.error('Activity logging error:', error);
            return false;
        }
    }
    
    stopMonitoring() {
        this.isMonitoring = false;
        console.log('Monitoring stopped');
    }
    
    getLastActivityTime() {
        return new Date(this.lastActivityTime).toLocaleTimeString();
    }
    
    isUserActive() {
        const inactiveMs = Date.now() - this.lastActivityTime;
        return inactiveMs < 5 * 60 * 1000; // 5 minutes
    }
}

// Initialize monitoring on page load
document.addEventListener('DOMContentLoaded', () => {
    // Check if monitoring endpoint exists and initialize
    const monitoringConfig = window.monitoringConfig || {
        screenshotInterval: 30 * 60 * 1000, // 30 minutes default
        enableScreenshots: false // Disabled by default, enable from admin settings
    };
    
    window.monitoring = new EmployeeMonitoring(monitoringConfig);
});
