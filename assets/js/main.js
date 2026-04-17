// Main JavaScript functionality for the booking system

// Toast notification function
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    const bgColor = type === 'success' ? 'bg-green-500' : 
                   type === 'error' ? 'bg-red-500' : 
                   type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500';
    
    toast.className = `fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50 fade-in`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 5000);
}

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], select[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('border-red-500');
            isValid = false;
        } else {
            input.classList.remove('border-red-500');
        }
    });

    return isValid;
}

// Seat selection functionality
function initializeSeatSelection() {
    const seatButtons = document.querySelectorAll('.seat-btn:not([disabled])');
    
    seatButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove selection from other seats
            seatButtons.forEach(b => {
                b.classList.remove('bg-blue-600', 'text-white', 'border-blue-600');
                b.classList.add('bg-white', 'text-gray-700', 'border-gray-300');
            });
            
            // Select this seat
            this.classList.remove('bg-white', 'text-gray-700', 'border-gray-300');
            this.classList.add('bg-blue-600', 'text-white', 'border-blue-600');
            
            // Update hidden input if exists
            const seatInput = document.querySelector('input[name="seat_number"]');
            if (seatInput) {
                seatInput.value = this.dataset.seat;
            }
        });
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Initialize seat selection if on booking page
    if (document.querySelector('.seat-btn')) {
        initializeSeatSelection();
    }
    
    // Form validation on submit
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const formId = this.id;
            if (formId && !validateForm(formId)) {
                e.preventDefault();
                showToast('Please fill in all required fields', 'error');
            }
        });
    });
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});

// Search form validation
function validateSearchForm() {
    const departure = document.getElementById('departure-location');
    const arrival = document.getElementById('arrival-location');
    
    if (departure && arrival && departure.value === arrival.value) {
        showToast('Departure and arrival locations cannot be the same', 'error');
        return false;
    }
    
    return true;
}

// Booking confirmation
function confirmBooking() {
    return confirm('Are you sure you want to confirm this booking?');
}

// Cancel booking confirmation
function confirmCancellation() {
    return confirm('Are you sure you want to cancel this booking? This action cannot be undone.');
}

// Print functionality
function printPage() {
    window.print();
}

// Copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showToast('Copied to clipboard!', 'success');
    }, function(err) {
        showToast('Failed to copy to clipboard', 'error');
    });
}
