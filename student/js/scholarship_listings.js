// Sample scholarship data
        const scholarships = [
            {
                id: 1,
                name: "DOST Science & Technology Scholarship",
                institution: "Department of Science and Technology",
                logo: "https://ui-avatars.com/api/?name=DOST&background=1E3A8A&color=fff",
                types: ["merit", "full"],
                location: "Nationwide",
                coverage: "Full Tuition + ₱7,000/month",
                field: "STEM, Engineering",
                deadline: "2025-11-30",
                slots: 500,
                matchScore: 95,
                isNew: true,
                isVerified: true,
                requirements: "GWA: 85% or higher, Family Income: Below ₱40,000/month"
            },
            {
                id: 2,
                name: "CHED TES (Tertiary Education Subsidy)",
                institution: "Commission on Higher Education",
                logo: "https://ui-avatars.com/api/?name=CHED&background=C5192D&color=fff",
                types: ["need"],
                location: "NCR, All Regions",
                coverage: "₱40,000/year",
                field: "All Fields",
                deadline: "2025-10-15",
                slots: 1000,
                matchScore: 88,
                isNew: false,
                isVerified: true,
                requirements: "Family Income: Below ₱30,000/month"
            },
            {
                id: 3,
                name: "SM Foundation College Scholarship",
                institution: "SM Foundation Inc.",
                logo: "https://ui-avatars.com/api/?name=SM&background=F59E0B&color=fff",
                types: ["need", "partial"],
                location: "NCR, Region III, Region IV-A",
                coverage: "₱30,000/year",
                field: "Business, Education, STEM",
                deadline: "2025-12-20",
                slots: 200,
                matchScore: 82,
                isNew: true,
                isVerified: true,
                requirements: "GWA: 80% or higher, Family Income: Below ₱50,000/month"
            },
            {
                id: 4,
                name: "Jollibee Group Foundation Scholarship",
                institution: "Jollibee Group Foundation",
                logo: "https://ui-avatars.com/api/?name=JGF&background=DC2626&color=fff",
                types: ["need", "full"],
                location: "Nationwide",
                coverage: "Full Tuition + ₱5,000/month",
                field: "All Fields",
                deadline: "2025-11-10",
                slots: 150,
                matchScore: 90,
                isNew: false,
                isVerified: true,
                requirements: "GWA: 85% or higher, Family Income: Below ₱35,000/month"
            },
            {
                id: 5,
                name: "Megaworld Foundation Scholarship",
                institution: "Megaworld Foundation",
                logo: "https://ui-avatars.com/api/?name=MF&background=10B981&color=fff",
                types: ["merit", "partial"],
                location: "NCR, Region III",
                coverage: "₱25,000/year",
                field: "Engineering, Architecture, Business",
                deadline: "2025-12-05",
                slots: 100,
                matchScore: 78,
                isNew: true,
                isVerified: false,
                requirements: "GWA: 88% or higher"
            },
            {
                id: 6,
                name: "Ayala Foundation Scholarship Program",
                institution: "Ayala Foundation",
                logo: "https://ui-avatars.com/api/?name=AF&background=3B82F6&color=fff",
                types: ["need", "full"],
                location: "Nationwide",
                coverage: "Full Tuition + ₱6,000/month",
                field: "All Fields",
                deadline: "2025-10-25",
                slots: 300,
                matchScore: 92,
                isNew: false,
                isVerified: true,
                requirements: "GWA: 83% or higher, Family Income: Below ₱40,000/month"
            }
        ];

        let savedScholarships = [];
        let activeFilters = {
            region: '',
            educationLevel: [],
            type: [],
            coverage: []
        };

        // Initialize page
        function init() {
            renderScholarships(scholarships);
            setupEventListeners();
        }

        // Render scholarship cards
        function renderScholarships(scholarshipsToRender) {
            const grid = document.getElementById('scholarshipsGrid');
            
            if (scholarshipsToRender.length === 0) {
                grid.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-search"></i>
                        <h3>No scholarships found</h3>
                        <p>Try adjusting your filters or search criteria</p>
                        <button onclick="clearAllFilters()">Clear All Filters</button>
                    </div>
                `;
                return;
            }

            grid.innerHTML = scholarshipsToRender.map(scholarship => `
                <div class="scholarship-card" data-id="${scholarship.id}">
                    <div class="card-header">
                        <img src="${scholarship.logo}" alt="${scholarship.institution}" class="institution-logo">
                        <button class="save-btn ${savedScholarships.includes(scholarship.id) ? 'saved' : ''}" 
                                onclick="toggleSave(event, ${scholarship.id})">
                            <i class="fas fa-heart"></i>
                        </button>
                        <div class="card-badges">
                            ${scholarship.isNew ? '<span class="badge new">New</span>' : ''}
                            ${scholarship.isVerified ? '<span class="badge verified">Verified</span>' : ''}
                        </div>
                    </div>
                    <div class="card-body">
                        <h3 class="scholarship-title">${scholarship.name}</h3>
                        <p class="institution-name">${scholarship.institution}</p>
                        
                        <div class="type-badges">
                            ${scholarship.types.map(type => `<span class="type-badge ${type}">${type}</span>`).join('')}
                        </div>
                        
                        <div class="scholarship-details">
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>${scholarship.location}</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-money-bill-wave"></i>
                                <span>${scholarship.coverage}</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-book"></i>
                                <span>${scholarship.field}</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-calendar-alt"></i>
                                <span class="${isDeadlineClose(scholarship.deadline) ? 'deadline-warning' : ''}">
                                    Deadline: ${formatDate(scholarship.deadline)}
                                </span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-users"></i>
                                <span>${scholarship.slots} slots available</span>
                            </div>
                        </div>
                        
                        <div class="match-score">
                            <span class="match-label">Match Score</span>
                            <span class="match-value">${scholarship.matchScore}%</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="view-details-btn" onclick="viewDetails(${scholarship.id})">
                            View Details
                        </button>
                    </div>
                </div>
            `).join('');
        }

        // Format date
        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('en-US', options);
        }

        // Check if deadline is close (within 7 days)
        function isDeadlineClose(deadline) {
            const now = new Date();
            const deadlineDate = new Date(deadline);
            const diffTime = deadlineDate - now;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            return diffDays <= 7 && diffDays > 0;
        }

        // Toggle save scholarship
        function toggleSave(event, scholarshipId) {
            event.stopPropagation();
            const index = savedScholarships.indexOf(scholarshipId);
            
            if (index === -1) {
                savedScholarships.push(scholarshipId);
                showToast('Scholarship saved!');
            } else {
                savedScholarships.splice(index, 1);
                showToast('Scholarship removed from saved');
            }
            
            // Update button state
            const btn = event.currentTarget;
            btn.classList.toggle('saved');
        }

        // View scholarship details
        function viewDetails(scholarshipId) {
            // In a real app, navigate to details page
            showToast('Opening scholarship details...');
            console.log('View details for scholarship:', scholarshipId);
        }

        // Show toast notification
        function showToast(message) {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            
            toastMessage.textContent = message;
            toast.classList.add('show');
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Clear all filters
        function clearAllFilters() {
            // Reset filter objects
            activeFilters = {
                region: '',
                educationLevel: [],
                type: [],
                coverage: []
            };
            
            // Clear UI
            document.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
            document.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
            
            // Hide active filters
            document.getElementById('activeFilters').style.display = 'none';
            
            // Re-render all scholarships
            renderScholarships(scholarships);
            
            showToast('Filters cleared');
        }

        // Setup event listeners
        function setupEventListeners() {
            // Mobile filter button
            document.getElementById('mobileFilterBtn').addEventListener('click', () => {
                document.getElementById('filterModal').classList.add('show');
            });

            // Close modal button
            document.getElementById('closeModalBtn').addEventListener('click', () => {
                document.getElementById('filterModal').classList.remove('show');
            });

            // Apply filters button (desktop)
            document.getElementById('applyFiltersBtn').addEventListener('click', applyFilters);

            // Apply filters button (mobile)
            document.getElementById('applyModalFiltersBtn').addEventListener('click', () => {
                applyFilters();
                document.getElementById('filterModal').classList.remove('show');
            });

            // Clear filters buttons
            document.getElementById('clearFiltersBtn').addEventListener('click', clearAllFilters);
            document.getElementById('clearModalFiltersBtn').addEventListener('click', clearAllFilters);

            // Toast close button
            document.getElementById('toastClose').addEventListener('click', () => {
                document.getElementById('toast').classList.remove('show');
            });

            // Sort select
            document.getElementById('sortSelect').addEventListener('change', (e) => {
                sortScholarships(e.target.value);
            });

            // View toggle buttons
            document.querySelectorAll('.view-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
                    e.currentTarget.classList.add('active');
                    // In a real app, toggle between grid and list view
                });
            });

            // Search functionality
            let searchTimeout;
            document.getElementById('mainSearch').addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    searchScholarships(e.target.value);
                }, 300);
            });
        }

        // Apply filters
        function applyFilters() {
            // Collect filter values
            const region = document.getElementById('regionFilter').value;
            const educationLevels = Array.from(document.querySelectorAll('input[type="checkbox"]:checked'))
                .filter(cb => ['shs', 'college', 'graduate', 'tesda'].includes(cb.value))
                .map(cb => cb.value);
            const types = Array.from(document.querySelectorAll('input[type="checkbox"]:checked'))
                .filter(cb => ['merit', 'need', 'sports', 'arts'].includes(cb.value))
                .map(cb => cb.value);
            const coverages = Array.from(document.querySelectorAll('input[type="checkbox"]:checked'))
                .filter(cb => ['full', 'partial', 'stipend'].includes(cb.value))
                .map(cb => cb.value);

            activeFilters = { region, educationLevel: educationLevels, type: types, coverage: coverages };

            // Filter scholarships
            let filtered = scholarships;

            if (types.length > 0) {
                filtered = filtered.filter(s => s.types.some(t => types.includes(t)));
            }

            // Display active filters
            displayActiveFilters();

            // Re-render scholarships
            renderScholarships(filtered);

            showToast('Filters applied');
        }

        // Display active filters as pills
        function displayActiveFilters() {
            const container = document.getElementById('activeFilters');
            const list = document.getElementById('activeFiltersList');
            
            const filters = [];
            
            if (activeFilters.region) {
                filters.push({ label: `Region: ${activeFilters.region}`, key: 'region', value: activeFilters.region });
            }
            
            activeFilters.educationLevel.forEach(level => {
                filters.push({ label: `Level: ${level}`, key: 'educationLevel', value: level });
            });
            
            activeFilters.type.forEach(type => {
                filters.push({ label: `Type: ${type}`, key: 'type', value: type });
            });
            
            activeFilters.coverage.forEach(coverage => {
                filters.push({ label: `Coverage: ${coverage}`, key: 'coverage', value: coverage });
            });
            
            if (filters.length > 0) {
                container.style.display = 'flex';
                list.innerHTML = filters.map(f => `
                    <div class="filter-pill">
                        ${f.label}
                        <button onclick="removeFilter('${f.key}', '${f.value}')">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `).join('');
            } else {
                container.style.display = 'none';
            }
        }

        // Remove individual filter
        function removeFilter(key, value) {
            if (key === 'region') {
                activeFilters.region = '';
                document.getElementById('regionFilter').selectedIndex = 0;
            } else if (Array.isArray(activeFilters[key])) {
                const index = activeFilters[key].indexOf(value);
                if (index > -1) {
                    activeFilters[key].splice(index, 1);
                }
                // Uncheck the checkbox
                const checkbox = document.querySelector(`input[value="${value}"]`);
                if (checkbox) checkbox.checked = false;
            }
            
            applyFilters();
        }

        // Sort scholarships
        function sortScholarships(sortBy) {
            let sorted = [...scholarships];
            
            switch(sortBy) {
                case 'newest':
                    sorted.sort((a, b) => b.id - a.id);
                    break;
                case 'deadline-close':
                    sorted.sort((a, b) => new Date(a.deadline) - new Date(b.deadline));
                    break;
                case 'deadline-far':
                    sorted.sort((a, b) => new Date(b.deadline) - new Date(a.deadline));
                    break;
                case 'coverage':
                    sorted.sort((a, b) => b.matchScore - a.matchScore);
                    break;
                case 'match':
                    sorted.sort((a, b) => b.matchScore - a.matchScore);
                    break;
                case 'az':
                    sorted.sort((a, b) => a.name.localeCompare(b.name));
                    break;
            }
            
            renderScholarships(sorted);
            showToast(`Sorted by ${sortBy}`);
        }

        // Search scholarships
        function searchScholarships(query) {
            if (!query.trim()) {
                renderScholarships(scholarships);
                return;
            }
            
            const searchTerm = query.toLowerCase();
            const filtered = scholarships.filter(s => 
                s.name.toLowerCase().includes(searchTerm) ||
                s.institution.toLowerCase().includes(searchTerm) ||
                s.field.toLowerCase().includes(searchTerm)
            );
            
            renderScholarships(filtered);
            document.getElementById('resultsCount').textContent = 
                `Showing ${filtered.length} scholarship${filtered.length !== 1 ? 's' : ''}`;
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', init);