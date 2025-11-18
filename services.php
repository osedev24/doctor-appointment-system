<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - Virtuehospitals</title>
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
                    <a href="services.php" class="text-blue-600 font-semibold">Our Services</a>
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
                    <a href="about-us.php" class="text-gray-700 font-medium hover:text-blue-600">About Us</a>
                    <a href="services.php" class="text-blue-600 font-medium">Our Services</a>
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
        <section class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 text-white">
            <div class="max-w-7xl mx-auto px-4 py-16 md:py-24 grid md:grid-cols-2 gap-10 items-center">
                <div>
                    <p class="uppercase text-xs tracking-widest text-blue-100 mb-3">Our Services</p>
                    <h1 class="text-3xl md:text-5xl font-bold mb-4">Comprehensive Medical Care Under One Roof</h1>
                    <p class="text-blue-50 text-sm md:text-base mb-6">
                        From routine check-ups to specialized treatments, Virtuehospitals offers a full range
                        of medical services designed around your health needs.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="doctors.php" class="bg-white text-blue-700 px-6 py-2 rounded-lg font-semibold text-sm hover:bg-blue-50">Book a Consultation</a>
                        <a href="#services-list" class="border border-blue-100 text-white px-6 py-2 rounded-lg text-sm hover:bg-white hover:text-blue-700">Explore Services</a>
                    </div>
                </div>
                <div class="bg-white bg-opacity-95 rounded-3xl p-6 md:p-8 shadow-2xl border border-blue-200">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-xl font-bold text-blue-800">24/7</p>
                            <p class="text-xs text-gray-500">Emergency Care</p>
                        </div>
                        <div>
                            <p class="text-xl font-bold text-blue-800">30+</p>
                            <p class="text-xs text-gray-500">Specialty Clinics</p>
                        </div>
                        <div>
                            <p class="text-xl font-bold text-blue-800">20K+</p>
                            <p class="text-xs text-gray-500">Appointments</p>
                        </div>
                        <div>
                            <p class="text-xl font-bold text-blue-800">4.9/5</p>
                            <p class="text-xs text-gray-500">Patient Rating</p>
                        </div>
                    </div>
                    <p class="mt-4 text-gray-600 text-sm">
                        Our clinical and digital teams collaborate to make sure every visit is safe, efficient,
                        and focused on your recovery.
                    </p>
                </div>
            </div>
        </section>

        <section id="services-list" class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold text-blue-800 mb-3">Core Medical Services</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto text-sm md:text-base">
                        We provide a wide range of services to support your health at every stage of life.
                        Our physicians and nurses work closely together to deliver coordinated care.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-gray-50 rounded-2xl p-6 shadow-sm flex flex-col">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mb-3">
                            <i class="fas fa-stethoscope text-blue-700 text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2">Outpatient Clinics</h3>
                        <p class="text-gray-600 text-sm mb-3 flex-1">
                            Consult with general practitioners and specialists for routine check-ups, chronic disease
                            management, and follow-up visits.
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-6 shadow-sm flex flex-col">
                        <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mb-3">
                            <i class="fas fa-truck-medical text-red-600 text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2">Emergency & Acute Care</h3>
                        <p class="text-gray-600 text-sm mb-3 flex-1">
                            24/7 emergency services for urgent and life-threatening conditions, with rapid triage
                            and immediate medical attention.
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-6 shadow-sm flex flex-col">
                        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center mb-3">
                            <i class="fas fa-flask text-green-600 text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2">Diagnostics & Imaging</h3>
                        <p class="text-gray-600 text-sm mb-3 flex-1">
                            Laboratory tests, ultrasound, X-ray, and other imaging services to support accurate
                            diagnosis and treatment.
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-6 shadow-sm flex flex-col">
                        <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center mb-3">
                            <i class="fas fa-bed-pulse text-purple-600 text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2">Inpatient & Surgical Care</h3>
                        <p class="text-gray-600 text-sm mb-3 flex-1">
                            Hospital admissions, pre- and post-operative care, and a range of surgical procedures
                            performed by experienced teams.
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-6 shadow-sm flex flex-col">
                        <div class="w-12 h-12 rounded-full bg-pink-100 flex items-center justify-center mb-3">
                            <i class="fas fa-baby text-pink-600 text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2">Maternity & Child Health</h3>
                        <p class="text-gray-600 text-sm mb-3 flex-1">
                            Antenatal clinics, safe deliveries, postnatal care, and pediatric services for newborns
                            and children.
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-6 shadow-sm flex flex-col">
                        <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center mb-3">
                            <i class="fas fa-video text-indigo-600 text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2">Telemedicine & Follow-up</h3>
                        <p class="text-gray-600 text-sm mb-3 flex-1">
                            Remote consultations and follow-up visits for stable patients who prefer not to travel
                            to the hospital.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-12 items-start">
                <div>
                    <h2 class="text-3xl font-bold text-blue-800 mb-3">Specialty Clinics</h2>
                    <p class="text-gray-600 text-sm md:text-base mb-4">
                        Our specialists provide focused care across multiple disciplines. You can book appointments
                        directly with the clinic best suited to your condition.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">Cardiology</span>
                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">Pediatrics</span>
                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">Obstetrics & Gynecology</span>
                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">Orthopedics</span>
                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">Internal Medicine</span>
                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">Dermatology</span>
                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">ENT</span>
                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">Neurology</span>
                    </div>
                    <p class="text-gray-600 text-sm">
                        If you are unsure which clinic to choose, our front desk and digital care team can guide
                        you based on your symptoms.
                    </p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">How to Book a Service</h3>
                    <ol class="list-decimal list-inside space-y-2 text-gray-600 text-sm mb-4">
                        <li>Visit the <span class="font-semibold">Physicians</span> page and choose a doctor or specialty.</li>
                        <li>Select an available date and time that suits your schedule.</li>
                        <li>Log in or create an account to confirm your appointment.</li>
                        <li>Check your email or dashboard for confirmation and visit details.</li>
                    </ol>
                    <h3 class="text-sm font-semibold text-gray-900 mb-2">What to Bring</h3>
                    <ul class="list-disc list-inside space-y-1 text-gray-600 text-sm">
                        <li>Any previous medical reports or prescriptions.</li>
                        <li>Your current medication list.</li>
                        <li>Identification card and insurance details (if applicable).</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="py-12 bg-white">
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
                        For urgent or life-threatening medical conditions, please call our emergency hotline
                        immediately or visit the nearest emergency department. Do not rely on online bookings
                        in emergencies.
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
