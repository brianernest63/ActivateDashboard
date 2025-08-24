<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEGHANA - Skills Enhancement Ghana</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'seghana-orange': '#FF6B35',
                        'seghana-dark': '#1F2937'
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-bold text-seghana-orange">SEGHANA</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="https://seghana.net" target="_blank" class="text-gray-700 hover:text-seghana-orange transition-colors">
                        <i class="fas fa-external-link-alt mr-2"></i>Visit Website
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-seghana-orange to-orange-600 text-white">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Social Enterprise Ghana
                </h1>
                <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
                    Empowering Ghana's youth with practical skills and opportunities for sustainable development
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="auth/register.php" class="bg-white text-seghana-orange px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition-colors shadow-lg">
                        <i class="fas fa-user-plus mr-2"></i>Register as Learner
                    </a>
                    <a href="auth/login.php" class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-white hover:text-seghana-orange transition-colors">
                        <i class="fas fa-sign-in-alt mr-2"></i>Staff Login
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Why Choose SEGHANA?
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    We provide comprehensive training programs designed to meet the needs of Ghana's growing economy
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-seghana-orange rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-graduation-cap text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Quality Training</h3>
                    <p class="text-gray-600">Industry-standard courses taught by experienced professionals</p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-seghana-orange rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-briefcase text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Job Placement</h3>
                    <p class="text-gray-600">Direct connections to employers and career opportunities</p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-seghana-orange rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Community Support</h3>
                    <p class="text-gray-600">Join a network of learners and professionals across Ghana</p>
                </div>

                <!-- Feature 4 -->
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-seghana-orange rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-certificate text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Certification</h3>
                    <p class="text-gray-600">Recognized certificates upon successful completion</p>
                </div>

                <!-- Feature 5 -->
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-seghana-orange rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clock text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Flexible Learning</h3>
                    <p class="text-gray-600">Programs designed to fit your schedule and commitments</p>
                </div>

                <!-- Feature 6 -->
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-seghana-orange rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-hand-holding-heart text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Support Services</h3>
                    <p class="text-gray-600">Comprehensive support including stipends and resources</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Courses Preview -->
    <div class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Available Courses
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Choose from our diverse range of skill-building programs
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-tractor text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Agric Mechanization</h3>
                    <p class="text-gray-600 text-sm mb-3">6 months • Agricultural equipment operation</p>
                    <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Available</span>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-code text-purple-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Software Development</h3>
                    <p class="text-gray-600 text-sm mb-3">8 months • Web and mobile development</p>
                    <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Available</span>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-seedling text-yellow-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Cashew Farming</h3>
                    <p class="text-gray-600 text-sm mb-3">4 months • Cultivation and processing</p>
                    <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Available</span>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-apple-alt text-red-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Mango Cultivation</h3>
                    <p class="text-gray-600 text-sm mb-3">4 months • Value addition techniques</p>
                    <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Available</span>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-fire text-gray-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Welding & Fabrication</h3>
                    <p class="text-gray-600 text-sm mb-3">6 months • Metal working skills</p>
                    <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Available</span>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-leaf text-orange-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Oil Palm</h3>
                    <p class="text-gray-600 text-sm mb-3">5 months • Cultivation and processing</p>
                    <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Available</span>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="py-20 bg-seghana-orange">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                Ready to Transform Your Future?
            </h2>
            <p class="text-xl text-orange-100 mb-8">
                Join thousands of successful learners who have already taken the first step towards a brighter future
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="auth/register.php" class="bg-white text-seghana-orange px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition-colors shadow-lg">
                    <i class="fas fa-rocket mr-2"></i>Start Your Journey
                </a>
                <a href="auth/login.php" class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-white hover:text-seghana-orange transition-colors">
                    <i class="fas fa-user-tie mr-2"></i>Staff Access
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold text-seghana-orange mb-4">SEGHANA</h3>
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
        // Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
