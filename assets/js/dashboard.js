// Real-time clock update
function updateClock() {
    const clockElement = document.getElementById('liveClock');
    if(clockElement) {
        const now = new Date();
        const timeString = now.toLocaleTimeString();
        const dateString = now.toLocaleDateString();
        clockElement.innerHTML = `${dateString} | ${timeString}`;
    }
}

setInterval(updateClock, 1000);
updateClock();

// Task progress update with AJAX
function updateTaskProgress(taskId, progress) {
    fetch('ajax/update_progress.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            task_id: taskId,
            progress: progress
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showNotification('Progress updated successfully', 'success');
        }
    })
    .catch(error => console.error('Error:', error));
}

// Notification system
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert ${type}`;
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '9999';
    notification.style.minWidth = '300px';
    notification.innerHTML = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => notification.remove(), 300);
    }, 5000);
}

// Export report function
function exportReport(type, startDate, endDate) {
    window.location.href = `reports.php?export=csv&report_type=${type}&start_date=${startDate}&end_date=${endDate}`;
}

// Chart initialization for dashboard
function initCharts() {
    const ctx = document.getElementById('attendanceChart');
    if(ctx) {
        // Chart configuration would go here
        console.log('Chart initialized');
    }
}

// Initialize charts on page load
document.addEventListener('DOMContentLoaded', initCharts);