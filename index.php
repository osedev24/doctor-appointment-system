<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediBook - Doctor Appointment System</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

    <!-- Swiper JS -->
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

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
                    <a href="index.php" class="text-blue-600 font-semibold">Home</a>
                    <a href="about-us.php" class="text-gray-600 font-semibold hover:text-blue-600">About Us</a>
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
                    <a href="about-us.php" class="text-gray-700 font-medium hover:text-blue-600">About Us</a>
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
    <!-- Hero Section -->
    <section id="home">
      <div class="swiper myHeroSwiper">
        <div class="swiper-wrapper">

          <!-- Slide 1 -->
          <div class="swiper-slide relative text-white overflow-hidden">
            <img src="img/hospital.webp" alt="Online doctor consultation" class="absolute inset-0 w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 bg-black bg-opacity-60"></div>
            <div class="relative max-w-7xl mx-auto px-4 py-24 md:py-32 text-center">
              <h1 class="text-4xl md:text-6xl font-bold mb-6">Book Doctor Appointments Online</h1>
              <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto">
                Easy, fast, and secure platform to book medical appointments with qualified doctors.
              </p>
              <div class="flex flex-col sm:flex-row justify-center gap-4 sm:space-x-4">
                <a href="doctors.php" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 shadow-md">Find Doctors</a>
                <?php if(!isLoggedIn()): ?>
                  <a href="register.php" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600">
                    Sign Up Free
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Slide 2 -->
          <div class="swiper-slide relative text-white overflow-hidden">
            <img src="img/doctor1.webp" alt="Medical specialists" class="absolute inset-0 w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 bg-black bg-opacity-60"></div>
            <div class="relative max-w-7xl mx-auto px-4 py-24 md:py-32 text-center">
              <h1 class="text-4xl md:text-6xl font-bold mb-6">Connect with Specialists</h1>
              <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto">
                Choose from a wide range of medical experts across different specialties.
              </p>
              <a href="doctors.php" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 shadow-md">Browse Doctors</a>
            </div>
          </div>

          <!-- Slide 3 -->
          <div class="swiper-slide relative text-white overflow-hidden">
            <img src="img/nurses.jpg" alt="Manage appointments" class="absolute inset-0 w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 bg-black bg-opacity-60"></div>
            <div class="relative max-w-7xl mx-auto px-4 py-24 md:py-32 text-center">
              <h1 class="text-4xl md:text-6xl font-bold mb-6">Manage Appointments Easily</h1>
              <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto">
                View and manage your upcoming appointments all in one place.
              </p>
              <a href="dashboard.php" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-indigo-50 shadow-md">My Dashboard</a>
            </div>
          </div>

        </div>

        <!-- Navigation buttons -->
        <div class="swiper-button-next text-white"></div>
        <div class="swiper-button-prev text-white"></div>

        <!-- Pagination dots -->
        <div class="swiper-pagination"></div>
      </div>
    </section>

    <section id="about" class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-12 items-center">
        <div>
          <h2 class="text-3xl md:text-4xl font-bold text-blue-800 mb-4">About Virtuehospitals</h2>
          <p class="text-gray-600 mb-4">
            Virtuehospitals is a modern medical center dedicated to providing compassionate, patient-centered care.
            Our online appointment system makes it simple to connect with trusted physicians when you need them most.
          </p>
          <ul class="space-y-2 text-gray-600">
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
              <span>Experienced specialists across multiple departments</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
              <span>Short waiting times and efficient appointment management</span>
            </li>
            <li class="flex items-start">
              <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
              <span>Secure access to your appointment history</span>
            </li>
          </ul>
        </div>
        <div class="relative">
          <div class="rounded-3xl bg-blue-50 p-6 shadow-lg">
            <div class="flex items-center mb-4">
              <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                <i class="fas fa-hospital text-blue-600"></i>
              </div>
              <div>
                <p class="text-sm text-gray-500">Trusted by patients</p>
                <p class="text-lg font-semibold text-blue-800">24/7 Care Support</p>
              </div>
            </div>
            <p class="text-gray-600 mb-4">
              Our team is available round-the-clock to help you find the right doctor and schedule visits that fit your life.
            </p>
            <div class="grid grid-cols-3 gap-4 text-center">
              <div>
                <p class="text-2xl font-bold text-blue-700">50+</p>
                <p class="text-xs text-gray-500">Specialists</p>
              </div>
              <div>
                <p class="text-2xl font-bold text-blue-700">5K+</p>
                <p class="text-xs text-gray-500">Appointments</p>
              </div>
              <div>
                <p class="text-2xl font-bold text-blue-700">4.9</p>
                <p class="text-xs text-gray-500">Patient Rating</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section id="services" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-blue-800 mb-3">Our Services</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    A complete digital solution to manage your healthcare journey, from booking to follow-up.
                </p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center bg-white rounded-2xl shadow-sm p-8">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clock text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">24/7 Booking</h3>
                    <p class="text-gray-600">Book appointments anytime from anywhere using your phone or computer.</p>
                </div>
                <div class="text-center bg-white rounded-2xl shadow-sm p-8">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-md text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Qualified Doctors</h3>
                    <p class="text-gray-600">Experienced and certified healthcare professionals across specialties.</p>
                </div>
                <div class="text-center bg-white rounded-2xl shadow-sm p-8">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-alt text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Secure & Private</h3>
                    <p class="text-gray-600">Your health information is encrypted and handled with care.</p>
                </div>
            </div>

            <div class="mt-12 rounded-2xl bg-red-50 border border-red-100 p-6 md:p-8 flex flex-col md:flex-row items-start md:items-center gap-4">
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
                    For urgent or emergency medical cases, please call our 24/7 hotline immediately. Do not use the online booking system in life-threatening situations.
                </p>
            </div>
        </div>
    </section>

    <section id="news" class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
          <h2 class="text-3xl md:text-4xl font-bold text-blue-800 mb-3">Latest Health News</h2>
          <p class="text-gray-600 max-w-2xl mx-auto">
            Stay informed with the latest updates, health tips, and announcements from Virtuehospitals.
          </p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
          <article class="bg-gray-50 rounded-2xl p-6 shadow-sm">
            <p class="text-xs uppercase text-blue-600 font-semibold mb-2">Health Tip</p>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">How to Prepare for Your First Online Consultation</h3>
            <p class="text-gray-600 text-sm mb-4">
              Learn what information to have ready and how to get the most from your appointment.
            </p>
            <a href="#" class="text-blue-600 text-sm font-semibold hover:underline">Read more</a>
          </article>

          <article class="bg-gray-50 rounded-2xl p-6 shadow-sm">
            <p class="text-xs uppercase text-blue-600 font-semibold mb-2">Announcement</p>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">New Pediatric Clinic Now Available</h3>
            <p class="text-gray-600 text-sm mb-4">
              We have expanded our services to include a dedicated pediatric department for your little ones.
            </p>
            <a href="#" class="text-blue-600 text-sm font-semibold hover:underline">Read more</a>
          </article>

          <article class="bg-gray-50 rounded-2xl p-6 shadow-sm">
            <p class="text-xs uppercase text-blue-600 font-semibold mb-2">Update</p>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Extended Evening Appointment Hours</h3>
            <p class="text-gray-600 text-sm mb-4">
              Book appointments later in the day to better fit your work and family schedule.
            </p>
            <a href="#" class="text-blue-600 text-sm font-semibold hover:underline">Read more</a>
          </article>
        </div>
      </div>
    </section>

    <section id="contact" class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-12">
        <div>
          <h2 class="text-3xl md:text-4xl font-bold text-blue-800 mb-4">Contact Us</h2>
          <p class="text-gray-600 mb-6">
            Have questions or need help booking an appointment? Our support team is here to assist you.
          </p>
          <div class="space-y-4 text-gray-700">
            <p class="flex items-start">
              <i class="fas fa-location-dot text-blue-600 mt-1 mr-3"></i>
              <span>Virtuehospitals, 123 Health Avenue, City Name</span>
            </p>
            <p class="flex items-start">
              <i class="fas fa-phone text-blue-600 mt-1 mr-3"></i>
              <span>+123 456 7890</span>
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
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6">
          <h3 class="text-xl font-semibold text-gray-800 mb-4">Send us a message</h3>
          <form action="#" method="post" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
              <input type="text" name="name" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="John Doe">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
              <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="you@example.com">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
              <input type="text" name="subject" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Appointment enquiry">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
              <textarea name="message" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Write your message here"></textarea>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700">
              Send Message
            </button>
          </form>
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
  const swiper = new Swiper(".myHeroSwiper", {
    loop: true,
    speed: 1000, // smooth transition speed
    autoplay: {
      delay: 4000,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    effect: "fade",
    fadeEffect: {
      crossFade: true, // ✅ This fixes the glitch
    },
  });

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