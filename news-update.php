<?php
require_once 'includes/config.php';

// Fetch live outbreak data (example: COVID-19 by country) from a public API
$outbreakData = [];
$outbreakError = null;

try {
    $apiUrl = 'https://disease.sh/v3/covid-19/countries?sort=cases'; // Public, no API key required

    if (function_exists('curl_init')) {
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $response = curl_exec($ch);
        if ($response === false) {
            $outbreakError = 'Unable to load live outbreak data at the moment.';
        } else {
            $decoded = json_decode($response, true);
            if (is_array($decoded)) {
                // Limit to top 6 countries by cases for display
                $outbreakData = array_slice($decoded, 0, 6);
            } else {
                $outbreakError = 'Unexpected data format from outbreak API.';
            }
        }
        curl_close($ch);
    } else {
        // Fallback using file_get_contents if CURL is not available
        $response = @file_get_contents($apiUrl);
        if ($response === false) {
            $outbreakError = 'Unable to load live outbreak data at the moment.';
        } else {
            $decoded = json_decode($response, true);
            if (is_array($decoded)) {
                $outbreakData = array_slice($decoded, 0, 6);
            } else {
                $outbreakError = 'Unexpected data format from outbreak API.';
            }
        }
    }
} catch (Exception $e) {
    $outbreakError = 'Error while loading outbreak data.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News & Health Updates - Virtuehospitals</title>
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
                    <a href="news-update.php" class="text-blue-600 font-semibold">News Update</a>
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
                    <a href="news-update.php" class="text-blue-600 font-medium">News Update</a>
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
        <!-- Hero -->
        <section class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 text-white">
            <div class="max-w-7xl mx-auto px-4 py-16 md:py-24 grid md:grid-cols-2 gap-10 items-center">
                <div>
                    <p class="uppercase text-xs tracking-widest text-blue-100 mb-3">News & Health Alerts</p>
                    <h1 class="text-3xl md:text-5xl font-bold mb-4">Disease Outbreaks & Prevention Updates</h1>
                    <p class="text-blue-50 text-sm md:text-base mb-6">
                        Stay informed about current disease trends, outbreaks, and practical steps you can take
                        to protect yourself and your family.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="#outbreaks" class="bg-white text-blue-700 px-6 py-2 rounded-lg font-semibold text-sm hover:bg-blue-50">View Outbreak Data</a>
                        <a href="#prevention" class="border border-blue-100 text-white px-6 py-2 rounded-lg text-sm hover:bg-white hover:text-blue-700">See Prevention Tips</a>
                    </div>
                </div>
                <div class="bg-white bg-opacity-95 rounded-3xl p-6 md:p-8 shadow-2xl border border-blue-200">
                    <h2 class="text-xl font-semibold text-gray-900 mb-3">Important Reminder</h2>
                    <p class="text-gray-700 text-sm mb-3">
                        Information on this page is for general awareness only and does not replace consultation
                        with a qualified healthcare professional.
                    </p>
                    <ul class="text-gray-600 text-sm space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-circle-exclamation text-yellow-500 mt-1 mr-2"></i>
                            <span>Always follow guidance from local health authorities and your doctor.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-shield-heart text-blue-600 mt-1 mr-2"></i>
                            <span>Vaccination, hand hygiene, and early medical care are key to preventing severe illness.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-phone text-green-600 mt-1 mr-2"></i>
                            <span>If you have concerning symptoms, contact a healthcare provider promptly.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Live outbreak data -->
        <section id="outbreaks" class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
                    <div>
                        <h2 class="text-3xl font-bold text-blue-800 mb-2">Global COVID-19 Snapshot</h2>
                        <p class="text-gray-600 text-sm md:text-base">
                            The data below is fetched from a public health data API (disease.sh) and focuses on
                            countries with the highest case counts. Figures are approximate and may change rapidly.
                        </p>
                    </div>
                    <div class="text-xs text-gray-500">
                        <p>Source: <a href="https://disease.sh" class="underline" target="_blank" rel="noopener noreferrer">disease.sh API</a></p>
                    </div>
                </div>

                <?php if ($outbreakError): ?>
                    <div class="rounded-2xl bg-yellow-50 border border-yellow-200 p-4 text-sm text-yellow-800">
                        <p class="font-semibold mb-1">Live data unavailable</p>
                        <p><?php echo htmlspecialchars($outbreakError); ?> Please check back later or consult official
                        public health websites for the latest updates.</p>
                    </div>
                <?php elseif (empty($outbreakData)): ?>
                    <div class="rounded-2xl bg-yellow-50 border border-yellow-200 p-4 text-sm text-yellow-800">
                        <p class="font-semibold mb-1">No outbreak data available</p>
                        <p>We could not retrieve any data at this time. Please try again later.</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto bg-gray-50 rounded-2xl shadow-sm">
                        <table class="min-w-full text-sm">
                            <thead class="bg-blue-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700">Country</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-700">Total Cases</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-700">New Cases</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-700">Active</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-700">Deaths</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($outbreakData as $country): ?>
                                    <tr class="border-t border-gray-100 hover:bg-white">
                                        <td class="px-4 py-3 flex items-center gap-2">
                                            <?php if (!empty($country['countryInfo']['flag'])): ?>
                                                <img src="<?php echo htmlspecialchars($country['countryInfo']['flag']); ?>" alt="Flag" class="w-5 h-3 object-cover rounded-sm">
                                            <?php endif; ?>
                                            <span class="text-gray-800 font-medium"><?php echo htmlspecialchars($country['country'] ?? ''); ?></span>
                                        </td>
                                        <td class="px-4 py-3 text-right text-gray-800"><?php echo number_format($country['cases'] ?? 0); ?></td>
                                        <td class="px-4 py-3 text-right text-gray-800"><?php echo number_format($country['todayCases'] ?? 0); ?></td>
                                        <td class="px-4 py-3 text-right text-gray-800"><?php echo number_format($country['active'] ?? 0); ?></td>
                                        <td class="px-4 py-3 text-right text-gray-800"><?php echo number_format($country['deaths'] ?? 0); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-4 text-xs text-gray-500">
                        Note: Data is provided as-is from the external API and may not reflect the very latest counts.
                        For critical decisions, always rely on national or WHO reports.
                    </p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Disease information & prevention tips -->
        <section id="prevention" class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold text-blue-800 mb-3">Disease Focus & Prevention</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto text-sm md:text-base">
                        Below are examples of common diseases and general prevention measures. Always follow
                        guidance from your local health authorities for specific outbreaks.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- COVID-19 -->
                    <article class="bg-white rounded-2xl shadow-sm p-6 flex flex-col">
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                <i class="fas fa-virus-covid text-blue-700"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">COVID-19</h3>
                                <p class="text-xs text-gray-500">Respiratory viral infection</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm mb-3 flex-1">
                            Spread mainly through respiratory droplets when an infected person coughs, sneezes,
                            or talks, especially in crowded indoor spaces.
                        </p>
                        <h4 class="text-xs font-semibold text-gray-800 mb-1">Key prevention tips:</h4>
                        <ul class="list-disc list-inside text-gray-600 text-xs space-y-1">
                            <li>Stay up to date with recommended COVID-19 vaccinations.</li>
                            <li>Stay home and get tested if you develop fever, cough, or breathing difficulty.</li>
                            <li>Improve ventilation or wear a mask in crowded or poorly ventilated indoor spaces.</li>
                        </ul>
                    </article>

                    <!-- Influenza -->
                    <article class="bg-white rounded-2xl shadow-sm p-6 flex flex-col">
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                <i class="fas fa-head-side-cough text-green-700"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Seasonal Influenza (Flu)</h3>
                                <p class="text-xs text-gray-500">Respiratory viral infection</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm mb-3 flex-1">
                            Flu viruses circulate seasonally and can cause sudden fever, cough, body aches,
                            and fatigue.
                        </p>
                        <h4 class="text-xs font-semibold text-gray-800 mb-1">Key prevention tips:</h4>
                        <ul class="list-disc list-inside text-gray-600 text-xs space-y-1">
                            <li>Get the seasonal flu vaccine every year if recommended in your region.</li>
                            <li>Cover coughs and sneezes with your elbow or a tissue.</li>
                            <li>Stay home when sick to avoid infecting others.</li>
                        </ul>
                    </article>

                    <!-- Dengue -->
                    <article class="bg-white rounded-2xl shadow-sm p-6 flex flex-col">
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center mr-3">
                                <i class="fas fa-mosquito text-yellow-700"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Dengue Fever</h3>
                                <p class="text-xs text-gray-500">Mosquito-borne viral infection</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm mb-3 flex-1">
                            Transmitted by Aedes mosquitoes, dengue can cause high fever, severe headache,
                            joint pain, and in some cases, bleeding and shock.
                        </p>
                        <h4 class="text-xs font-semibold text-gray-800 mb-1">Key prevention tips:</h4>
                        <ul class="list-disc list-inside text-gray-600 text-xs space-y-1">
                            <li>Eliminate standing water where mosquitoes can breed (buckets, tyres, containers).</li>
                            <li>Use insect repellent and sleep under bed nets where appropriate.</li>
                            <li>Wear long sleeves and trousers in mosquito-prone areas.</li>
                        </ul>
                    </article>
                </div>

                <div class="grid md:grid-cols-2 gap-8 mt-10">
                    <!-- Cholera -->
                    <article class="bg-white rounded-2xl shadow-sm p-6 flex flex-col">
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 rounded-full bg-teal-100 flex items-center justify-center mr-3">
                                <i class="fas fa-tint text-teal-700"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Cholera & Waterborne Illness</h3>
                                <p class="text-xs text-gray-500">Bacterial infection from contaminated water</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm mb-3 flex-1">
                            Cholera causes profuse watery diarrhoea and dehydration, usually linked to unsafe
                            water and poor sanitation.
                        </p>
                        <h4 class="text-xs font-semibold text-gray-800 mb-1">Key prevention tips:</h4>
                        <ul class="list-disc list-inside text-gray-600 text-xs space-y-1">
                            <li>Drink safe water (boiled, treated, or bottled) and avoid ice of unknown origin.</li>
                            <li>Wash hands with soap after using the toilet and before preparing food.</li>
                            <li>Eat well-cooked food and avoid raw or undercooked seafood in outbreak areas.</li>
                        </ul>
                    </article>

                    <!-- General prevention -->
                    <article class="bg-white rounded-2xl shadow-sm p-6 flex flex-col">
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center mr-3">
                                <i class="fas fa-hand-holding-medical text-gray-700"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">General Prevention Checklist</h3>
                                <p class="text-xs text-gray-500">Everyday habits to reduce infection risk</p>
                            </div>
                        </div>
                        <ul class="list-disc list-inside text-gray-600 text-sm space-y-1">
                            <li>Wash hands frequently with soap and water or use alcohol-based hand rub.</li>
                            <li>Avoid touching your eyes, nose, and mouth with unwashed hands.</li>
                            <li>Keep vaccinations up to date based on your age and risk group.</li>
                            <li>Maintain physical distance from people who are visibly sick when possible.</li>
                            <li>Seek medical care early if you develop persistent fever, difficulty breathing,
                                severe diarrhoea, or other worrying symptoms.</li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <!-- Emergency note -->
        <section class="py-12 bg-white">
            <div class="max-w-7xl mx-auto px-4">
                <div class="mt-2 rounded-2xl bg-red-50 border border-red-100 p-6 md:p-8 flex flex-col md:flex-row items-start md:items-center gap-4">
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mr-3">
                            <i class="fas fa-triangle-exclamation text-red-600 text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-xs uppercase font-semibold text-red-500 tracking-wide">Important</p>
                            <p class="text-sm md:text-base font-semibold text-red-700">In case of emergency, seek immediate care.</p>
                        </div>
                    </div>
                    <p class="text-gray-700 md:ml-auto text-sm md:text-base">
                        If you experience severe symptoms such as difficulty breathing, chest pain, confusion,
                        uncontrollable bleeding, or inability to drink fluids, contact our emergency hotline or
                        go to the nearest emergency department immediately.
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
