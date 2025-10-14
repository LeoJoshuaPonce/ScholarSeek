// Dashboard JavaScript Functionality

// DOM Elements
const searchInput = document.getElementById('searchInput');
const searchSuggestions = document.getElementById('searchSuggestions');


const toast = document.getElementById('toast');

// Sample data for search suggestions
const scholarshipSuggestions = [
    'DOST Scholarship',
    'CHED Merit Scholarship',
    'SM Foundation Scholarship',
    'Ayala Young Leaders Program',
    'Jollibee Group Foundation',
    'PCSO Educational Assistance',
    'UP System Scholarship',
    'Ateneo Scholarship Program'
];

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    initializeEventListeners();
    loadDashboardData();
    startPeriodicUpdates();
});

// Event Listeners
function initializeEventListeners() {
    // Search functionality
    searchInput.addEventListener('input', handleSearch);
    searchInput.addEventListener('focus', showSearchSuggestions);
    searchInput.addEventListener('blur', hideSearchSuggestions);

    

    // User profile dropdown
    const userProfile = document.querySelector('.user-profile');
    const profileDropdown = document.querySelector('.profile-dropdown');

    userProfile.addEventListener('click', function(e) {
        e.stopPropagation();
        profileDropdown.style.display = profileDropdown.style.display === 'block' ? 'none' : 'block';
    });

    // Language toggle
    const langButtons = document.querySelectorAll('.lang-btn');
    langButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            langButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            changeLanguage(this.dataset.lang);
        });
    });

    // Mark all notifications as read
    const markAllReadBtn = document.querySelector('.mark-all-read');
    if (markAllReadBtn) {
        markAllReadBtn.addEventListener('click', markAllNotificationsAsRead);
    }

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        
        if (!e.target.closest('.user-profile')) {
            profileDropdown.style.display = 'none';
        }
    });

    // Complete profile button
    const completeProfileBtn = document.querySelector('.complete-profile-btn');
    if (completeProfileBtn) {
        completeProfileBtn.addEventListener('click', function() {
            navigateTo('profile');
        });
    }

    // Load more scholarships button
    const loadMoreBtn = document.querySelector('.load-more-btn');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', loadMoreScholarships);
    }
}

// Search functionality
function handleSearch(e) {
    const query = e.target.value.toLowerCase();

    if (query.length > 0) {
        const filteredSuggestions = scholarshipSuggestions.filter(scholarship =>
            scholarship.toLowerCase().includes(query)
        );

        displaySearchSuggestions(filteredSuggestions);
    } else {
        hideSearchSuggestions();
    }
}

function displaySearchSuggestions(suggestions) {
    if (suggestions.length === 0) {
        hideSearchSuggestions();
        return;
    }

    const suggestionsHTML = suggestions.map(suggestion =>
        `<div class="suggestion-item" onclick="selectSuggestion('${suggestion}')">${suggestion}</div>`
    ).join('');

    searchSuggestions.innerHTML = suggestionsHTML;
    searchSuggestions.style.display = 'block';
}

function showSearchSuggestions() {
    if (searchInput.value.length > 0) {
        searchSuggestions.style.display = 'block';
    }
}

function hideSearchSuggestions() {
    setTimeout(() => {
        searchSuggestions.style.display = 'none';
    }, 200);
}

function selectSuggestion(suggestion) {
    searchInput.value = suggestion;
    hideSearchSuggestions();
    performSearch(suggestion);
}

function performSearch(query) {
    // Simulate search functionality
    console.log('Searching for:', query);
    showToast(`Searching for "${query}"...`);

    // In a real application, this would redirect to search results
    // window.location.href = `search.html?q=${encodeURIComponent(query)}`;
}



function markAllNotificationsAsRead() {
    const unreadNotifications = document.querySelectorAll('.notification-item.unread');
    unreadNotifications.forEach(notification => {
        notification.classList.remove('unread');
    });

    
    showToast('All notifications marked as read');
}

