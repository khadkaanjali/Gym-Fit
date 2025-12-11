<?php
// Start session for cart/login functionality
session_start();

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$database = "gym_nepal";

$conn = mysqli_connect($host, $user, $pass, $database);

if (!$conn) {
    // If database connection fails, continue without database features
    $db_error = true;
}

// Function to prevent SQL injection
function clean_input($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

// Handle contact form submission
$contact_message = '';
$contact_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['contact_submit'])) {
    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $subject = clean_input($_POST['subject']);
    $message = clean_input($_POST['message']);
    
    // Simple validation
    if (empty($name) || empty($email) || empty($message)) {
        $contact_error = "Please fill all required fields!";
    } else {
        // Save to database if connection exists
        if (isset($conn)) {
            $sql = "INSERT INTO contact_messages (name, email, phone, subject, message) 
                    VALUES ('$name', '$email', '$phone', '$subject', '$message')";
            if (mysqli_query($conn, $sql)) {
                $contact_message = "Thank you for contacting us! We'll get back to you soon.";
            } else {
                $contact_error = "Error submitting form. Please try again.";
            }
        } else {
            $contact_message = "Thank you for contacting us! We'll get back to you soon.";
        }
    }
}

// Get member count if database is connected
$member_count = 0;
$trainer_count = 0;
if (isset($conn) && !$db_error) {
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM members WHERE status='Active'");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $member_count = $row['count'];
    }
    
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM trainers WHERE status='Active'");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $trainer_count = $row['count'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nepal Gym - Transform Your Body, Transform Your Life</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation Bar -->
    <header class="landing-header">
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <h1><i class="fas fa-dumbbell"></i> Nepal Gym</h1>
                </div>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#membership">Membership</a></li>
                    <li><a href="#trainers">Trainers</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="login.php" class="btn-login">Login</a></li>
                    <li><a href="register.php" class="btn-register">Register</a></li>
                </ul>
                <div class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h1>Transform Your Body, <span class="highlight">Transform Your Life</span></h1>
                <p>Join Nepal's #1 Gym with state-of-the-art facilities, expert trainers, and a supportive community</p>
                <div class="hero-buttons">
                    <a href="register.php" class="btn-primary">Start Your Journey</a>
                    <a href="#membership" class="btn-secondary">View Plans</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <i class="fas fa-users"></i>
                    <h3><?php echo $member_count > 0 ? $member_count : '500+'; ?></h3>
                    <p>Active Members</p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-user-tie"></i>
                    <h3><?php echo $trainer_count > 0 ? $trainer_count : '15+'; ?></h3>
                    <p>Expert Trainers</p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-dumbbell"></i>
                    <h3>50+</h3>
                    <p>Modern Equipment</p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-calendar-check"></i>
                    <h3>7</h3>
                    <p>Days Open</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose Nepal Gym?</h2>
                <p>We're committed to helping you achieve your fitness goals</p>
            </div>
            <div class="about-content">
                <div class="about-text">
                    <h3>Your Fitness Journey Starts Here</h3>
                    <p>Established in 2010, Nepal Gym has been transforming lives through fitness. We provide a clean, safe, and motivating environment for everyone from beginners to professional athletes.</p>
                    <ul class="features">
                        <li><i class="fas fa-check-circle"></i> 24/7 Security & CCTV</li>
                        <li><i class="fas fa-check-circle"></i> Air Conditioned Facility</li>
                        <li><i class="fas fa-check-circle"></i> Separate Male/Female Sections</li>
                        <li><i class="fas fa-check-circle"></i> Free Parking Space</li>
                        <li><i class="fas fa-check-circle"></i> Locker Rooms & Shower</li>
                        <li><i class="fas fa-check-circle"></i> Free Wi-Fi Zone</li>
                    </ul>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Nepal Gym Interior">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>Comprehensive fitness solutions for all levels</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-weight"></i>
                    </div>
                    <h3>Weight Training</h3>
                    <p>Modern equipment including free weights, machines, and power racks</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-running"></i>
                    </div>
                    <h3>Cardio Zone</h3>
                    <p>Treadmills, ellipticals, stationary bikes, and rowing machines</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <h3>Personal Training</h3>
                    <p>One-on-one coaching with certified fitness experts</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h3>Group Classes</h3>
                    <p>Zumba, Yoga, Aerobics, Spinning, and HIIT classes</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Nutrition Guidance</h3>
                    <p>Customized diet plans and nutritional counseling</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-tint"></i>
                    </div>
                    <h3>Steam & Sauna</h3>
                    <p>Relaxation and recovery facilities</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Membership Plans -->
    <section class="membership" id="membership">
        <div class="container">
            <div class="section-title">
                <h2>Membership Plans</h2>
                <p>Choose the plan that fits your fitness goals</p>
            </div>
            <div class="plans-grid">
                <div class="plan-card">
                    <div class="plan-header">
                        <h3>Basic</h3>
                        <div class="plan-price">रु 2,500<span>/month</span></div>
                    </div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check"></i> Gym Access (6 AM - 9 PM)</li>
                        <li><i class="fas fa-check"></i> Free Weights Area</li>
                        <li><i class="fas fa-check"></i> Cardio Machines</li>
                        <li><i class="fas fa-times"></i> Group Classes</li>
                        <li><i class="fas fa-times"></i> Personal Trainer</li>
                        <li><i class="fas fa-times"></i> Steam & Sauna</li>
                    </ul>
                    <a href="register.php?plan=basic" class="btn-plan">Choose Plan</a>
                </div>
                
                <div class="plan-card popular">
                    <div class="popular-badge">Most Popular</div>
                    <div class="plan-header">
                        <h3>Premium</h3>
                        <div class="plan-price">रु 4,000<span>/month</span></div>
                    </div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check"></i> 24/7 Gym Access</li>
                        <li><i class="fas fa-check"></i> All Equipment Access</li>
                        <li><i class="fas fa-check"></i> Unlimited Group Classes</li>
                        <li><i class="fas fa-check"></i> 2 Personal Training Sessions</li>
                        <li><i class="fas fa-check"></i> Steam & Sauna Access</li>
                        <li><i class="fas fa-check"></i> Nutrition Consultation</li>
                    </ul>
                    <a href="register.php?plan=premium" class="btn-plan">Choose Plan</a>
                </div>
                
                <div class="plan-card">
                    <div class="plan-header">
                        <h3>Yearly</h3>
                        <div class="plan-price">रु 35,000<span>/year</span></div>
                        <p class="plan-save">Save रु 13,000!</p>
                    </div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check"></i> 24/7 Gym Access</li>
                        <li><i class="fas fa-check"></i> All Premium Features</li>
                        <li><i class="fas fa-check"></i> 12 Personal Training Sessions</li>
                        <li><i class="fas fa-check"></i> Body Composition Analysis</li>
                        <li><i class="fas fa-check"></i> Free Gym Bag & Shaker</li>
                        <li><i class="fas fa-check"></i> Guest Pass (2 per month)</li>
                    </ul>
                    <a href="register.php?plan=yearly" class="btn-plan">Choose Plan</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Trainers Section -->
    <section class="trainers" id="trainers">
        <div class="container">
            <div class="section-title">
                <h2>Meet Our Trainers</h2>
                <p>Certified professionals to guide your fitness journey</p>
            </div>
            <div class="trainers-grid">
                <?php
                // Fetch trainers from database if connected
                if (isset($conn) && !$db_error) {
                    $sql = "SELECT * FROM trainers WHERE status='Active' LIMIT 4";
                    $result = mysqli_query($conn, $sql);
                    
                    if ($result && mysqli_num_rows($result) > 0) {
                        while($trainer = mysqli_fetch_assoc($result)) {
                            echo '
                            <div class="trainer-card">
                                <div class="trainer-image">
                                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="' . htmlspecialchars($trainer['name']) . '">
                                </div>
                                <div class="trainer-info">
                                    <h3>' . htmlspecialchars($trainer['name']) . '</h3>
                                    <p class="trainer-specialization">' . htmlspecialchars($trainer['specialization']) . '</p>
                                    <p class="trainer-experience">' . $trainer['experience_years'] . ' Years Experience</p>
                                </div>
                            </div>';
                        }
                    } else {
                        // Show default trainers if database empty
                        $default_trainers = [
                            ['name' => 'Rajesh Thapa', 'specialization' => 'Weight Training, Bodybuilding', 'experience' => '8'],
                            ['name' => 'Sarita Shrestha', 'specialization' => 'Yoga, Pilates, Zumba', 'experience' => '5'],
                            ['name' => 'Bikram Basnet', 'specialization' => 'Strength & Conditioning', 'experience' => '10'],
                            ['name' => 'Priya Gurung', 'specialization' => 'Nutrition, Weight Loss', 'experience' => '6']
                        ];
                        
                        foreach ($default_trainers as $trainer) {
                            echo '
                            <div class="trainer-card">
                                <div class="trainer-image">
                                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="' . $trainer['name'] . '">
                                </div>
                                <div class="trainer-info">
                                    <h3>' . $trainer['name'] . '</h3>
                                    <p class="trainer-specialization">' . $trainer['specialization'] . '</p>
                                    <p class="trainer-experience">' . $trainer['experience'] . ' Years Experience</p>
                                </div>
                            </div>';
                        }
                    }
                } else {
                    // Show default trainers if no database connection
                    $default_trainers = [
                        ['name' => 'Rajesh Thapa', 'specialization' => 'Weight Training, Bodybuilding', 'experience' => '8'],
                        ['name' => 'Sarita Shrestha', 'specialization' => 'Yoga, Pilates, Zumba', 'experience' => '5'],
                        ['name' => 'Bikram Basnet', 'specialization' => 'Strength & Conditioning', 'experience' => '10'],
                        ['name' => 'Priya Gurung', 'specialization' => 'Nutrition, Weight Loss', 'experience' => '6']
                    ];
                    
                    foreach ($default_trainers as $trainer) {
                        echo '
                        <div class="trainer-card">
                            <div class="trainer-image">
                                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="' . $trainer['name'] . '">
                            </div>
                            <div class="trainer-info">
                                <h3>' . $trainer['name'] . '</h3>
                                <p class="trainer-specialization">' . $trainer['specialization'] . '</p>
                                <p class="trainer-experience">' . $trainer['experience'] . ' Years Experience</p>
                            </div>
                        </div>';
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <div class="section-title">
                <h2>Contact Us</h2>
                <p>Get in touch with us for any queries</p>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h3>Our Location</h3>
                            <p>New Road, Kathmandu, Nepal</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h3>Phone Number</h3>
                            <p>+977 1-4000000, 9800000000</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h3>Email Address</h3>
                            <p>info@nepalgym.com</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h3>Opening Hours</h3>
                            <p>Monday - Sunday: 5:00 AM - 10:00 PM</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <h3>Send us a Message</h3>
                    
                    <?php if($contact_message): ?>
                        <div class="message success"><?php echo $contact_message; ?></div>
                    <?php endif; ?>
                    
                    <?php if($contact_error): ?>
                        <div class="message error"><?php echo $contact_error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Your Email" required>
                        </div>
                        <div class="form-group">
                            <input type="tel" name="phone" placeholder="Your Phone">
                        </div>
                        <div class="form-group">
                            <input type="text" name="subject" placeholder="Subject">
                        </div>
                        <div class="form-group">
                            <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
                        </div>
                        <button type="submit" name="contact_submit" class="btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-dumbbell"></i> Nepal Gym</h3>
                    <p>Transforming lives through fitness since 2010. Your journey to a healthier lifestyle starts here.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#membership">Membership</a></li>
                        <li><a href="#trainers">Trainers</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> New Road, Kathmandu</li>
                        <li><i class="fas fa-phone"></i> +977 1-4000000</li>
                        <li><i class="fas fa-envelope"></i> info@nepalgym.com</li>
                        <li><i class="fas fa-clock"></i> 5:00 AM - 10:00 PM</li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Newsletter</h3>
                    <p>Subscribe for fitness tips and special offers</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your Email">
                        <button type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Nepal Gym. All rights reserved. | Designed for Fitness Enthusiasts</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.querySelector('.menu-toggle').addEventListener('click', function() {
            document.querySelector('.nav-links').classList.toggle('active');
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile menu if open
                    document.querySelector('.nav-links').classList.remove('active');
                }
            });
        });

        // Simple form validation
        const contactForm = document.querySelector('.contact-form form');
        if(contactForm) {
            contactForm.addEventListener('submit', function(e) {
                const email = this.querySelector('input[type="email"]').value;
                const message = this.querySelector('textarea').value;
                
                if(message.length < 10) {
                    e.preventDefault();
                    alert('Please write a message of at least 10 characters.');
                }
            });
        }

        // Add animation to elements on scroll
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, observerOptions);

        // Observe all service cards and trainer cards
        document.querySelectorAll('.service-card, .trainer-card, .plan-card').forEach(card => {
            observer.observe(card);
        });
    </script>
</body>
</html>