<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Virtuehospitals</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <img src="img/IMG-20230311-WA0001-1.jpg" class="h-10 w-10 rounded-full object-cover" alt="Logo">
                    <span class="text-xl font-bold text-blue-800">Virtuehospitals</span>
                </div>

                <div class="hidden md:flex space-x-8">
                    <a href="index.php#home" class="text-gray-600 font-semibold hover:text-blue-600">Home</a>
                    <a href="about-us.php" class="text-blue-600 font-semibold">About Us</a>
                    <a href="services.php" class="text-gray-600 font-semibold hover:text-blue-600">Our Services</a>
                    <a href="news-update.php" class="text-gray-600 font-semibold hover:text-blue-600">News Update</a>
                    <a href="doctors.php" class="text-gray-600 font-semibold hover:text-blue-600">Physicians</a>
                    <a href="contact.php" class="text-gray-600 font-semibold hover:text-blue-600">Contact Us</a>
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
                    <a href="about-us.php" class="text-blue-600 font-medium">About Us</a>
                    <a href="services.php" class="text-gray-700 font-medium hover:text-blue-600">Our Services</a>
                    <a href="news-update.php" class="text-gray-700 font-medium hover:text-blue-600">News Update</a>
                    <a href="doctors.php" class="text-gray-700 font-medium hover:text-blue-600">Physicians</a>
                    <a href="contact.php" class="text-gray-700 font-medium hover:text-blue-600">Contact Us</a>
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
                    <p class="uppercase text-xs tracking-widest text-blue-100 mb-3">About Virtuehospitals</p>
                    <h1 class="text-3xl md:text-5xl font-bold mb-4">Compassionate Care, Powered by Technology</h1>
                    <p class="text-blue-50 text-sm md:text-base mb-6">
                        Virtuehospitals combines modern medical expertise with a seamless online appointment system,
                        ensuring that patients receive timely, reliable, and personalized care.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="doctors.php" class="bg-white text-blue-700 px-6 py-2 rounded-lg font-semibold text-sm hover:bg-blue-50">Meet Our Doctors</a>
                        <a href="index.php#services" class="border border-blue-100 text-white px-6 py-2 rounded-lg text-sm hover:bg-white hover:text-blue-700">View Our Services</a>
                    </div>
                </div>
                <div class="bg-white bg-opacity-95 rounded-3xl p-6 md:p-8 shadow-2xl border border-blue-200">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                            <i class="fas fa-heart-pulse text-2xl text-blue-700"></i>
                        </div>
                        <div>
                            <p class="text-blue-700 text-xs uppercase tracking-wide">Our Promise</p>
                            <p class="font-semibold text-gray-900">Patient-first, always.</p>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">
                        From the moment you book an appointment to post-visit follow-up, our focus is your safety,
                        comfort, and recovery.
                    </p>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <p class="text-xl font-bold text-blue-800">15+</p>
                            <p class="text-xs text-gray-500">Years of care</p>
                        </div>
                        <div>
                            <p class="text-xl font-bold text-blue-800">50+</p>
                            <p class="text-xs text-gray-500">Specialists</p>
                        </div>
                        <div>
                            <p class="text-xl font-bold text-blue-800">4.9/5</p>
                            <p class="text-xs text-gray-500">Patient rating</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Story & Mission -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-12 items-start">
                <div>
                    <h2 class="text-3xl font-bold text-blue-800 mb-4">Our Story</h2>
                    <p class="text-gray-600 mb-4">
                        Virtuehospitals was founded on a simple belief: high-quality healthcare should be
                        accessible, organized, and stress-free. We saw how long queues, lost paper records,
                        and unclear scheduling could delay critical care.
                    </p>
                    <p class="text-gray-600 mb-4">
                        By integrating an online appointment system with our hospital workflows, we help patients
                        see the right specialist at the right time, while giving doctors the information they
                        need to provide precise, evidence-based treatment.
                    </p>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-blue-800 mb-4">Our Mission & Vision</h2>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <span><strong>Mission:</strong> Deliver safe, timely, and compassionate medical care through
                            a patient-centered, technology-enabled experience.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <span><strong>Vision:</strong> Become the most trusted digital-enabled hospital in our region,
                            where every visit is efficient and every patient feels heard.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <span><strong>Values:</strong> Integrity, empathy, clinical excellence, and continuous improvement.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Care Approach -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold text-blue-800 mb-3">How We Care for You</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto text-sm md:text-base">
                        From your first click to your recovery, our clinical and digital teams work together
                        to make every step clear and coordinated.
                    </p>
                </div>

                <div class="grid md:grid-cols-4 gap-6">
                    <div class="bg-white rounded-2xl shadow-sm p-6 flex flex-col items-start">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mb-3">
                            <span class="text-blue-700 font-semibold">1</span>
                        </div>
                        <h3 class="font-semibold text-gray-800 mb-2">Book</h3>
                        <p class="text-gray-600 text-sm">Choose your doctor, date, and time online with just a few clicks.</p>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm p-6 flex flex-col items-start">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mb-3">
                            <span class="text-blue-700 font-semibold">2</span>
                        </div>
                        <h3 class="font-semibold text-gray-800 mb-2">Prepare</h3>
                        <p class="text-gray-600 text-sm">Receive reminders and pre-visit instructions so you arrive ready.</p>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm p-6 flex flex-col items-start">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mb-3">
                            <span class="text-blue-700 font-semibold">3</span>
                        </div>
                        <h3 class="font-semibold text-gray-800 mb-2">Consult</h3>
                        <p class="text-gray-600 text-sm">Meet with your physician in a clean, well-equipped environment.</p>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm p-6 flex flex-col items-start">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mb-3">
                            <span class="text-blue-700 font-semibold">4</span>
                        </div>
                        <h3 class="font-semibold text-gray-800 mb-2">Follow Up</h3>
                        <p class="text-gray-600 text-sm">Schedule follow-up visits and track your appointments in one place.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats & Safety -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-blue-800 mb-4">Clinical Quality & Patient Safety</h2>
                    <p class="text-gray-600 mb-4">
                        Our multidisciplinary team regularly reviews treatment protocols, infection control
                        measures, and patient feedback to ensure we meet the highest standards of care.
                    </p>
                    <ul class="space-y-2 text-gray-600 text-sm">
                        <li class="flex items-start">
                            <i class="fas fa-shield-heart text-blue-600 mt-1 mr-2"></i>
                            <span>Strict adherence to international clinical guidelines and safety protocols.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-syringe text-blue-600 mt-1 mr-2"></i>
                            <span>Up-to-date vaccination and infection-prevention programs.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-file-medical text-blue-600 mt-1 mr-2"></i>
                            <span>Secure digital records to keep your medical history organized and accessible.</span>
                        </li>
                    </ul>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-blue-50 rounded-2xl p-5 text-center">
                        <p class="text-2xl font-bold text-blue-800 mb-1">20K+</p>
                        <p class="text-xs text-gray-600">Appointments managed</p>
                    </div>
                    <div class="bg-blue-50 rounded-2xl p-5 text-center">
                        <p class="text-2xl font-bold text-blue-800 mb-1">95%</p>
                        <p class="text-xs text-gray-600">On-time consultations</p>
                    </div>
                    <div class="bg-blue-50 rounded-2xl p-5 text-center">
                        <p class="text-2xl font-bold text-blue-800 mb-1">30+</p>
                        <p class="text-xs text-gray-600">Medical departments</p>
                    </div>
                    <div class="bg-blue-50 rounded-2xl p-5 text-center">
                        <p class="text-2xl font-bold text-blue-800 mb-1">24/7</p>
                        <p class="text-xs text-gray-600">Emergency support</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Highlight -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-10 gap-4">
                    <div>
                        <h2 class="text-3xl font-bold text-blue-800 mb-2">Meet Our Medical Team</h2>
                        <p class="text-gray-600 max-w-xl text-sm md:text-base">
                            Our physicians, nurses, and support staff work together to provide coordinated,
                            holistic care for every patient.
                        </p>
                    </div>
                    <div>
                        <a href="doctors.php" class="inline-flex items-center text-sm font-semibold text-blue-700 hover:text-blue-900">
                            View full physicians list
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-2xl shadow-sm p-6 flex flex-col items-center text-center">
                        <div class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center mb-3">
                            <i class="fas fa-user-md text-3xl text-blue-700"></i>
                        </div>
                        <p class="font-semibold text-gray-800">Consultant Physicians</p>
                        <p class="text-xs text-gray-500 mb-2">Internal medicine & specialties</p>
                        <p class="text-gray-600 text-sm">Experienced doctors providing diagnosis, treatment, and ongoing management of chronic conditions.</p>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm p-6 flex flex-col items-center text-center">
                        <div class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center mb-3">
                            <i class="fas fa-user-nurse text-3xl text-blue-700"></i>
                        </div>
                        <p class="font-semibold text-gray-800">Nursing Team</p>
                        <p class="text-xs text-gray-500 mb-2">24/7 bedside care</p>
                        <p class="text-gray-600 text-sm">Highly trained nurses ensuring comfort, safety, and continuous monitoring.</p>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm p-6 flex flex-col items-center text-center">
                        <div class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center mb-3">
                            <i class="fas fa-laptop-medical text-3xl text-blue-700"></i>
                        </div>
                        <p class="font-semibold text-gray-800">Digital Care Team</p>
                        <p class="text-xs text-gray-500 mb-2">Appointment & IT support</p>
                        <p class="text-gray-600 text-sm">Specialists who maintain our appointment system and help patients navigate online services.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call to action -->
        <section class="py-12 bg-blue-700">
            <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold text-white mb-2">Ready to book your appointment?</h2>
                    <p class="text-blue-100 text-sm md:text-base">Find the right doctor and choose a time that fits your schedule in just a few clicks.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="doctors.php" class="bg-white text-blue-700 px-6 py-2 rounded-lg font-semibold text-sm hover:bg-blue-50">Find a Doctor</a>
                    <a href="index.php#contact" class="border border-blue-100 text-white px-6 py-2 rounded-lg text-sm hover:bg-white hover:text-blue-700">Contact Support</a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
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
