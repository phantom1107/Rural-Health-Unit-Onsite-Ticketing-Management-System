// RHU Nagcarlan Application JavaScript

// Global variables
let refreshInterval = null;
let currentUser = null;

// Initialize application
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    // Check authentication status
    checkAuthStatus();
    
    // Initialize tooltips
    initializeTooltips();
    
    // Initialize auto-refresh for queue pages
    if (window.location.pathname.includes('queue-status') || window.location.pathname.includes('dashboard')) {
        startAutoRefresh();
    }
    
    // Initialize form handlers
    initializeFormHandlers();
}

function checkAuthStatus() {
    fetch('/RHU%20SYSTEM/public/api/auth.php?action=check')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.authenticated) {
                currentUser = data.user;
                updateUserInterface();
            }
        })
        .catch(error => {
            console.error('Auth check failed:', error);
        });
}

function updateUserInterface() {
    // Update user-specific elements
    const userElements = document.querySelectorAll('[data-user-name]');
    userElements.forEach(element => {
        element.textContent = currentUser.name;
    });
    
    const userRoleElements = document.querySelectorAll('[data-user-role]');
    userRoleElements.forEach(element => {
        element.textContent = currentUser.role;
    });
}

function initializeTooltips() {
    // Initialize Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

function startAutoRefresh() {
    // Auto-refresh every 10 seconds for queue-related pages
    refreshInterval = setInterval(function() {
        if (typeof updateQueueStatus === 'function') {
            updateQueueStatus();
        }
    }, 10000);
}

function stopAutoRefresh() {
    if (refreshInterval) {
        clearInterval(refreshInterval);
        refreshInterval = null;
    }
}

function initializeFormHandlers() {
    // Handle form submissions with AJAX
    const forms = document.querySelectorAll('form[data-ajax]');
    forms.forEach(form => {
        form.addEventListener('submit', handleAjaxForm);
    });
}

function handleAjaxForm(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    const action = form.getAttribute('data-action');
    const method = form.getAttribute('data-method') || 'POST';
    
    fetch(action, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            if (form.hasAttribute('data-redirect')) {
                window.location.href = form.getAttribute('data-redirect');
            }
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        showNotification('An error occurred: ' + error.message, 'error');
    });
}

// Utility functions
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

function formatDateTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function formatTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit'
    });
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

function getStatusBadgeClass(status) {
    const statusClasses = {
        'waiting': 'bg-warning',
        'called': 'bg-info',
        'serving': 'bg-success',
        'served': 'bg-secondary',
        'cancelled': 'bg-danger',
        'no-show': 'bg-dark'
    };
    return statusClasses[status] || 'bg-light text-dark';
}

function getStatusText(status) {
    const statusTexts = {
        'waiting': 'Waiting',
        'called': 'Called',
        'serving': 'Serving',
        'served': 'Served',
        'cancelled': 'Cancelled',
        'no-show': 'No Show'
    };
    return statusTexts[status] || status;
}

function getServiceTypeText(serviceType) {
    const serviceTexts = {
        'general': 'General Consultation',
        'prenatal': 'Prenatal Care',
        'vaccination': 'Vaccination',
        'dental': 'Dental',
        'emergency': 'Emergency'
    };
    return serviceTexts[serviceType] || serviceType;
}

function getPriorityText(priority) {
    const priorityTexts = {
        1: 'Normal',
        2: 'Senior Citizen',
        3: 'PWD',
        4: 'Emergency'
    };
    return priorityTexts[priority] || 'Normal';
}

function getPriorityBadgeClass(priority) {
    const priorityClasses = {
        1: 'bg-light text-dark',
        2: 'bg-info',
        3: 'bg-warning',
        4: 'bg-danger'
    };
    return priorityClasses[priority] || 'bg-light text-dark';
}

// API Helper functions
async function apiCall(endpoint, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
        }
    };
    
    if (data) {
        options.body = JSON.stringify(data);
    }
    
    try {
        const response = await fetch(endpoint, options);
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('API call failed:', error);
        throw error;
    }
}

// Queue management functions
function callNextPatient() {
    apiCall('/RHU%20SYSTEM/public/api/queue.php?action=call', 'POST', {})
        .then(result => {
            if (result.success) {
                showNotification('Next patient called', 'success');
                if (typeof updateQueueStatus === 'function') {
                    updateQueueStatus();
                }
            } else {
                showNotification('Failed to call patient: ' + result.message, 'error');
            }
        })
        .catch(error => {
            showNotification('Error calling patient: ' + error.message, 'error');
        });
}

