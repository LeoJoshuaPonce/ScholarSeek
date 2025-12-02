<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Student Dashboard - ScholarSeek</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
            rel="stylesheet">
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
            rel="stylesheet">
        <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                        }

                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
        <style>
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-in {
            animation: slideIn 0.3s ease-out;
        }
    </style>
    </head>
    <body class="bg-gray-50 font-sans">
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
        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 pb-24 lg:pb-8">
            <!-- Welcome Section -->
            <section class="mb-8 animate-slide-in">
                <div
                    class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-2xl p-6 sm:p-8 text-white shadow-lg">
                    <h1 class="text-3xl sm:text-4xl font-bold mb-4">Welcome
                        back, Leo!</h1>
                    <div
                        class="bg-white/10 backdrop-blur-sm rounded-xl p-4 sm:flex items-center justify-between">
                        <div class="flex-1 mb-4 sm:mb-0">
                            <p
                                class="text-white/90 mb-2 text-sm sm:text-base">Your
                                profile is 75% complete</p>
                            <div class="w-full bg-white/20 rounded-full h-2.5">
                                <div
                                    class="bg-white h-2.5 rounded-full transition-all duration-500"
                                    style="width: 75%"></div>
                            </div>
                        </div>
                        <button
                            class="w-full sm:w-auto bg-white text-primary-600 px-6 py-2.5 rounded-lg font-semibold hover:bg-gray-50 transition-all transform hover:scale-105 shadow-md">
                            Complete Profile
                        </button>
                    </div>
                </div>
            </section>

            <!-- Quick Statistics -->
            <section class="mb-8">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Saved Scholarships -->
                    <div
                        class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition-all cursor-pointer group border border-gray-100">
                        <div class="flex items-start justify-between mb-3">
                            <div
                                class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                                <i
                                    class="fas fa-bookmark text-blue-600 text-xl"></i>
                            </div>
                        </div>
                        <h3
                            class="text-3xl font-bold text-gray-800 mb-1">10</h3>
                        <p class="text-gray-600 text-sm">Saved Scholarships</p>
                    </div>

                    <!-- Active Applications -->
                    <div
                        class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition-all cursor-pointer group border border-gray-100">
                        <div class="flex items-start justify-between mb-3">
                            <div
                                class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition-colors">
                                <i
                                    class="fas fa-file-alt text-green-600 text-xl"></i>
                            </div>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-800 mb-1">3</h3>
                        <p class="text-gray-600 text-sm">Active Applications</p>
                    </div>

                    <!-- Upcoming Deadlines -->
                    <div
                        class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition-all cursor-pointer group border border-red-200 relative">
                        <div
                            class="absolute top-3 right-3 w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                        <div class="flex items-start justify-between mb-3">
                            <div
                                class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center group-hover:bg-red-200 transition-colors">
                                <i
                                    class="fas fa-calendar-alt text-red-600 text-xl"></i>
                            </div>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-800 mb-1">5</h3>
                        <p class="text-gray-600 text-sm">Upcoming Deadlines</p>
                    </div>

                    <!-- New Matches -->
                    <div
                        class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition-all cursor-pointer group border border-gray-100 relative">
                        <span
                            class="absolute top-3 right-3 bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full">New</span>
                        <div class="flex items-start justify-between mb-3">
                            <div
                                class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center group-hover:bg-yellow-200 transition-colors">
                                <i
                                    class="fas fa-star text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-800 mb-1">8</h3>
                        <p class="text-gray-600 text-sm">New Matches</p>
                    </div>
                </div>
            </section>

            <!-- Deadline Alerts -->
            <section class="mb-8">
                <div
                    class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div
                        class="bg-gradient-to-r from-red-50 to-orange-50 px-6 py-4 border-b border-red-100">
                        <h2
                            class="text-xl font-bold text-gray-800 flex items-center">
                            <i
                                class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                            Urgent: Deadlines This Week
                        </h2>
                    </div>

                    <div class="divide-y divide-gray-100">
                        <!-- Critical Deadline -->
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div
                                class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                <div class="flex items-start space-x-4 flex-1">
                                    <img
                                        src="../views/images/240-2408342_science-and-technology-essays-academic-papers-writing-transparent-dost-logo-removebg-preview.png"
                                        alt="DOST"
                                        class="w-14 h-14 object-contain flex-shrink-0">
                                    <div class="flex-1 min-w-0">
                                        <h3
                                            class="font-semibold text-gray-800 mb-2">DOST
                                            Science & Technology
                                            Scholarship</h3>
                                        <div class="flex flex-wrap gap-2">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                <i
                                                    class="fas fa-clock mr-1"></i>
                                                2 days remaining
                                            </span>
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                                In Progress
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <button
                                    class="w-full sm:w-auto bg-primary-600 text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-primary-700 transition-all transform hover:scale-105 shadow-sm">
                                    Continue Application
                                </button>
                            </div>
                        </div>

                        <!-- Warning Deadline -->
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div
                                class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                <div class="flex items-start space-x-4 flex-1">
                                    <img
                                        src="../views/images/Commission_on_Higher_Education_(CHEd).svg.png"
                                        alt="CHED"
                                        class="w-14 h-14 object-contain flex-shrink-0">
                                    <div class="flex-1 min-w-0">
                                        <h3
                                            class="font-semibold text-gray-800 mb-2">CHED
                                            Merit Scholarship Program</h3>
                                        <div class="flex flex-wrap gap-2">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-700">
                                                <i
                                                    class="fas fa-clock mr-1"></i>
                                                5 days remaining
                                            </span>
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                                Not Started
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <button
                                    class="w-full sm:w-auto bg-primary-600 text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-primary-700 transition-all transform hover:scale-105 shadow-sm">
                                    Apply Now
                                </button>
                            </div>
                        </div>

                        <!-- Another Warning -->
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div
                                class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                <div class="flex items-start space-x-4 flex-1">
                                    <img src="../views/images/UP-Seal.png"
                                        alt="UP"
                                        class="w-14 h-14 object-contain flex-shrink-0">
                                    <div class="flex-1 min-w-0">
                                        <h3
                                            class="font-semibold text-gray-800 mb-2">UP
                                            System Scholarship</h3>
                                        <div class="flex flex-wrap gap-2">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-700">
                                                <i
                                                    class="fas fa-clock mr-1"></i>
                                                6 days remaining
                                            </span>
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Submitted
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <button
                                    class="w-full sm:w-auto bg-white border border-gray-300 text-gray-700 px-6 py-2.5 rounded-lg font-semibold hover:bg-gray-50 transition-all shadow-sm">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                        <a href="#"
                            class="text-primary-600 hover:text-primary-700 font-semibold text-sm flex items-center justify-center">
                            View All Deadlines <i
                                class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </section>

            <!-- Recommended Scholarships -->
            <section class="mb-8">
                <div>
                    <div class="mb-6">
                        <h2
                            class="text-2xl font-bold text-gray-800 mb-2">Scholarships
                            For You</h2>
                        <p class="text-gray-600">Based on your profile and
                            preferences</p>
                    </div>

                    <div
                        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        <!-- Scholarship Card 1 -->
                        <div
                            class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all border border-gray-100 overflow-hidden group">
                            <div class="p-5">
                                <div
                                    class="flex items-start justify-between mb-4">
                                    <img
                                        src="../views/images/240-2408342_science-and-technology-essays-academic-papers-writing-transparent-dost-logo-removebg-preview.png"
                                        alt="DOST"
                                        class="w-16 h-16 object-contain">
                                    <button onclick="toggleSave(this)"
                                        class="text-gray-400 hover:text-red-500 transition-colors text-xl">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>

                                <h3
                                    class="font-bold text-gray-800 mb-3 text-lg group-hover:text-primary-600 transition-colors">
                                    DOST Undergraduate Scholarship
                                </h3>

                                <div class="flex flex-wrap gap-2 mb-4">
                                    <span
                                        class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">Merit-based</span>
                                    <span
                                        class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Full
                                        Tuition</span>
                                </div>

                                <div
                                    class="space-y-2 mb-4 text-sm text-gray-600">
                                    <div class="flex items-center">
                                        <i
                                            class="fas fa-money-bill-wave text-green-500 mr-2 w-4"></i>
                                        <span>Full Tuition + Allowance</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i
                                            class="fas fa-calendar text-red-500 mr-2 w-4"></i>
                                        <span>Deadline: Dec 15, 2024</span>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center justify-between mb-4 p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg">
                                    <span
                                        class="text-sm font-medium text-gray-700">Match
                                        Score</span>
                                    <span
                                        class="text-xl font-bold text-green-600">95%</span>
                                </div>
                            </div>

                            <div class="px-5 pb-5">
                                <button onclick="viewDetails(1)"
                                    class="w-full bg-primary-600 text-white py-2.5 rounded-lg font-semibold hover:bg-primary-700 transition-all transform group-hover:scale-105">
                                    View Details
                                </button>
                            </div>
                        </div>

                        <!-- Scholarship Card 2 -->
                        <div
                            class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all border border-gray-100 overflow-hidden group">
                            <div class="p-5">
                                <div
                                    class="flex items-start justify-between mb-4">
                                    <img
                                        src="../views/images/Commission_on_Higher_Education_(CHEd).svg.png"
                                        alt="CHED"
                                        class="w-16 h-16 object-contain">
                                    <button onclick="toggleSave(this)"
                                        class="text-gray-400 hover:text-red-500 transition-colors text-xl">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>

                                <h3
                                    class="font-bold text-gray-800 mb-3 text-lg group-hover:text-primary-600 transition-colors">
                                    CHED Academic Excellence
                                </h3>

                                <div class="flex flex-wrap gap-2 mb-4">
                                    <span
                                        class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">Merit-based</span>
                                    <span
                                        class="px-2.5 py-1 bg-yellow-100 text-yellow-700 text-xs font-semibold rounded-full">Partial</span>
                                </div>

                                <div
                                    class="space-y-2 mb-4 text-sm text-gray-600">
                                    <div class="flex items-center">
                                        <i
                                            class="fas fa-money-bill-wave text-green-500 mr-2 w-4"></i>
                                        <span>₱50,000 per semester</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i
                                            class="fas fa-calendar text-red-500 mr-2 w-4"></i>
                                        <span>Deadline: Jan 30, 2025</span>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center justify-between mb-4 p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg">
                                    <span
                                        class="text-sm font-medium text-gray-700">Match
                                        Score</span>
                                    <span
                                        class="text-xl font-bold text-green-600">88%</span>
                                </div>
                            </div>

                            <div class="px-5 pb-5">
                                <button onclick="viewDetails(2)"
                                    class="w-full bg-primary-600 text-white py-2.5 rounded-lg font-semibold hover:bg-primary-700 transition-all transform group-hover:scale-105">
                                    View Details
                                </button>
                            </div>
                        </div>

                        <!-- Scholarship Card 3 -->
                        <div
                            class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all border border-gray-100 overflow-hidden group">
                            <div class="p-5">
                                <div
                                    class="flex items-start justify-between mb-4">
                                    <img
                                        src="../views/images/SM_Supermalls_logo_2022.svg.png"
                                        alt="SM Foundation"
                                        class="w-16 h-16 object-contain">
                                    <button onclick="toggleSave(this)"
                                        class="text-gray-400 hover:text-red-500 transition-colors text-xl">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>

                                <h3
                                    class="font-bold text-gray-800 mb-3 text-lg group-hover:text-primary-600 transition-colors">
                                    SM Foundation Scholarship
                                </h3>

                                <div class="flex flex-wrap gap-2 mb-4">
                                    <span
                                        class="px-2.5 py-1 bg-purple-100 text-purple-700 text-xs font-semibold rounded-full">Need-based</span>
                                    <span
                                        class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Full
                                        Tuition</span>
                                </div>

                                <div
                                    class="space-y-2 mb-4 text-sm text-gray-600">
                                    <div class="flex items-center">
                                        <i
                                            class="fas fa-money-bill-wave text-green-500 mr-2 w-4"></i>
                                        <span>Full Tuition + Books</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i
                                            class="fas fa-calendar text-red-500 mr-2 w-4"></i>
                                        <span>Deadline: Feb 28, 2025</span>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center justify-between mb-4 p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg">
                                    <span
                                        class="text-sm font-medium text-gray-700">Match
                                        Score</span>
                                    <span
                                        class="text-xl font-bold text-green-600">82%</span>
                                </div>
                            </div>

                            <div class="px-5 pb-5">
                                <button onclick="viewDetails(3)"
                                    class="w-full bg-primary-600 text-white py-2.5 rounded-lg font-semibold hover:bg-primary-700 transition-all transform group-hover:scale-105">
                                    View Details
                                </button>
                            </div>
                        </div>

                        <!-- Scholarship Card 4 -->
                        <div
                            class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all border border-gray-100 overflow-hidden group">
                            <div class="p-5">
                                <div
                                    class="flex items-start justify-between mb-4">
                                    <img
                                        src="../views/images/download-removebg-preview.png"
                                        alt="Ayala Foundation"
                                        class="w-16 h-16 object-contain">
                                    <button onclick="toggleSave(this)"
                                        class="text-gray-400 hover:text-red-500 transition-colors text-xl">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>

                                <h3
                                    class="font-bold text-gray-800 mb-3 text-lg group-hover:text-primary-600 transition-colors">
                                    Ayala Young Leaders Program
                                </h3>

                                <div class="flex flex-wrap gap-2 mb-4">
                                    <span
                                        class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">Merit-based</span>
                                    <span
                                        class="px-2.5 py-1 bg-yellow-100 text-yellow-700 text-xs font-semibold rounded-full">Partial</span>
                                </div>

                                <div
                                    class="space-y-2 mb-4 text-sm text-gray-600">
                                    <div class="flex items-center">
                                        <i
                                            class="fas fa-money-bill-wave text-green-500 mr-2 w-4"></i>
                                        <span>₱75,000 per year</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i
                                            class="fas fa-calendar text-red-500 mr-2 w-4"></i>
                                        <span>Deadline: Mar 15, 2025</span>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center justify-between mb-4 p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg">
                                    <span
                                        class="text-sm font-medium text-gray-700">Match
                                        Score</span>
                                    <span
                                        class="text-xl font-bold text-green-600">79%</span>
                                </div>
                            </div>

                            <div class="px-5 pb-5">
                                <button onclick="viewDetails(4)"
                                    class="w-full bg-primary-600 text-white py-2.5 rounded-lg font-semibold hover:bg-primary-700 transition-all transform group-hover:scale-105">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-8">
                        <button
                            class="bg-white border-2 border-primary-600 text-primary-600 px-8 py-3 rounded-lg font-semibold hover:bg-primary-50 transition-all transform hover:scale-105">
                            Load More Scholarships
                        </button>
                    </div>
                </div>
            </section>

            <!-- Recent Activity -->
            <section>
                <div
                    class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h2 class="text-xl font-bold text-gray-800">Your Recent
                            Activity</h2>
                    </div>

                    <div class="p-6">
                        <div class="space-y-6">
                            <div class="flex items-start space-x-4 group">
                                <div
                                    class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-blue-200 transition-colors">
                                    <i
                                        class="fas fa-file-alt text-blue-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-gray-800 font-medium">You
                                        applied to DOST Scholarship</p>
                                    <p class="text-sm text-gray-500 mt-1">2 days
                                        ago</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4 group">
                                <div
                                    class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-red-200 transition-colors">
                                    <i class="fas fa-heart text-red-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-gray-800 font-medium">You
                                        saved CHED Merit Scholarship</p>
                                    <p class="text-sm text-gray-500 mt-1">3 days
                                        ago</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4 group">
                                <div
                                    class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-purple-200 transition-colors">
                                    <i
                                        class="fas fa-user-edit text-purple-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-gray-800 font-medium">You
                                        updated your profile information</p>
                                    <p class="text-sm text-gray-500 mt-1">5 days
                                        ago</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4 group">
                                <div
                                    class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-green-200 transition-colors">
                                    <i class="fas fa-eye text-green-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-gray-800 font-medium">You
                                        viewed SM Foundation Scholarship</p>
                                    <p class="text-sm text-gray-500 mt-1">1 week
                                        ago</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4 group">
                                <div
                                    class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-orange-200 transition-colors">
                                    <i
                                        class="fas fa-upload text-orange-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-gray-800 font-medium">You
                                        uploaded academic transcripts</p>
                                    <p class="text-sm text-gray-500 mt-1">1 week
                                        ago</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                        <a href="#"
                            class="text-primary-600 hover:text-primary-700 font-semibold text-sm flex items-center justify-center">
                            View All Activity <i
                                class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </section>
        </main>

        
        <!-- Toast Notification -->
        <div id="toast"
            class="fixed bottom-20 lg:bottom-6 right-4 bg-white rounded-lg shadow-xl border border-gray-200 p-4 transform translate-x-[400px] transition-transform duration-300 max-w-sm z-50">
            <div class="flex items-center space-x-3">
                <div
                    class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <span class="text-gray-800 font-medium flex-1">Scholarship saved
                    successfully!</span>
                <button onclick="closeToast()"
                    class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <script>
        // Toggle save/unsave scholarship
        function toggleSave(button) {
            const icon = button.querySelector('i');
            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                button.classList.add('text-red-500');
                button.classList.remove('text-gray-400');
                showToast();
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                button.classList.remove('text-red-500');
                button.classList.add('text-gray-400');
            }
        }

        // View scholarship details
        function viewDetails(id) {
            console.log('Viewing scholarship details for ID:', id);
            // Navigate to details page
            window.location.href = `scholarship_details.html?id=${id}`;
        }

        // Show toast notification
        function showToast() {
            const toast = document.getElementById('toast');
            toast.style.transform = 'translateX(0)';
            setTimeout(() => {
                closeToast();
            }, 3000);
        }

        // Close toast notification
        function closeToast() {
            const toast = document.getElementById('toast');
            toast.style.transform = 'translateX(400px)';
        }

        // Search functionality
        document.getElementById('mainSearch').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            console.log('Searching for:', searchTerm);
            // Implement search logic here
        });

        // Add smooth scroll behavior
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Animate elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-slide-in');
                }
            });
        }, observerOptions);

        // Observe scholarship cards
        document.querySelectorAll('.bg-white.rounded-xl').forEach(card => {
            observer.observe(card);
        });
    </script>
    </body>
</html>