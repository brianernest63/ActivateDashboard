<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEGHANA - Skills Enhancement Ghana</title>
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link rel="shortcut icon" type="image/png" href="assets/img/favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'seghana-orange': '#FF6B35',
                        'seghana-dark': '#1F2937',
                        'ghana-gold': '#FFD700',
                        'ghana-green': '#006B3F',
                        'ghana-red': '#CE1126'
                    },
                    fontFamily: {
                        'primary': ['Montserrat', 'system-ui', 'sans-serif'],
                        'secondary': ['Montserrat', 'system-ui', 'sans-serif'],
                        'accent': ['Montserrat', 'system-ui', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 font-primary">
    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-md shadow-lg sticky top-0 z-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center shadow-lg overflow-hidden">
                                <img src="assets/img/favicon.png" alt="SEGHANA Logo" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-seghana-dark font-secondary">SEGHANA</h1>
                                <p class="text-xs text-gray-600 -mt-1 font-primary">Skills Enhancement Ghana</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="https://seghana.net" target="_blank" class="text-gray-700 hover:text-seghana-orange transition-colors duration-300 flex items-center space-x-2">
                        <i class="fas fa-external-link-alt"></i>
                        <span class="hidden md:inline">Visit Website</span>
                    </a>
                    <a href="auth/login.php" class="bg-seghana-orange text-white px-6 py-3 rounded-xl font-semibold hover:bg-orange-600 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 font-secondary">
                        <i class="fas fa-sign-in-alt mr-2"></i>Staff Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Ghana Context -->
    <div class="relative min-h-screen flex items-center justify-center overflow-hidden hero-section">
        <!-- Image Slider Background -->
        <div class="absolute inset-0 overflow-hidden">
            <!-- Image 1: Technology Interface -->
            <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-100" data-slide="1">
                <img src="assets/img/representation-user-experience-interface-design.jpg" alt="Modern Technology Interface" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-br from-seghana-orange/30 via-orange-600/25 to-red-600/20 backdrop-blur-sm"></div>
            </div>
            
            <!-- Image 2: Human Touch Technology -->
            <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0" data-slide="2">
                <img src="assets/img/technology-human-touch-background-modern-remake-creation-adam.jpg" alt="Human Touch Technology" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-br from-seghana-orange/30 via-orange-600/25 to-red-600/20 backdrop-blur-sm"></div>
            </div>
            
            <!-- Image 3: Professional Tablet User -->
            <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0" data-slide="3">
                <img src="assets/img/man-using-tablet.jpg" alt="Professional Using Technology" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-br from-seghana-orange/30 via-orange-600/25 to-red-600/20 backdrop-blur-sm"></div>
            </div>
        </div>
        
        <!-- Ghana Pattern Overlay -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-20 left-20 w-32 h-32 border-4 border-white/20 rounded-full"></div>
            <div class="absolute top-40 right-32 w-24 h-24 border-4 border-white/20 rounded-full"></div>
            <div class="absolute bottom-32 left-1/4 w-20 h-20 border-4 border-white/20 rounded-full"></div>
        </div>
        
                <!-- Main Content -->
        <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <!-- Main Heading -->
            <h1 class="text-6xl md:text-8xl font-black mb-8 leading-tight drop-shadow-2xl">
                <span class="block text-white typewriter-text" data-text="Empowering">Empowering</span>
                <span class="block text-ghana-gold drop-shadow-lg typewriter-text" data-text="Ghana's Future">Ghana's Future</span>
                </h1>
            
            <!-- Subtitle -->
            <p class="text-2xl md:text-3xl max-w-4xl mx-auto leading-relaxed mb-12 text-white/95 drop-shadow-lg font-light">
                Transform your life through world-class skills training, mentorship, and direct pathways to sustainable employment in Ghana's growing economy
            </p>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center mb-20">
                <a href="auth/register.php" class="group bg-white text-seghana-orange px-12 py-6 rounded-2xl font-bold text-xl hover:bg-gray-50 transition-all duration-300 shadow-2xl hover:shadow-3xl transform hover:-translate-y-2 flex items-center space-x-4">
                    <i class="fas fa-rocket text-2xl group-hover:rotate-12 transition-transform duration-300"></i>
                    <span>Start Your Journey</span>
                </a>
                <a href="#courses" class="bg-white/10 backdrop-blur-md border-2 border-white text-white px-12 py-6 rounded-2xl font-bold text-xl hover:bg-white hover:text-seghana-orange transition-all duration-300 flex items-center space-x-4">
                    <i class="fas fa-eye text-2xl"></i>
                    <span>Explore Courses</span>
                </a>
            </div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute bottom-10 left-10 w-20 h-20 bg-white/10 rounded-full animate-bounce"></div>
        <div class="absolute top-20 right-20 w-16 h-16 bg-ghana-gold/20 rounded-full animate-pulse"></div>
        
        <!-- Slider Navigation Dots -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-3 z-20">
            <button class="slider-dot w-3 h-3 rounded-full bg-white/60 hover:bg-white transition-all duration-300 active" data-slide="1"></button>
            <button class="slider-dot w-3 h-3 rounded-full bg-white/60 hover:bg-white transition-all duration-300" data-slide="2"></button>
            <button class="slider-dot w-3 h-3 rounded-full bg-white/60 hover:bg-white transition-all duration-300" data-slide="3"></button>
        </div>
        
        <!-- Slider Navigation Arrows -->
        <button class="absolute left-6 top-1/2 transform -translate-y-1/2 w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/30 transition-all duration-300 z-20 slider-nav-prev">
            <i class="fas fa-chevron-left text-xl"></i>
        </button>
        <button class="absolute right-6 top-1/2 transform -translate-y-1/2 w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/30 transition-all duration-300 z-20 slider-nav-next">
            <i class="fas fa-chevron-right text-xl"></i>
        </button>
    </div>

    <!-- Ghana Context Section -->
    <div class="py-24 bg-white relative">
        <div class="absolute inset-0 bg-gradient-to-r from-ghana-green/5 to-ghana-red/5"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="inline-flex items-center space-x-2 bg-ghana-green/10 text-ghana-green px-4 py-2 rounded-full mb-6">
                        <i class="fas fa-leaf"></i>
                        <span class="font-semibold">Made for Ghana</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-8 font-accent">
                        Skills That <span class="text-ghana-green">Grow</span> With Ghana
                    </h2>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        Our programs are specifically designed around Ghana's economic priorities: agriculture, technology, manufacturing, and sustainable development. We don't just teach skills—we build careers that contribute to Ghana's future.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-ghana-green/10 rounded-xl flex items-center justify-center">
                                <i class="fas fa-check text-ghana-green text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Local Industry Focus</h4>
                                <p class="text-gray-600">Tailored to Ghana's specific market needs</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-seghana-orange/10 rounded-xl flex items-center justify-center">
                                <i class="fas fa-check text-seghana-orange text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Government Partnerships</h4>
                                <p class="text-gray-600">Aligned with national development goals</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-ghana-gold/10 rounded-xl flex items-center justify-center">
                                <i class="fas fa-check text-ghana-gold text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">International Standards</h4>
                                <p class="text-gray-600">World-class training methodologies</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <div class="bg-gradient-to-br from-ghana-green to-green-600 p-6 rounded-2xl text-white">
                                <i class="fas fa-seedling text-3xl mb-4"></i>
                                <h4 class="font-bold text-lg">Agriculture</h4>
                                <p class="text-green-100">Modern farming techniques</p>
                            </div>
                            <div class="bg-gradient-to-br from-seghana-orange to-orange-600 p-6 rounded-2xl text-white">
                                <i class="fas fa-cogs text-3xl mb-4"></i>
                                <h4 class="font-bold text-lg">Manufacturing</h4>
                                <p class="text-orange-100">Industrial skills</p>
                            </div>
                        </div>
                        <div class="space-y-4 mt-8">
                            <div class="bg-gradient-to-br from-ghana-gold to-yellow-600 p-6 rounded-2xl text-white">
                                <i class="fas fa-code text-3xl mb-4"></i>
                                <h4 class="font-bold text-lg">Technology</h4>
                                <p class="text-yellow-100">Digital skills</p>
                            </div>
                            <div class="bg-gradient-to-br from-ghana-red to-red-600 p-6 rounded-2xl text-white">
                                <i class="fas fa-tools text-3xl mb-4"></i>
                                <h4 class="font-bold text-lg">Vocational</h4>
                                <p class="text-red-100">Practical trades</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Trust Indicators Section -->
    <div class="py-20 bg-white relative">
        <div class="absolute inset-0 bg-gradient-to-r from-seghana-orange/5 to-ghana-gold/5"></div>
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Trusted by <span class="text-seghana-orange">Hundreds</span> of Learners
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Our proven track record speaks for itself
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="text-center group">
                    <div class="w-24 h-24 bg-gradient-to-br from-seghana-orange to-orange-500 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-graduation-cap text-white text-3xl"></i>
                    </div>
                    <div class="text-5xl font-black text-seghana-orange mb-3">500+</div>
                    <div class="text-xl font-semibold text-gray-900 mb-2">Graduates</div>
                    <p class="text-gray-600">Successfully completed our programs</p>
                </div>
                
                <div class="text-center group">
                    <div class="w-24 h-24 bg-gradient-to-br from-ghana-green to-green-500 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-briefcase text-white text-3xl"></i>
                    </div>
                    <div class="text-5xl font-black text-ghana-green mb-3">95%</div>
                    <div class="text-xl font-semibold text-gray-900 mb-2">Employment Rate</div>
                    <p class="text-gray-600">Graduates employed within 6 months</p>
                </div>
                
                <div class="text-center group">
                    <div class="w-24 h-24 bg-gradient-to-br from-ghana-gold to-yellow-500 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-handshake text-white text-3xl"></i>
                    </div>
                    <div class="text-5xl font-black text-ghana-gold mb-3">15+</div>
                    <div class="text-xl font-semibold text-gray-900 mb-2">Partner Companies</div>
                    <p class="text-gray-600">Working with leading employers</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Features Section -->
    <div class="py-24 bg-gradient-to-br from-gray-50 via-white to-gray-100 relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-20 left-20 w-64 h-64 border-2 border-seghana-orange rounded-full"></div>
            <div class="absolute bottom-20 right-20 w-48 h-48 border-2 border-ghana-gold rounded-full"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-32 h-32 border-2 border-ghana-green rounded-full"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <div class="inline-flex items-center space-x-2 bg-seghana-orange/10 text-seghana-orange px-6 py-3 rounded-full mb-6">
                    <i class="fas fa-star"></i>
                    <span class="font-semibold">Why Choose SEGHANA?</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 font-accent">
                    The <span class="text-seghana-orange">Difference</span> That Matters
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    We provide comprehensive training programs designed to meet the needs of Ghana's growing economy with proven results
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-20 h-20 bg-gradient-to-br from-seghana-orange to-orange-500 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-graduation-cap text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Quality Training</h3>
                    <p class="text-gray-600 leading-relaxed">Industry-standard courses taught by experienced professionals with real-world expertise.</p>
                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <div class="flex items-center justify-center space-x-2 text-seghana-orange">
                            <i class="fas fa-check-circle"></i>
                            <span class="text-sm font-medium">Industry-Validated</span>
                        </div>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-20 h-20 bg-gradient-to-br from-ghana-green to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-briefcase text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Job Placement</h3>
                    <p class="text-gray-600 leading-relaxed">Direct connections to employers and career opportunities with guaranteed support.</p>
                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <div class="flex items-center justify-center space-x-2 text-ghana-green">
                            <i class="fas fa-check-circle"></i>
                            <span class="text-sm font-medium">95% Success Rate</span>
                        </div>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-20 h-20 bg-gradient-to-br from-ghana-gold to-yellow-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-users text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Community Support</h3>
                    <p class="text-gray-600 leading-relaxed">Join a network of learners and professionals across Ghana committed to your success.</p>
                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <div class="flex items-center justify-center space-x-2 text-ghana-gold">
                            <i class="fas fa-check-circle"></i>
                            <span class="text-sm font-medium">Lifetime Access</span>
                        </div>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-20 h-20 bg-gradient-to-br from-ghana-red to-red-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-certificate text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Certification</h3>
                    <p class="text-gray-600 leading-relaxed">Recognized certificates upon successful completion with government validation.</p>
                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <div class="flex items-center justify-center space-x-2 text-ghana-red">
                            <i class="fas fa-check-circle"></i>
                            <span class="text-sm font-medium">Government Approved</span>
                        </div>
                    </div>
                </div>

                <!-- Feature 5 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-clock text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Flexible Learning</h3>
                    <p class="text-gray-600 leading-relaxed">Programs designed to fit your schedule and commitments with online support.</p>
                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <div class="flex items-center justify-center space-x-2 text-blue-600">
                            <i class="fas fa-check-circle"></i>
                            <span class="text-sm font-medium">24/7 Access</span>
                        </div>
                    </div>
                </div>

                <!-- Feature 6 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-hand-holding-heart text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Support Services</h3>
                    <p class="text-gray-600 leading-relaxed">Comprehensive support including stipends, resources, and ongoing mentorship.</p>
                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <div class="flex items-center justify-center space-x-2 text-purple-600">
                            <i class="fas fa-check-circle"></i>
                            <span class="text-sm font-medium">Full Support</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Courses Section -->
    <div id="courses" class="py-24 bg-gradient-to-br from-gray-50 to-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <div class="inline-flex items-center space-x-2 bg-seghana-orange/10 text-seghana-orange px-6 py-3 rounded-full mb-6">
                    <i class="fas fa-graduation-cap"></i>
                    <span class="font-semibold">Our Programs</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 font-accent">
                    Skills That <span class="text-seghana-orange">Transform</span> Lives
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Choose from our carefully curated programs designed to meet Ghana's economic needs and provide you with marketable skills
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Agric Mechanization -->
                <div class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden">
                    <div class="h-48 relative overflow-hidden">
                        <img src="assets/img/agri.jpg" alt="Modern Agriculture Technology" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-br from-green-600/40 to-green-800/40"></div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-green-800">
                            <i class="fas fa-clock mr-1"></i>6 months
                        </div>
                        <div class="absolute bottom-4 left-4">
                            <i class="fas fa-tractor text-white text-4xl"></i>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Agric Mechanization</h3>
                        <p class="text-gray-600 mb-4">Master modern agricultural equipment operation, maintenance, and sustainable farming practices.</p>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm text-gray-500">Difficulty: Intermediate</span>
                            <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-medium">Available</span>
                        </div>
                        <a href="auth/register.php" class="block w-full bg-green-600 text-white text-center py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors duration-300 font-secondary">
                            Apply Now
                        </a>
                    </div>
                </div>

                <!-- Software Development -->
                <div class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden">
                    <div class="h-48 relative overflow-hidden">
                        <img src="assets/img/representation-user-experience-interface-design.jpg" alt="Software Development Interface" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-600/40 to-blue-800/40"></div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-blue-800">
                            <i class="fas fa-clock mr-1"></i>8 months
                        </div>
                        <div class="absolute bottom-4 left-4">
                            <i class="fas fa-code text-white text-4xl"></i>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Software Development</h3>
                        <p class="text-gray-600 mb-4">Learn web and mobile development with modern technologies and real-world projects.</p>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm text-gray-500">Difficulty: Advanced</span>
                            <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-medium">Available</span>
                        </div>
                        <a href="auth/register.php" class="block w-full bg-blue-600 text-white text-center py-3 rounded-xl font-semibold hover:bg-blue-700 transition-colors duration-300 font-secondary">
                            Apply Now
                        </a>
                    </div>
                </div>

                <!-- Cashew Farming -->
                <div class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden">
                    <div class="h-48 relative overflow-hidden">
                        <img src="assets/img/cashew.jpg" alt="Cashew Farming Technology" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-br from-yellow-600/80 to-yellow-800/80"></div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-yellow-800">
                            <i class="fas fa-clock mr-1"></i>4 months
                        </div>
                        <div class="absolute bottom-4 left-4">
                            <i class="fas fa-seedling text-white text-4xl"></i>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Cashew Farming</h3>
                        <p class="text-gray-600 mb-4">Comprehensive cashew cultivation, processing, and value addition techniques.</p>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm text-gray-500">Difficulty: Beginner</span>
                            <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-medium">Available</span>
                        </div>
                        <a href="auth/register.php" class="block w-full bg-yellow-600 text-white text-center py-3 rounded-xl font-semibold hover:bg-yellow-700 transition-colors duration-300">
                            Apply Now
                        </a>
                    </div>
                </div>

                <!-- Mango Cultivation -->
                <div class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden">
                    <div class="h-48 relative overflow-hidden">
                        <img src="assets/img/mango.jpg" alt="Mango Cultivation Technology" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-br from-red-600/80 to-red-800/80"></div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-red-800">
                            <i class="fas fa-clock mr-1"></i>4 months
                        </div>
                        <div class="absolute bottom-4 left-4">
                            <i class="fas fa-apple-alt text-white text-4xl"></i>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Mango Cultivation</h3>
                        <p class="text-gray-600 mb-4">Learn modern mango farming, pest management, and value addition techniques.</p>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm text-gray-500">Difficulty: Beginner</span>
                            <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-medium">Available</span>
                        </div>
                        <a href="auth/register.php" class="block w-full bg-red-600 text-white text-center py-3 rounded-xl font-semibold hover:bg-red-700 transition-colors duration-300">
                            Apply Now
                        </a>
                    </div>
                </div>

                <!-- Welding & Fabrication -->
                <div class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden">
                    <div class="h-48 relative overflow-hidden">
                        <img src="assets/img/welding.jpg" alt="Welding & Fabrication Technology" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-br from-gray-600/80 to-gray-800/80"></div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-gray-800">
                            <i class="fas fa-clock mr-1"></i>6 months
                        </div>
                        <div class="absolute bottom-4 left-4">
                            <i class="fas fa-fire text-white text-4xl"></i>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Welding & Fabrication</h3>
                        <p class="text-gray-600 mb-4">Master metal working skills, welding techniques, and fabrication processes.</p>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm text-gray-500">Difficulty: Intermediate</span>
                            <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-medium">Available</span>
                        </div>
                        <a href="auth/register.php" class="block w-full bg-gray-600 text-white text-center py-3 rounded-xl font-semibold hover:bg-gray-700 transition-colors duration-300">
                            Apply Now
                        </a>
                    </div>
                </div>

                <!-- Oil Palm -->
                <div class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden">
                    <div class="h-48 relative overflow-hidden">
                        <img src="assets/img/palmoil.jpg" alt="Oil Palm Cultivation Technology" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-br from-orange-600/40 to-orange-800/40"></div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-orange-800">
                            <i class="fas fa-clock mr-1"></i>5 months
                        </div>
                        <div class="absolute bottom-4 left-4">
                            <i class="fas fa-leaf text-white text-4xl"></i>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Oil Palm Cultivation</h3>
                        <p class="text-gray-600 mb-4">Learn sustainable oil palm farming and processing techniques.</p>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm text-gray-500">Difficulty: Intermediate</span>
                            <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-medium">Available</span>
                        </div>
                        <a href="auth/register.php" class="block w-full bg-orange-600 text-white text-center py-3 rounded-xl font-semibold hover:bg-orange-700 transition-colors duration-300">
                            Apply Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced CTA Section -->
    <div class="py-24 bg-gradient-to-br from-seghana-orange via-orange-600 to-red-600 relative overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="absolute top-0 left-0 w-full h-full">
            <div class="absolute top-20 left-20 w-32 h-32 border-4 border-white/10 rounded-full"></div>
            <div class="absolute top-40 right-32 w-24 h-24 border-4 border-white/10 rounded-full"></div>
            <div class="absolute bottom-32 left-1/4 w-20 h-20 border-4 border-white/10 rounded-full"></div>
        </div>
        
        <div class="relative z-10 max-w-5xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl md:text-6xl font-bold text-white mb-8 font-accent">
                Ready to <span class="text-ghana-gold">Transform</span> Your Future?
            </h2>
            <p class="text-xl text-orange-100 mb-12 max-w-3xl mx-auto leading-relaxed">
                Join hundreds of successful graduates who have already taken the first step towards a brighter future. Your journey to success starts here.
            </p>
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="auth/register.php" class="group bg-white text-seghana-orange px-12 py-6 rounded-xl font-bold text-xl hover:bg-gray-50 transition-all duration-300 shadow-2xl hover:shadow-3xl transform hover:-translate-y-1 flex items-center space-x-4 font-secondary">
                    <i class="fas fa-rocket text-2xl group-hover:rotate-12 transition-transform duration-300"></i>
                    <span>Start Your Journey Today</span>
                </a>
                <a href="auth/login.php" class="border-3 border-white text-white px-12 py-6 rounded-xl font-bold text-xl hover:bg-white hover:text-seghana-orange transition-all duration-300 backdrop-blur-sm hover:backdrop-blur-none flex items-center space-x-4 font-secondary">
                    <i class="fas fa-user-tie text-2xl"></i>
                    <span>Staff Access</span>
                </a>
            </div>
            
            <!-- Additional Info -->
            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 text-white/90">
                <div class="text-center">
                    <i class="fas fa-calendar-check text-3xl mb-4 text-ghana-gold"></i>
                    <h4 class="font-semibold mb-2">Flexible Start Dates</h4>
                    <p class="text-sm">New cohorts begin monthly</p>
                </div>
                <div class="text-center">
                    <i class="fas fa-shield-alt text-3xl mb-4 text-ghana-gold"></i>
                    <h4 class="font-semibold mb-2">Government Certified</h4>
                    <p class="text-sm">Recognized by Ghana's Ministry of Education</p>
                </div>
                <div class="text-center">
                    <i class="fas fa-handshake text-3xl mb-4 text-ghana-gold"></i>
                    <h4 class="font-semibold mb-2">Job Guarantee</h4>
                    <p class="text-sm">95% employment rate within 6 months</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center overflow-hidden">
                            <img src="assets/img/favicon.png" alt="SEGHANA Logo" class="w-full h-full object-cover">
                        </div>
                                                    <div>
                                <h3 class="text-xl font-bold text-white font-secondary">SEGHANA</h3>
                                <p class="text-xs text-gray-400 font-primary">Skills Enhancement Ghana</p>
                            </div>
                    </div>
                    <p class="text-gray-400">Empowering Ghana's youth with practical skills for sustainable development.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="auth/register.php" class="text-gray-400 hover:text-white transition-colors">Register</a></li>
                        <li><a href="auth/login.php" class="text-gray-400 hover:text-white transition-colors">Login</a></li>
                        <li><a href="https://seghana.net" target="_blank" class="text-gray-400 hover:text-white transition-colors">Website</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-envelope mr-2"></i>info@seghana.net</li>
                        <li><i class="fas fa-phone mr-2"></i>+233 24 412 3456</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Accra, Ghana</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-seghana-orange transition-colors">
                            <i class="fab fa-facebook text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-seghana-orange transition-colors">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-seghana-orange transition-colors">
                            <i class="fab fa-linkedin text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-seghana-orange transition-colors">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 SEGHANA. All rights reserved. | Skills Enhancement Ghana</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for anchor links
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

        // Smooth scrolling behavior for the entire page
        document.documentElement.style.scrollBehavior = 'smooth';
        
        // Add smooth scroll animations with better performance
        const observerOptions = {
            threshold: 0.05,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Use requestAnimationFrame for smooth animations
                    requestAnimationFrame(() => {
                        entry.target.classList.add('animate-fade-in');
                    });
                }
            });
        }, observerOptions);

        // Observe only specific elements that need animation (exclude hero slides)
        document.querySelectorAll('.group').forEach(el => {
            observer.observe(el);
        });

        // Image Slider Functionality
        let currentSlide = 1;
        const totalSlides = 3;
        let slideInterval;

        function showSlide(slideNumber) {
            // Use requestAnimationFrame for smooth transitions
            requestAnimationFrame(() => {
                // Hide all slides
                document.querySelectorAll('.hero-slide').forEach(slide => {
                    slide.style.opacity = '0';
                });
                
                // Show current slide
                const currentSlideElement = document.querySelector(`[data-slide="${slideNumber}"]`);
                if (currentSlideElement) {
                    currentSlideElement.style.opacity = '1';
                }
                
                // Update navigation dots - fix the selector
                document.querySelectorAll('.slider-dot').forEach(dot => {
                    dot.classList.remove('active');
                });
                const activeDot = document.querySelector(`.slider-dot[data-slide="${slideNumber}"]`);
                if (activeDot) {
                    activeDot.classList.add('active');
                }
                
                currentSlide = slideNumber;
            });
        }

        function nextSlide() {
            const next = currentSlide === totalSlides ? 1 : currentSlide + 1;
            showSlide(next);
        }

        function prevSlide() {
            const prev = currentSlide === 1 ? totalSlides : currentSlide - 1;
            showSlide(prev);
        }

        function startAutoSlide() {
            slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
        }

        function stopAutoSlide() {
            clearInterval(slideInterval);
        }

        // Typewriter Effect Function
        function typeWriter(element, text, speed = 100) {
            let i = 0;
            element.innerHTML = '';
            
            function type() {
                if (i < text.length) {
                    element.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(type, speed);
                }
            }
            type();
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize first slide
            showSlide(1);
            
            // Start auto-sliding
            startAutoSlide();
            
            // Start typewriter effect after a short delay
            setTimeout(() => {
                const typewriterElements = document.querySelectorAll('.typewriter-text');
                typewriterElements.forEach((element, index) => {
                    const text = element.getAttribute('data-text');
                    if (text) {
                        setTimeout(() => {
                            typeWriter(element, text, 80); // 80ms delay between characters
                        }, index * 1500); // 1.5 second delay between each element
                    }
                });
            }, 500);
            
            // Navigation dots
            document.querySelectorAll('.slider-dot').forEach(dot => {
                dot.addEventListener('click', function() {
                    const slideNumber = parseInt(this.getAttribute('data-slide'));
                    showSlide(slideNumber);
                    stopAutoSlide();
                    startAutoSlide(); // Restart auto-slide
                });
            });
            
            // Navigation arrows
            document.querySelector('.slider-nav-prev').addEventListener('click', function() {
                prevSlide();
                stopAutoSlide();
                startAutoSlide(); // Restart auto-slide
            });
            
            document.querySelector('.slider-nav-next').addEventListener('click', function() {
                nextSlide();
                stopAutoSlide();
                startAutoSlide(); // Restart auto-slide
            });
            
            // Pause auto-slide on hover
            const heroSection = document.querySelector('.hero-section');
            if (heroSection) {
                heroSection.addEventListener('mouseenter', stopAutoSlide);
                heroSection.addEventListener('mouseleave', startAutoSlide);
            }
        });
    </script>

    <style>
        .animate-fade-in {
            animation: fadeInUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
            will-change: opacity, transform;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Smooth scrolling for the entire page */
        html {
            scroll-behavior: smooth;
        }

        /* Reduce motion for users who prefer it */
        @media (prefers-reduced-motion: reduce) {
            .animate-fade-in {
                animation: none;
            }
            
            html {
                scroll-behavior: auto;
            }
        }

        .shadow-3xl {
            box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.25);
        }

        /* Typography System */
        .font-primary {
            font-family: 'Montserrat', system-ui, sans-serif;
        }
        
        .font-secondary {
            font-family: 'Montserrat', system-ui, sans-serif;
        }
        
        .font-accent {
            font-family: 'Montserrat', system-ui, sans-serif;
        }

        /* Consistent Button Styles */
        .btn-primary {
            @apply bg-seghana-orange text-white px-6 py-3 rounded-xl font-semibold hover:bg-orange-600 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 font-secondary;
        }
        
        .btn-secondary {
            @apply border-2 border-seghana-orange text-seghana-orange px-6 py-3 rounded-xl font-semibold hover:bg-seghana-orange hover:text-white transition-all duration-300 font-secondary;
        }

        /* Hero Slider Styles */
        .hero-slide {
            transition: opacity 1s ease-in-out;
        }

        .slider-dot.active {
            background-color: white !important;
            transform: scale(1.2);
        }

        .slider-dot:hover {
            transform: scale(1.1);
        }

        .slider-nav-prev:hover,
        .slider-nav-next:hover {
            transform: translateY(-50%) scale(1.1);
        }

        /* Smooth image transitions */
        .hero-slide img {
            transition: transform 8s ease-in-out;
        }

        .hero-slide:hover img {
            transform: scale(1.05);
        }

        /* Typewriter Effect */
        .typewriter-text {
            overflow: hidden;
            white-space: nowrap;
            animation: typewriter 3s steps(40, end);
            animation-fill-mode: forwards;
        }

        .typewriter-text:nth-child(1) {
            animation-delay: 0s;
        }

        .typewriter-text:nth-child(2) {
            animation-delay: 1.5s;
        }

        @keyframes typewriter {
            from {
                width: 0;
            }
            to {
                width: 100%;
            }
        }



        /* Responsive adjustments */
        @media (max-width: 768px) {
            .slider-nav-prev,
            .slider-nav-next {
                width: 3rem;
                height: 3rem;
            }
            
            .slider-nav-prev {
                left: 1rem;
            }
            
            .slider-nav-next {
                right: 1rem;
            }
        }
    </style>
</body>
</html>
