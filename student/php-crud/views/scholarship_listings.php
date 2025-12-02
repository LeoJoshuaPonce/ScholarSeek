<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Browse Scholarships - Scholarship Portal</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="../student/js/scholarship_listings.js" defer></script>
    <style>
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(120%) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        @keyframes heartbeat {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.15);
            }
        }

        .animate-slide-in {
            animation: slideIn 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .animate-heartbeat {
            animation: heartbeat 0.3s ease;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-blue-50 to-blue-100">
        <!-- Header -->
        <header class="bg-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo -->
                    <a href="../views/student_dashboard.html"
                        class="flex items-center space-x-2 text-primary-600 hover:text-primary-700 transition-colors">
                        <i class="fas fa-graduation-cap text-2xl"></i>
                        <span
                            class="text-xl font-bold hidden sm:block">ScholarSeek</span>
                    </a>

                    <!-- Search Bar (Desktop) -->
                    <div class="hidden md:flex flex-1 max-w-2xl mx-8">
                        <div class="relative w-full">
                            <i
                                class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input
                                type="text"
                                id="mainSearch"
                                placeholder="Search scholarships..."
                                class="w-full pl-12 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                        </div>
                    </div>

                    <!-- User Profile -->
                    <div class="flex items-center space-x-3">
                        <img
                            src="../views/images/366961282_341056368247970_2926471306171078828_n.jpg"
                            alt="Profile"
                            class="w-10 h-10 rounded-full object-cover ring-2 ring-primary-100">
                        <span
                            class="hidden lg:block font-semibold text-gray-700">LEO
                            PONCE</span>
                    </div>
                </div>

                <!-- Mobile Search -->
                <div class="md:hidden pb-3">
                    <div class="relative">
                        <i
                            class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input
                            type="text"
                            placeholder="Search scholarships..."
                            class="w-full pl-12 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                </div>
            </div>
        </header>
    <!-- Page Header -->
    <section class="relative overflow-hidden py-8 sm:py-12 bg-gradient-to-r from-red-600 via-red-500 to-orange-400">
        <div class="absolute top-[-50%] right-[-10%] w-96 h-96 bg-gradient-radial from-white/10 to-transparent rounded-full"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <h1 class="text-2xl sm:text-4xl font-black mb-2 sm:mb-3 text-white drop-shadow-lg tracking-tight">Browse Scholarships</h1>
            <p class="text-base sm:text-lg font-medium text-white/95">Discover opportunities for your education journey</p>
            <div class="mt-3 sm:mt-4 text-xs sm:text-sm text-white/90 inline-flex items-center gap-2 bg-white/15 px-3 sm:px-4 py-1.5 sm:py-2 rounded-full backdrop-blur-sm">
                <i class="fas fa-info-circle text-orange-300"></i>
                <span id="resultsCount">Showing 150 scholarships</span>
            </div>
        </div>
    </section>

    <!-- Mobile Filter Button -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <button class="md:hidden w-full px-4 sm:px-6 py-3 sm:py-4 bg-gradient-to-r from-red-600 to-red-500 text-white border-none rounded-lg font-black text-sm sm:text-base cursor-pointer mb-4 shadow-md flex items-center justify-center gap-2 uppercase tracking-wider transition-all hover:translate-y-[-2px] hover:shadow-lg" id="mobileFilterBtn">
            <i class="fas fa-filter"></i> Filters & Sort
        </button>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-4 lg:gap-8 mb-8 mt-4 lg:mt-6">
            <!-- Filters Sidebar (Desktop) -->
            <aside class="w-full lg:w-80 lg:flex-shrink-0 hidden lg:block" id="filtersSidebar">
                <div class="bg-white rounded-2xl p-6 shadow-sm border-2 border-gray-200 mb-4 transition-all hover:shadow-md hover:border-red-600">
                    <div class="flex justify-between items-center mb-5 pb-4 border-b-2 border-gray-200">
                        <h3 class="text-lg font-black text-gray-800 flex items-center gap-2">
                            <i class="fas fa-filter text-red-600 text-xl"></i> Filters
                        </h3>
                        <button class="bg-none border-none text-gray-500 text-sm cursor-pointer font-bold px-3 py-1.5 rounded-lg transition-all hover:bg-gray-100 hover:text-red-600" id="clearFiltersBtn">
                            Clear All
                        </button>
                    </div>

                    <!-- Region Filter -->
                    <div class="mb-6">
                        <label class="font-black text-sm text-gray-800 mb-3.5 block uppercase tracking-wider">Region/Location</label>
                        <select class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg text-sm cursor-pointer bg-white transition-all font-medium text-gray-800 focus:outline-none focus:border-red-600 focus:ring-3 focus:ring-red-100" id="regionFilter">
                            <option value="">All Regions</option>
                            <option value="ncr">NCR</option>
                            <option value="region1">Region I - Ilocos</option>
                            <option value="region2">Region II - Cagayan Valley</option>
                            <option value="region3">Region III - Central Luzon</option>
                            <option value="region4a">Region IV-A - CALABARZON</option>
                            <option value="region4b">Region IV-B - MIMAROPA</option>
                            <option value="region5">Region V - Bicol</option>
                            <option value="region6">Region VI - Western Visayas</option>
                            <option value="region7">Region VII - Central Visayas</option>
                            <option value="region8">Region VIII - Eastern Visayas</option>
                            <option value="region9">Region IX - Zamboanga Peninsula</option>
                            <option value="region10">Region X - Northern Mindanao</option>
                            <option value="region11">Region XI - Davao</option>
                            <option value="region12">Region XII - SOCCSKSARGEN</option>
                            <option value="region13">Region XIII - Caraga</option>
                            <option value="barmm">BARMM</option>
                            <option value="car">CAR</option>
                        </select>
                    </div>

                    <!-- Educational Level Filter -->
                    <div class="mb-6">
                        <label class="font-black text-sm text-gray-800 mb-3.5 block uppercase tracking-wider">Educational Level</label>
                        <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                            <input type="checkbox" id="shs" value="shs" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                            <label for="shs" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Senior High School</label>
                            <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(25)</span>
                        </div>
                        <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                            <input type="checkbox" id="college" value="college" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                            <label for="college" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Undergraduate/College</label>
                            <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(89)</span>
                        </div>
                        <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                            <input type="checkbox" id="graduate" value="graduate" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                            <label for="graduate" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Graduate School</label>
                            <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(18)</span>
                        </div>
                        <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                            <input type="checkbox" id="tesda" value="tesda" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                            <label for="tesda" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Technical-Vocational</label>
                            <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(18)</span>
                        </div>
                    </div>

                    <!-- Scholarship Type Filter -->
                    <div class="mb-6">
                        <label class="font-black text-sm text-gray-800 mb-3.5 block uppercase tracking-wider">Scholarship Type</label>
                        <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                            <input type="checkbox" id="merit" value="merit" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                            <label for="merit" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Merit-based</label>
                            <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(45)</span>
                        </div>
                        <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                            <input type="checkbox" id="need" value="need" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                            <label for="need" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Need-based</label>
                            <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(67)</span>
                        </div>
                        <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                            <input type="checkbox" id="sports" value="sports" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                            <label for="sports" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Sports</label>
                            <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(12)</span>
                        </div>
                        <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                            <input type="checkbox" id="arts" value="arts" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                            <label for="arts" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Arts & Culture</label>
                            <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(8)</span>
                        </div>
                    </div>

                    <!-- Coverage Filter -->
                    <div class="mb-6">
                        <label class="font-black text-sm text-gray-800 mb-3.5 block uppercase tracking-wider">Coverage</label>
                        <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                            <input type="checkbox" id="full" value="full" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                            <label for="full" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Full Scholarship</label>
                            <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(42)</span>
                        </div>
                        <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                            <input type="checkbox" id="partial" value="partial" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                            <label for="partial" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Partial Scholarship</label>
                            <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(78)</span>
                        </div>
                        <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                            <input type="checkbox" id="stipend" value="stipend" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                            <label for="stipend" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">With Allowance/Stipend</label>
                            <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(30)</span>
                        </div>
                    </div>

                    <button class="w-full px-4 py-4 bg-gradient-to-r from-red-600 to-red-500 text-white border-none rounded-lg font-black text-sm cursor-pointer transition-all shadow-sm mt-4 uppercase tracking-wider hover:translate-y-[-2px] hover:shadow-lg active:translate-y-0" id="applyFiltersBtn">
                        Apply Filters
                    </button>
                </div>
            </aside>

            <!-- Main Content Area -->
            <main class="flex-1 min-w-0">
                <!-- Sort Bar -->
                <div class="flex justify-between items-center mb-6 gap-4 bg-white px-5 py-4 rounded-2xl shadow-sm border-2 border-gray-200">
                    <div class="flex gap-1 bg-gray-100 p-1 rounded-lg">
                        <button class="w-11 h-11 border-none bg-transparent rounded-lg cursor-pointer flex items-center justify-center text-lg text-gray-600 transition-all hover:text-red-600 hover:bg-white active" data-view="grid" title="Grid View">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="w-11 h-11 border-none bg-transparent rounded-lg cursor-pointer flex items-center justify-center text-lg text-gray-600 transition-all hover:text-red-600 hover:bg-white" data-view="list" title="List View">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>

                    <select class="px-4 py-3 border-2 border-gray-200 rounded-lg text-sm cursor-pointer bg-white min-w-56 font-semibold text-gray-800 transition-all focus:outline-none focus:border-red-600 focus:ring-3 focus:ring-red-100" id="sortSelect">
                        <option value="newest">Newest First</option>
                        <option value="deadline-close">Deadline (Closest First)</option>
                        <option value="deadline-far">Deadline (Furthest First)</option>
                        <option value="coverage">Coverage (Highest First)</option>
                        <option value="match">Best Match</option>
                        <option value="az">A-Z (Alphabetical)</option>
                    </select>
                </div>

                <!-- Active Filters -->
                <div class="flex flex-wrap gap-3 mb-6 items-center bg-white px-5 py-4 rounded-2xl shadow-sm border-2 border-gray-200 hidden" id="activeFilters">
                    <span class="font-black text-sm text-gray-600 uppercase tracking-wider">Active Filters:</span>
                    <div id="activeFiltersList"></div>
                </div>

                <!-- Scholarships Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 mb-8" id="scholarshipsGrid">
                    <!-- Scholarship cards will be dynamically inserted here -->
                     
                </div>

                <!-- Pagination -->
                <div class="flex justify-center items-center gap-2 mt-8 p-4 bg-white rounded-2xl shadow-sm border-2 border-gray-200" id="pagination">
                    <button class="min-w-11 h-11 px-3 border-2 border-gray-200 bg-white rounded-lg cursor-pointer font-black text-gray-600 transition-all hover:bg-gray-100 hover:border-red-600 hover:text-red-600 hover:translate-y-[-2px] disabled:opacity-40 disabled:cursor-not-allowed" id="prevBtn" disabled>
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="min-w-11 h-11 px-3 border-2 border-gray-200 bg-white rounded-lg cursor-pointer font-black text-gray-600 transition-all hover:bg-gray-100 hover:border-red-600 hover:text-red-600 hover:translate-y-[-2px] active">1</button>
                    <button class="min-w-11 h-11 px-3 border-2 border-gray-200 bg-white rounded-lg cursor-pointer font-black text-gray-600 transition-all hover:bg-gray-100 hover:border-red-600 hover:text-red-600 hover:translate-y-[-2px]">2</button>
                    <button class="min-w-11 h-11 px-3 border-2 border-gray-200 bg-white rounded-lg cursor-pointer font-black text-gray-600 transition-all hover:bg-gray-100 hover:border-red-600 hover:text-red-600 hover:translate-y-[-2px]">3</button>
                    <button class="min-w-11 h-11 px-3 border-2 border-gray-200 bg-white rounded-lg cursor-pointer font-black text-gray-600 transition-all hover:bg-gray-100 hover:border-red-600 hover:text-red-600 hover:translate-y-[-2px]">4</button>
                    <button class="min-w-11 h-11 px-3 border-2 border-gray-200 bg-white rounded-lg cursor-pointer font-black text-gray-600 transition-all hover:bg-gray-100 hover:border-red-600 hover:text-red-600 hover:translate-y-[-2px]">5</button>
                    <button class="min-w-11 h-11 px-3 border-2 border-gray-200 bg-white rounded-lg cursor-pointer font-black text-gray-600 transition-all hover:bg-gray-100 hover:border-red-600 hover:text-red-600 hover:translate-y-[-2px]" id="nextBtn">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile Filter Modal -->
    <div class="hidden fixed inset-0 bg-black/60 z-50 backdrop-blur-sm" id="filterModal">
        <div class="bg-white w-full h-screen flex flex-col overflow-hidden">
            <div class="flex justify-between items-center px-6 py-5 border-b-2 border-gray-200 bg-white flex-shrink-0">
                <h2 class="text-2xl text-gray-800 font-black flex items-center gap-2">
                    <i class="fas fa-filter"></i> Filters
                </h2>
                <button class="bg-none border-none text-lg cursor-pointer text-gray-600 w-11 h-11 flex items-center justify-center rounded-lg transition-all flex-shrink-0 hover:bg-gray-100 hover:text-red-600" id="closeModalBtn">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Scrollable Body with ALL filter groups -->
            <div class="flex-1 overflow-y-auto px-6 py-6 pb-24" class="filter-modal-body">
                <!-- Region Filter -->
                <div class="mb-6">
                    <label class="font-black text-sm text-gray-800 mb-3.5 block uppercase tracking-wider">Region/Location</label>
                    <select class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg text-sm cursor-pointer bg-white transition-all font-medium text-gray-800 focus:outline-none focus:border-red-600 focus:ring-3 focus:ring-red-100" id="regionFilterMobile">
                        <option value="">All Regions</option>
                        <option value="ncr">NCR</option>
                        <option value="region1">Region I - Ilocos</option>
                        <option value="region2">Region II - Cagayan Valley</option>
                        <option value="region3">Region III - Central Luzon</option>
                        <option value="region4a">Region IV-A - CALABARZON</option>
                        <option value="region4b">Region IV-B - MIMAROPA</option>
                        <option value="region5">Region V - Bicol</option>
                        <option value="region6">Region VI - Western Visayas</option>
                        <option value="region7">Region VII - Central Visayas</option>
                        <option value="region8">Region VIII - Eastern Visayas</option>
                        <option value="region9">Region IX - Zamboanga Peninsula</option>
                        <option value="region10">Region X - Northern Mindanao</option>
                        <option value="region11">Region XI - Davao</option>
                        <option value="region12">Region XII - SOCCSKSARGEN</option>
                        <option value="region13">Region XIII - Caraga</option>
                        <option value="barmm">BARMM</option>
                        <option value="car">CAR</option>
                    </select>
                </div>

                <!-- Educational Level Filter -->
                <div class="mb-6">
                    <label class="font-black text-sm text-gray-800 mb-3.5 block uppercase tracking-wider">Educational Level</label>
                    <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                        <input type="checkbox" id="shsMobile" value="shs" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                        <label for="shsMobile" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Senior High School</label>
                        <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(25)</span>
                    </div>
                    <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                        <input type="checkbox" id="collegeMobile" value="college" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                        <label for="collegeMobile" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Undergraduate/College</label>
                        <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(89)</span>
                    </div>
                    <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                        <input type="checkbox" id="graduateMobile" value="graduate" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                        <label for="graduateMobile" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Graduate School</label>
                        <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(18)</span>
                    </div>
                    <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                        <input type="checkbox" id="tesdaMobile" value="tesda" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                        <label for="tesdaMobile" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Technical-Vocational</label>
                        <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(18)</span>
                    </div>
                </div>

                <!-- Scholarship Type Filter -->
                <div class="mb-6">
                    <label class="font-black text-sm text-gray-800 mb-3.5 block uppercase tracking-wider">Scholarship Type</label>
                    <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                        <input type="checkbox" id="meritMobile" value="merit" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                        <label for="meritMobile" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Merit-based</label>
                        <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(45)</span>
                    </div>
                    <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                        <input type="checkbox" id="needMobile" value="need" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                        <label for="needMobile" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Need-based</label>
                        <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(67)</span>
                    </div>
                    <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                        <input type="checkbox" id="sportsMobile" value="sports" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                        <label for="sportsMobile" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Sports</label>
                        <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(12)</span>
                    </div>
                    <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                        <input type="checkbox" id="artsMobile" value="arts" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                        <label for="artsMobile" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Arts & Culture</label>
                        <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(8)</span>
                    </div>
                </div>

                <!-- Coverage Filter -->
                <div class="mb-6">
                    <label class="font-black text-sm text-gray-800 mb-3.5 block uppercase tracking-wider">Coverage</label>
                    <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                        <input type="checkbox" id="fullMobile" value="full" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                        <label for="fullMobile" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Full Scholarship</label>
                        <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(42)</span>
                    </div>
                    <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                        <input type="checkbox" id="partialMobile" value="partial" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                        <label for="partialMobile" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">Partial Scholarship</label>
                        <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(78)</span>
                    </div>
                    <div class="flex items-center gap-3 p-2.5 cursor-pointer rounded-lg transition-all mb-1.5 hover:bg-gray-100 hover:translate-x-1">
                        <input type="checkbox" id="stipendMobile" value="stipend" class="w-5 h-5 cursor-pointer accent-red-600 flex-shrink-0" />
                        <label for="stipendMobile" class="text-sm cursor-pointer flex-1 text-gray-600 font-medium">With Allowance/Stipend</label>
                        <span class="text-xs text-gray-600 font-black bg-gray-100 px-2 py-0.5 rounded-full">(30)</span>
                    </div>
                </div>
            </div>

            <!-- Fixed Footer -->
            <div class="bg-white px-6 py-4 border-t-2 border-gray-200 flex gap-4 shadow-lg flex-shrink-0">
                <button class="flex-1 px-4 py-4 border-2 border-gray-200 bg-gray-100 text-gray-800 rounded-lg font-black text-base cursor-pointer transition-all uppercase tracking-wider hover:bg-gray-200" id="clearModalFiltersBtn">
                    Clear All
                </button>
                <button class="flex-1 px-4 py-4 bg-gradient-to-r from-red-600 to-red-500 text-white rounded-lg font-black text-base cursor-pointer transition-all uppercase tracking-wider shadow-sm hover:translate-y-[-2px] hover:shadow-md" id="applyModalFiltersBtn">
                    Apply Filters
                </button>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="fixed top-24 right-6 bg-white border-none rounded-lg shadow-2xl hidden z-50 min-w-80 overflow-hidden" id="toast">
        <div class="flex items-center gap-4 p-5 flex-1">
            <i class="fas fa-check-circle text-green-500 text-2xl"></i>
            <span class="text-sm text-gray-800 font-medium" id="toastMessage">Scholarship saved!</span>
        </div>
        <button class="bg-none border-none text-gray-600 cursor-pointer px-5 text-xl transition-all hover:text-red-600" id="toastClose">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <script>
        // Mobile Filter Modal Controls
        const mobileFilterBtn = document.getElementById('mobileFilterBtn');
        const filterModal = document.getElementById('filterModal');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const applyModalFiltersBtn = document.getElementById('applyModalFiltersBtn');
        const clearModalFiltersBtn = document.getElementById('clearModalFiltersBtn');

        // Open filter modal
        if (mobileFilterBtn) {
            mobileFilterBtn.addEventListener('click', function() {
                filterModal.classList.remove('hidden');
                filterModal.classList.add('flex');
            });
        }

        // Close filter modal
        if (closeModalBtn) {
            closeModalBtn.addEventListener('click', function() {
                filterModal.classList.add('hidden');
                filterModal.classList.remove('flex');
            });
        }

        // Close modal when clicking outside
        if (filterModal) {
            filterModal.addEventListener('click', function(e) {
                if (e.target === filterModal) {
                    filterModal.classList.add('hidden');
                    filterModal.classList.remove('flex');
                }
            });
        }

        // Apply filters button
        if (applyModalFiltersBtn) {
            applyModalFiltersBtn.addEventListener('click', function() {
                // Close modal after applying filters
                filterModal.classList.add('hidden');
                filterModal.classList.remove('flex');
            });
        }

        // Clear filters button
        if (clearModalFiltersBtn) {
            clearModalFiltersBtn.addEventListener('click', function() {
                // Clear all checkboxes in mobile modal
                const checkboxes = filterModal.querySelectorAll('input[type="checkbox"]');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = false;
                });
                
                // Clear select dropdowns
                const selects = filterModal.querySelectorAll('select');
                selects.forEach(select => {
                    select.value = '';
                });
            });
        }
    </script>
</body>

</html>