function markVisibleNotificationsAsRead() {
    const unreadNotifications = document.querySelectorAll('.notification-item.unread');
    unreadNotifications.forEach(notification => {
        notification.classList.remove('unread');
    });


}



// Navigation functions
function navigateTo(page) {
    console.log('Navigating to:', page);

    const routes = {
        'saved-scholarships': 'saved_scholarships.html',
        'applications': 'applications.html',
        'deadlines': 'deadlines.html',
        'recommendations': 'recommendations.html',
        'browse': 'browse_scholarships.html',
        'documents': 'documents.html',
        'profile': 'profile.html',
        'help': 'help.html'
    };

    if (routes[page]) {
        // In a real application, navigate to the page
        showToast(`Navigating to ${page.replace('-', ' ')}...`);
        // window.location.href = routes[page];
    }
}

function viewScholarshipDetails(scholarshipId) {
    console.log('Viewing scholarship details for ID:', scholarshipId);
    showToast('Loading scholarship details...');

    // In a real application, navigate to scholarship details page
    // window.location.href = `scholarship_details.html?id=${scholarshipId}`;
}

// Scholarship actions
function saveScholarship(button) {
    const card = button.closest('.scholarship-card');
    const scholarshipTitle = card.querySelector('.scholarship-title').textContent;
    const heartIcon = button.querySelector('i');

    if (button.classList.contains('saved')) {
        // Unsave scholarship
        button.classList.remove('saved');
        heartIcon.classList.remove('fas');
        heartIcon.classList.add('far');
        showToast(`Removed "${scholarshipTitle}" from saved scholarships`);

        // Update saved count
        updateStatCard('saved', -1);
    } else {
        // Save scholarship
        button.classList.add('saved');
        heartIcon.classList.remove('far');
        heartIcon.classList.add('fas');
        showToast(`Saved "${scholarshipTitle}" to your list!`);

        // Update saved count
        updateStatCard('saved', 1);
    }

    // Simulate API call
    setTimeout(() => {
        console.log('Scholarship save status updated');
    }, 500);
}

function updateStatCard(type, change) {
    const statCards = document.querySelectorAll('.stat-card');
    let targetCard;

    switch (type) {
        case 'saved':
            targetCard = statCards[0];
            break;
        case 'applications':
            targetCard = statCards[1];
            break;
        case 'deadlines':
            targetCard = statCards[2];
            break;
        case 'matches':
            targetCard = statCards[3];
            break;
    }

    if (targetCard) {
        const numberElement = targetCard.querySelector('.stat-number');
        const currentValue = parseInt(numberElement.textContent);
        const newValue = Math.max(0, currentValue + change);
        numberElement.textContent = newValue;

        // Add animation
        targetCard.style.transform = 'scale(1.05)';
        setTimeout(() => {
            targetCard.style.transform = 'scale(1)';
        }, 200);
    }
}

// Language functionality
function changeLanguage(lang) {
    console.log('Changing language to:', lang);

    // In a real application, this would load translations
    const translations = {
        'en': {
            'welcome': 'Welcome back',
            'profile_completion': 'Your profile is 75% complete',
            'complete_profile': 'Complete Profile',
            'saved_scholarships': 'Saved Scholarships',
            'active_applications': 'Active Applications',
            'upcoming_deadlines': 'Upcoming Deadlines',
            'new_matches': 'New Matches'
        },
        'fil': {
            'welcome': 'Maligayang pagbabalik',
            'profile_completion': 'Ang inyong profile ay 75% kumpleto',
            'complete_profile': 'Kumpletuhin ang Profile',
            'saved_scholarships': 'Mga Naka-save na Scholarship',
            'active_applications': 'Mga Aktibong Application',
            'upcoming_deadlines': 'Mga Paparating na Deadline',
            'new_matches': 'Mga Bagong Tugma'
        }
    };

    // Apply translations (simplified example)
    if (translations[lang]) {
        showToast(`Language changed to ${lang === 'en' ? 'English' : 'Filipino'}`);
    }
}

