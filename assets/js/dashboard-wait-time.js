// Real-time wait time tracking
let waitTimeInterval;

// Format elapsed time since ticket creation
function formatWaitTime(createdAt) {
    const now = new Date();
    const created = new Date(createdAt);
    const diffInSeconds = Math.floor((now - created) / 1000);
    
    if (diffInSeconds < 60) {
        return `${diffInSeconds} sec${diffInSeconds !== 1 ? 's' : ''}`;
    } else if (diffInSeconds < 3600) {
        const minutes = Math.floor(diffInSeconds / 60);
        const seconds = diffInSeconds % 60;
        return `${minutes}m ${seconds}s`;
    } else {
        const hours = Math.floor(diffInSeconds / 3600);
        const minutes = Math.floor((diffInSeconds % 3600) / 60);
        return `${hours}h ${minutes}m`;
    }
}

// Update wait times for all tickets. Skip cancelled tickets.
function updateWaitTimes() {
    document.querySelectorAll('[data-created]').forEach(element => {
        const createdAt = element.getAttribute('data-created');
        const status = element.getAttribute('data-status') || '';
        if (!createdAt) return;

        if (status === 'cancelled') {
            element.innerHTML = `<span class="text-muted">Cancelled</span>`;
            return;
        }

        element.innerHTML = `<span class="text-danger">${formatWaitTime(createdAt)}</span>`;
    });
}

// Modified updateQueueTable to include real-time wait times
const originalUpdateQueueTable = window.updateQueueTable || function(){};
window.updateQueueTable = function(queue) {
    const tbody = document.getElementById('queueTable');
    
    if (!Array.isArray(queue) || queue.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">No patients in queue</td></tr>';
        return;
    }
    
    tbody.innerHTML = queue.map(ticket => {
        const statusClass = getStatusClass(ticket.status);
        const patientName = ticket.first_name && ticket.last_name ? 
            `${ticket.first_name} ${ticket.last_name}` : 'N/A';
        
        return `
            <tr>
                <td><span class="badge bg-primary">${ticket.ticket_no}</span></td>
                <td>${patientName}</td>
                <td>${ticket.service_type}</td>
                <td><span class="badge ${statusClass}">${ticket.status}</span></td>
                <td data-created="${ticket.created_at}" data-status="${ticket.status}">
                    <span class="text-danger">${ticket.status === 'cancelled' ? 'Cancelled' : 'Calculating...'}</span>
                </td>
                <td>${new Date(ticket.created_at).toLocaleTimeString()}</td>
                <td>
                    ${getActionButtons(ticket)}
                </td>
            </tr>
        `;
    }).join('');
    
    // Update wait times immediately
    updateWaitTimes();
};

// Initialize real-time updates
document.addEventListener('DOMContentLoaded', function() {
    // Start real-time wait time updates
    updateWaitTimes();
    waitTimeInterval = setInterval(updateWaitTimes, 1000);
    
    // Clean up interval when page is unloaded
    window.addEventListener('beforeunload', function() {
        if (waitTimeInterval) {
            clearInterval(waitTimeInterval);
        }
    });
});