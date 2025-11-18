<?php
require_once 'includes/config.php';

// Get all specialties for the filter
$specialties = $pdo->query("SELECT * FROM specialties ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// Build the base query without doctor_reviews table reference
$query = "
    SELECT 
        d.*, 
        u.first_name, 
        u.last_name, 
        u.email, 
        s.name as specialty_name, 
        s.id as specialty_id,
        (SELECT COUNT(*) FROM appointments a WHERE a.doctor_id = d.id AND a.status = 'completed') as patients_served,
        0 as avg_rating  -- Default rating since doctor_reviews table doesn't exist
    FROM doctors d
    JOIN users u ON d.user_id = u.id
    JOIN specialties s ON d.specialty_id = s.id
    WHERE d.status = 'active'";

// Add search filter if provided
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$specialty_filter = isset($_GET['specialty']) ? (int)$_GET['specialty'] : 0;
$availability_filter = isset($_GET['availability']) ? $_GET['availability'] : '';

$params = [];
$conditions = [];

if (!empty($search)) {
    $conditions[] = "(u.first_name LIKE ? OR u.last_name LIKE ? OR s.name LIKE ?)";
    $searchTerm = "%$search%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
}

if ($specialty_filter > 0) {
    $conditions[] = "s.id = ?";
    $params[] = $specialty_filter;
}

if (!empty($availability_filter)) {
    $conditions[] = "d.available_days LIKE ?";
    $params[] = "%$availability_filter%";
}

// Add conditions to the query
if (!empty($conditions)) {
    $query .= " AND " . implode(" AND ", $conditions);
}

// Add sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';
$order = isset($_GET['order']) && strtoupper($_GET['order']) === 'DESC' ? 'DESC' : 'ASC';

switch ($sort) {
    case 'experience':
        $query .= " ORDER BY d.experience_years $order, u.first_name, u.last_name";
        break;
    case 'rating':
        $query .= " ORDER BY avg_rating $order, u.first_name, u.last_name";
        break;
    case 'fee':
        $query .= " ORDER BY d.consultation_fee $order, u.first_name, u.last_name";
        break;
    default: // name
        $query .= " ORDER BY u.first_name $order, u.last_name $order";
        break;
}

// Prepare and execute the query
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all available days from all doctors for the availability filter
$available_days = [];
$days_result = $pdo->query("SELECT available_days FROM doctors WHERE status = 'active'");
while ($row = $days_result->fetch(PDO::FETCH_ASSOC)) {
    $days = explode(',', $row['available_days']);
    foreach ($days as $day) {
        $day = trim($day);
        if (!empty($day) && !in_array($day, $available_days)) {
            $available_days[] = $day;
        }
    }
}
sort($available_days);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Physicians - Virtuehospitals</title>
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
                    <a href="index.php" class="text-gray-600 font-semibold hover:text-blue-600">Home</a>
                    <a href="about-us.php" class="text-gray-600 font-semibold hover:text-blue-600">About Us</a>
                    <a href="services.php" class="text-gray-600 font-semibold hover:text-blue-600">Our Services</a>
                    <a href="news-update.php" class="text-gray-600 font-semibold hover:text-blue-600">News Update</a>
                    <a href="doctors.php" class="text-blue-600 font-semibold">Physicians</a>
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

            <!-- Mobile menu -->
            <div id="mobile-menu" class="md:hidden hidden border-t border-gray-200 py-3 space-y-2">
                <div class="flex flex-col space-y-2">
                    <a href="index.php" class="text-gray-700 font-medium hover:text-blue-600">Home</a>
                    <a href="about-us.php" class="text-gray-700 font-medium hover:text-blue-600">About Us</a>
                    <a href="services.php" class="text-gray-700 font-medium hover:text-blue-600">Our Services</a>
                    <a href="news-update.php" class="text-gray-700 font-medium hover:text-blue-600">News Update</a>
                    <a href="doctors.php" class="text-blue-600 font-medium">Physicians</a>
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
        <section class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 text-white">
            <div class="max-w-7xl mx-auto px-4 py-16 md:py-24">
                <div class="max-w-3xl">
                    <p class="uppercase text-xs tracking-widest text-blue-100 mb-3">Our Medical Team</p>
                    <h1 class="text-3xl md:text-5xl font-bold mb-4">Meet Our Expert Physicians</h1>
                    <p class="text-blue-50 text-sm md:text-base">
                        Our board-certified physicians are dedicated to providing exceptional care using the latest medical 
                        advancements. Each doctor brings unique expertise to ensure you receive comprehensive treatment.
                    </p>
                </div>
            </div>
        </section>

        <!-- Search and Filter Section -->
        <section class="bg-white py-8 border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4">
                <form method="get" action="doctors.php" class="space-y-4 md:space-y-0 md:flex md:space-x-4">
                    <div class="flex-1">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                <i class="fas fa-search text-gray-400"></i>
                            </span>
                            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                                   class="pl-10 pr-4 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                   placeholder="Search by doctor name or specialty...">
                        </div>
                    </div>
                    
                    <div class="w-full md:w-48">
                        <select name="specialty" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Specialties</option>
                            <?php foreach ($specialties as $specialty): ?>
                                <option value="<?php echo $specialty['id']; ?>" <?php echo ($specialty_filter == $specialty['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($specialty['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="w-full md:w-48">
                        <select name="availability" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Any Day</option>
                            <?php foreach ($available_days as $day): ?>
                                <option value="<?php echo htmlspecialchars($day); ?>" <?php echo ($availability_filter === $day) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($day); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="w-full md:w-48">
                        <select name="sort" onchange="this.form.submit()" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="name" <?php echo ($sort === 'name') ? 'selected' : ''; ?>>Sort by: Name</option>
                            <option value="experience" <?php echo ($sort === 'experience') ? 'selected' : ''; ?>>Sort by: Experience</option>
                            <option value="rating" <?php echo ($sort === 'rating') ? 'selected' : ''; ?>>Sort by: Rating</option>
                            <option value="fee" <?php echo ($sort === 'fee') ? 'selected' : ''; ?>>Sort by: Fee</option>
                        </select>
                    </div>
                    
                    <input type="hidden" name="order" value="<?php echo $order === 'DESC' ? 'ASC' : 'DESC'; ?>">
                    <button type="submit" class="w-full md:w-auto bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-medium">
                        Apply Filters
                    </button>
                    
                    <?php if (!empty($search) || $specialty_filter > 0 || !empty($availability_filter)): ?>
                        <a href="doctors.php" class="w-full md:w-auto bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 font-medium flex items-center justify-center">
                            <i class="fas fa-times mr-1"></i> Clear
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </section>

        <!-- Doctors Grid -->
        <section class="py-12 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4">
                <?php if (count($doctors) > 0): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($doctors as $doctor): 
                            $rating = !empty($doctor['avg_rating']) ? round($doctor['avg_rating'], 1) : 'New';
                            $experience = $doctor['experience_years'] > 0 ? 
                                $doctor['experience_years'] . ' year' . ($doctor['experience_years'] > 1 ? 's' : '') . ' experience' : 
                                'Recent graduate';
                        ?>
                            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-300">
                                <!-- Doctor Image (placeholder) -->
                                <div class="h-48 bg-gradient-to-r from-blue-50 to-blue-100 flex items-center justify-center">
                                    <i class="fas fa-user-md text-blue-300 text-6xl"></i>
                                </div>
                                
                                <div class="p-6">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h3 class="text-xl font-bold text-gray-900">
                                                Dr. <?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?>
                                            </h3>
                                            <p class="text-blue-600 font-medium"><?php echo htmlspecialchars($doctor['specialty_name']); ?></p>
                                        </div>
                                        
                                        <!-- Rating Badge -->
                                        <div class="bg-blue-50 text-blue-700 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                            <?php if ($rating === 'New'): ?>
                                                New
                                            <?php else: ?>
                                                <i class="fas fa-star text-yellow-400"></i> <?php echo $rating; ?>/5
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <!-- Doctor Info -->
                                    <div class="mt-4 space-y-2 text-sm text-gray-600">
                                        <div class="flex items-center">
                                            <i class="fas fa-graduation-cap w-5 text-blue-500"></i>
                                            <span><?php echo htmlspecialchars($doctor['qualification']); ?></span>
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-briefcase w-5 text-blue-500"></i>
                                            <span><?php echo $experience; ?></span>
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-calendar-day w-5 text-blue-500"></i>
                                            <span>Available: <?php echo htmlspecialchars($doctor['available_days']); ?></span>
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-users w-5 text-blue-500"></i>
                                            <span><?php echo number_format($doctor['patients_served']); ?>+ patients</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Bio -->
                                    <p class="mt-4 text-gray-500 text-sm line-clamp-3" title="<?php echo htmlspecialchars($doctor['bio']); ?>">
                                        <?php echo htmlspecialchars($doctor['bio']); ?>
                                    </p>
                                    
                                    <!-- Fee & Book Button -->
                                    <div class="mt-6 flex items-center justify-between">
                                        <div>
                                            <span class="text-2xl font-bold text-gray-900">$<?php echo number_format($doctor['consultation_fee'], 2); ?></span>
                                            <span class="text-gray-500 text-sm">/ consultation</span>
                                        </div>
                                        
                                        <?php if (isLoggedIn() && isPatient()): ?>
                                            <a href="book_appointment.php?doctor_id=<?php echo $doctor['id']; ?>" 
                                               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                                                Book Appointment
                                            </a>
                                        <?php elseif (!isLoggedIn()): ?>
                                            <a href="login.php?redirect=book_appointment.php?doctor_id=<?php echo $doctor['id']; ?>" 
                                               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                                                Login to Book
                                            </a>
                                        <?php else: ?>
                                            <span class="text-sm text-gray-500">Contact admin to book</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-12">
                        <div class="mx-auto w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-user-md text-blue-500 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-1">No doctors found</h3>
                        <p class="text-gray-500 mb-6">We couldn't find any doctors matching your criteria.</p>
                        <a href="doctors.php" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Clear filters
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        
        <!-- CTA Section -->
        <section class="bg-blue-700 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h2 class="text-2xl md:text-3xl font-bold mb-4">Can't find the right specialist?</h2>
                <p class="max-w-2xl mx-auto text-blue-100 mb-6">
                    Our team is here to help you find the perfect doctor for your needs. 
                    Contact our support team for personalized assistance.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-3">
                    <a href="contact.php" class="bg-white text-blue-700 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition-colors">
                        Contact Support
                    </a>
                    <a href="tel:+1234567890" class="border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:bg-opacity-10 transition-colors">
                        <i class="fas fa-phone-alt mr-2"></i> Call Now
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center">
                <p>&copy; <?php echo date('Y'); ?> Virtuehospitals. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const mobileToggle = document.getElementById("mobile-menu-toggle");
        const mobileMenu = document.getElementById("mobile-menu");

        if (mobileToggle && mobileMenu) {
            mobileToggle.addEventListener("click", () => {
                mobileMenu.classList.toggle("hidden");
            });
        }

        // Toggle sort order when clicking on the same sort option
        const sortSelect = document.querySelector('select[name="sort"]');
        const orderInput = document.querySelector('input[name="order"]');
        
        if (sortSelect) {
            sortSelect.addEventListener('change', function() {
                // If the same sort option is clicked, toggle the order
                if (sortSelect.value === '<?php echo $sort; ?>') {
                    orderInput.value = orderInput.value === 'ASC' ? 'DESC' : 'ASC';
                } else {
                    // Default to ascending for new sort options
                    orderInput.value = 'ASC';
                }
            });
        }
    </script>
</body>
</html>