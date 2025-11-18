<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Virtuehospitals</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <img src="img/IMG-20230311-WA0001-1.jpg" class="h-10 w-10 rounded-full object-cover" alt="Logo">
                    <span class="text-xl font-bold text-blue-800">Virtuehospitals</span>
                </div>

                <div class="hidden md:flex space-x-8">
                    <a href="index.php#home" class="text-gray-600 font-semibold hover:text-blue-600">Home</a>
                    <a href="about-us.php" class="text-gray-600 font-semibold hover:text-blue-600">About Us</a>
                    <a href="services.php" class="text-gray-600 font-semibold hover:text-blue-600">Our Services</a>
                    <a href="news-update.php" class="text-gray-600 font-semibold hover:text-blue-600">News Update</a>
                    <a href="doctors.php" class="text-gray-600 font-semibold hover:text-blue-600">Physicians</a>
                    <a href="contact.php" class="text-blue-600 font-semibold">Contact Us</a>
                </div>

                <div class="flex items-center space-x-4">
                    <?php if(isLoggedIn()): ?>
                        <?php if(isAdmin()): ?>
                            <a href="admin/index.php" class="hidden sm:inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                Admin Panel
                            </a>
                        <?php else: ?>
                            <a href="dashboard.php" class="hidden sm:inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                Dashboard
                            </a>
                        <?php endif; ?>
                        <a href="logout.php" class="hidden sm:inline-block text-gray-600 hover:text-blue-600">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="hidden sm:inline-block text-gray-600 hover:text-blue-600">Login</a>
                        <a href="register.php" class="hidden sm:inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Sign Up
                        </a>
                    <?php endif; ?>

                    <button id="mobile-menu-toggle" class="md:hidden text-gray-700 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            <div id="mobile-menu" class="md:hidden hidden border-t border-gray-200 py-3 space-y-2">
                <div class="flex flex-col space-y-2">
                    <a href="index.php" class="text-gray-700 font-medium hover:text-blue-600">Home</a>
                    <a href="about-us.php" class="text-gray-700 font-medium hover:text-blue-600">About Us</a>
                    <a href="services.php" class="text-gray-700 font-medium hover:text-blue-600">Our Services</a>
                    <a href="news-update.php" class="text-gray-700 font-medium hover:text-blue-600">News Update</a>
                    <a href="doctors.php" class="text-gray-700 font-medium hover:text-blue-600">Physicians</a>
                    <a href="contact.php" class="text-blue-600 font-medium">Contact Us</a>
                </div>

                <div class="mt-3 flex flex-wrap gap-2">
                    <?php if(isLoggedIn()): ?>
                        <?php if(isAdmin()): ?>
                            <a href="admin/index.php" class="w-full text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                Admin Panel
                            </a>
                        <?php else: ?>
                            <a href="dashboard.php" class="w-full text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                Dashboard
                            </a>
                        <?php endif; ?>
                        <a href="logout.php" class="w-full text-center text-gray-600 hover:text-blue-600">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="w-full text-center text-gray-600 hover:text-blue-600">Login</a>
                        <a href="register.php" class="w-full text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Sign Up
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1">
        <!-- Hero / Intro -->
        <section class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 text-white">
            <div class="max-w-7xl mx-auto px-4 py-16 md:py-24 grid md:grid-cols-2 gap-10 items-center">
                <div>
                    <p class="uppercase text-xs tracking-widest text-blue-100 mb-3">Contact Virtuehospitals</p>
                    <h1 class="text-3xl md:text-5xl font-bold mb-4">We are here to help you</h1>
                    <p class="text-blue-50 text-sm md:text-base mb-6">
                        Reach out to us for appointment support, medical enquiries, or feedback about your visit.
                        Our team will do their best to respond as quickly as possible.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="#contact-details" class="bg-white text-blue-700 px-6 py-2 rounded-lg font-semibold text-sm hover:bg-blue-50">View Contact Details</a>
                        <a href="#contact-form" class="border border-blue-100 text-white px-6 py-2 rounded-lg text-sm hover:bg-white hover:text-blue-700">Send a Message</a>
                    </div>
                </div>
                <div class="bg-white bg-opacity-95 rounded-3xl p-6 md:p-8 shadow-2xl border border-blue-200">
                    <h2 class="text-xl font-semibold text-gray-900 mb-3">When to contact us</h2>
                    <ul class="text-gray-700 text-sm space-y-2 mb-4">
                        <li class="flex items-start">
                            <i class="fas fa-calendar-check text-blue-600 mt-1 mr-2"></i>
                            <span>Questions about booking, rescheduling, or cancelling appointments.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-file-medical text-blue-600 mt-1 mr-2"></i>
                            <span>Clarifications about prescriptions, test results, or referrals.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-comment-medical text-blue-600 mt-1 mr-2"></i>
                            <span>Feedback to help us improve your experience at Virtuehospitals.</span>
                        </li>
                    </ul>
                    <p class="text-xs text-gray-500">
                        For life-threatening emergencies, please use the emergency hotline or go directly to the
                        nearest emergency department. Do not rely on online forms.
                    </p>
                </div>
            </div>
        </section>

        <!-- Contact details + form -->
        <section id="contact-details" class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-12">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-blue-800 mb-4">Get in touch</h2>
                    <p class="text-gray-600 mb-6 text-sm md:text-base">
                        You can contact us by phone, email, or by sending a message through the form. Our support
                        team is available during working hours to assist you.
                    </p>
                    <div class="space-y-4 text-gray-700">
                        <p class="flex items-start">
                            <i class="fas fa-location-dot text-blue-600 mt-1 mr-3"></i>
                            <span>Virtuehospitals, 123 Health Avenue, City Name</span>
                        </p>
                        <p class="flex items-start">
                            <i class="fas fa-phone text-blue-600 mt-1 mr-3"></i>
                            <span>+123 456 7890 (General enquiries)</span>
                        </p>
                        <p class="flex items-start">
                            <i class="fas fa-envelope text-blue-600 mt-1 mr-3"></i>
                            <span>support@virtuehospitals.com</span>
                        </p>
                        <p class="flex items-start">
                            <i class="fas fa-clock text-blue-600 mt-1 mr-3"></i>
                            <span>Mon - Sat: 8:00 AM - 8:00 PM</span>
                        </p>
                    </div>

                    <div class="mt-8">
                        <h3 class="text-sm font-semibold text-gray-900 mb-2">Location map (placeholder)</h3>
                        <div class="w-full h-56 md:h-64 rounded-2xl border border-gray-200 bg-gray-100 flex items-center justify-center text-gray-400 text-xs">
                            Map integration can be placed here (e.g., Google Maps iframe)
                        </div>
                    </div>
                </div>

                <div id="contact-form" class="bg-gray-50 rounded-2xl shadow-sm p-6 md:p-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Send us a message</h3>
                    <form action="#" method="post" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input type="text" name="name" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="John Doe" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="you@example.com" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone (optional)</label>
                            <input type="text" name="phone" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="+123 456 7890">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                            <input type="text" name="subject" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Appointment enquiry" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                            <textarea name="message" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Write your message here" required></textarea>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700">
                            Send Message
                        </button>
                        <p class="text-xs text-gray-500 mt-2">
                            Note: This form does not transmit medical emergencies. For urgent issues, please use the
                            emergency hotline.
                        </p>
                    </form>
                </div>
            </div>
        </section>

        <!-- Emergency note -->
        <section class="py-12 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4">
                <div class="mt-2 rounded-2xl bg-red-50 border border-red-100 p-6 md:p-8 flex flex-col md:flex-row items-start md:items-center gap-4">
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mr-3">
                            <i class="fas fa-phone-volume text-red-600 text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-xs uppercase font-semibold text-red-500 tracking-wide">Emergency Hotline</p>
                            <p class="text-lg md:text-xl font-bold text-red-700">Call +123 456 7890</p>
                        </div>
                    </div>
                    <p class="text-gray-700 md:ml-auto text-sm md:text-base">
                        For urgent or life-threatening symptoms such as chest pain, difficulty breathing, confusion,
                        severe bleeding, or loss of consciousness, please call the emergency hotline immediately or
                        go to the nearest emergency department.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2025 MediBook. All rights reserved.</p>
        </div>
    </footer>

    <script>
        const mobileToggle = document.getElementById("mobile-menu-toggle");
        const mobileMenu = document.getElementById("mobile-menu");

        if (mobileToggle && mobileMenu) {
            mobileToggle.addEventListener("click", () => {
                mobileMenu.classList.toggle("hidden");
            });
        }
    </script>
</body>
</html>