// Load more scholarships
function loadMoreScholarships() {
    const button = document.querySelector('.load-more-btn');
    const originalText = button.textContent;

    button.textContent = 'Loading...';
    button.disabled = true;

    // Simulate loading
    setTimeout(() => {
        button.textContent = originalText;
        button.disabled = false;
        showToast('More scholarships loaded!');

        // In a real application, this would load more scholarship cards
        console.log('Loading more scholarships...');
    }, 2000);
}

// Dashboard data loading
function loadDashboardData() {
    // Simulate loading dashboard data
    console.log('Loading dashboard data...');

    // In a real application, this would make API calls to:
    // - GET /api/student/dashboard
    // - GET /api/student/statistics
    // - GET /api/student/recommended
    // - GET /api/student/deadlines
    // - GET /api/student/notifications

    // Update UI with loaded data
    updateDashboardStats();
    updateDeadlineCountdowns();
}

function updateDashboardStats() {
    // Simulate updating statistics
    const stats = {
        saved: 10,
        applications: 3,
        deadlines: 5,
        matches: 8
    };

    console.log('Dashboard stats updated:', stats);
}

function updateDeadlineCountdowns() {
    const deadlineItems = document.querySelectorAll('.deadline-item');

    deadlineItems.forEach(item => {
        const daysElement = item.querySelector('.days-remaining');
        if (daysElement) {
            // In a real application, calculate actual days remaining
            const currentDays = parseInt(daysElement.textContent);

            // Update styling based on urgency
            if (currentDays <= 3) {
                daysElement.classList.add('critical');
                item.classList.add('critical');
            } else if (currentDays <= 7) {
                daysElement.classList.add('warning');
                item.classList.add('warning');
            }
        }
    });
}

// Periodic updates
function startPeriodicUpdates() {
    // Update deadline countdowns every hour
    setInterval(updateDeadlineCountdowns, 3600000);

    // Check for new notifications every 5 minutes
    setInterval(checkForNewNotifications, 300000);

    // Update dashboard stats every 10 minutes
    setInterval(loadDashboardData, 600000);
}

function checkForNewNotifications() {
    // Simulate checking for new notifications
    console.log('Checking for new notifications...');

    // In a real application, this would make an API call
    // If new notifications are found, update the UI
}

// Toast notification system
function showToast(message, type = 'success') {
    const toastMessage = document.querySelector('.toast-message');
    const toastIcon = document.querySelector('.toast-content i');

    toastMessage.textContent = message;

    // Update icon based on type
    toastIcon.className = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';

    toast.classList.add('show');

    // Auto-hide after 3 seconds
    setTimeout(() => {
        closeToast();
    }, 3000);
}

function closeToast() {
    toast.classList.remove('show');
}

// Utility functions
function formatDate(date) {
    return new Intl.DateTimeFormat('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    }).format(date);
}

function calculateDaysRemaining(deadline) {
    const today = new Date();
    const deadlineDate = new Date(deadline);
    const timeDiff = deadlineDate.getTime() - today.getTime();
    const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24));
    return Math.max(0, daysDiff);
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP'
    }).format(amount);
}

// Error handling
window.addEventListener('error', function(e) {
    console.error('Dashboard error:', e.error);
    showToast('An error occurred. Please refresh the page.', 'error');
});

// Handle offline/online status
window.addEventListener('online', function() {
    showToast('Connection restored');
    loadDashboardData();
});

window.addEventListener('offline', function() {
    showToast('You are offline. Some features may not work.', 'warning');
});

// Performance monitoring
function measurePerformance() {
    if ('performance' in window) {
        window.addEventListener('load', function() {
            setTimeout(function() {
                const perfData = performance.getEntriesByType('navigation')[0];
                console.log('Dashboard load time:', perfData.loadEventEnd - perfData.loadEventStart, 'ms');
            }, 0);
        });
    }
}

measurePerformance();

// Export functions for testing (if needed)
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        navigateTo,
        saveScholarship,
        showToast,
        
        calculateDaysRemaining,
        formatCurrency
    };
}