function markPatientServed(ticketId) {
    apiCall('/RHU%20SYSTEM/public/api/queue.php?action=serve', 'POST', { ticket_id: ticketId })
        .then(result => {
            if (result.success) {
                showNotification('Patient marked as served', 'success');
                if (typeof updateQueueStatus === 'function') {
                    updateQueueStatus();
                }
            } else {
                showNotification('Failed to mark as served: ' + result.message, 'error');
            }
        })
        .catch(error => {
            showNotification('Error marking as served: ' + error.message, 'error');
        });
}

function requeuePatient(ticketId) {
    apiCall('/RHU%20SYSTEM/public/api/queue.php?action=requeue', 'POST', { ticket_id: ticketId })
        .then(result => {
            if (result.success) {
                showNotification('Patient requeued', 'success');
                if (typeof updateQueueStatus === 'function') {
                    updateQueueStatus();
                }
            } else {
                showNotification('Failed to requeue patient: ' + result.message, 'error');
            }
        })
        .catch(error => {
            showNotification('Error requeuing patient: ' + error.message, 'error');
        });
}

function cancelTicket(ticketId) {
    if (confirm('Are you sure you want to cancel this ticket?')) {
        apiCall('/RHU%20SYSTEM/public/api/queue.php?action=cancel', 'POST', { ticket_id: ticketId })
            .then(result => {
                if (result.success) {
                    showNotification('Ticket cancelled', 'success');
                    if (typeof updateQueueStatus === 'function') {
                        updateQueueStatus();
                    }
                } else {
                    showNotification('Failed to cancel ticket: ' + result.message, 'error');
                }
            })
            .catch(error => {
                showNotification('Error cancelling ticket: ' + error.message, 'error');
            });
    }
}

// Search functions
function searchQueue(query) {
    if (!query.trim()) return;
    
    apiCall(`/RHU%20SYSTEM/public/api/queue.php?action=search&q=${encodeURIComponent(query)}`)
        .then(result => {
            if (result.success) {
                displaySearchResults(result.results);
            } else {
                showNotification('Search failed: ' + result.message, 'error');
            }
        })
        .catch(error => {
            showNotification('Search error: ' + error.message, 'error');
        });
}

function displaySearchResults(results) {
    const container = document.getElementById('searchResults');
    if (!container) return;
    
    if (results.length === 0) {
        container.innerHTML = '<p class="text-muted">No results found</p>';
        return;
    }
    
    container.innerHTML = results.map(ticket => `
        <div class="card mb-2">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <h6 class="mb-1">${ticket.ticket_no}</h6>
                        <small class="text-muted">${formatDateTime(ticket.created_at)}</small>
                    </div>
                    <div class="col-md-3">
                        <strong>${ticket.first_name} ${ticket.last_name}</strong><br>
                        <small class="text-muted">${ticket.phone}</small>
                    </div>
                    <div class="col-md-3">
                        <span class="badge ${getStatusBadgeClass(ticket.status)}">${getStatusText(ticket.status)}</span><br>
                        <small class="text-muted">${getServiceTypeText(ticket.service_type)}</small>
                    </div>
                    <div class="col-md-3">
                        <div class="btn-group btn-group-sm">
                            ${getTicketActionButtons(ticket)}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

function getTicketActionButtons(ticket) {
    let buttons = '';
    
    if (ticket.status === 'waiting') {
        buttons += `<button class="btn btn-sm btn-outline-primary" onclick="callTicket(${ticket.id})">Call</button>`;
    } else if (ticket.status === 'called') {
        buttons += `<button class="btn btn-sm btn-outline-success" onclick="markPatientServed(${ticket.id})">Serve</button>`;
        buttons += `<button class="btn btn-sm btn-outline-warning" onclick="requeuePatient(${ticket.id})">Requeue</button>`;
    } else if (ticket.status === 'serving') {
        buttons += `<button class="btn btn-sm btn-outline-success" onclick="markPatientServed(${ticket.id})">Complete</button>`;
    }
    
    if (ticket.status !== 'served' && ticket.status !== 'cancelled') {
        buttons += `<button class="btn btn-sm btn-outline-danger" onclick="cancelTicket(${ticket.id})">Cancel</button>`;
    }
    
    return buttons;
}

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    stopAutoRefresh();
});

// Export functions for global use
window.RHUApp = {
    showNotification,
    formatDateTime,
    formatTime,
    formatDate,
    getStatusBadgeClass,
    getStatusText,
    getServiceTypeText,
    getPriorityText,
    getPriorityBadgeClass,
    apiCall,
    callNextPatient,
    markPatientServed,
    requeuePatient,
    cancelTicket,
    searchQueue,
    displaySearchResults
};
