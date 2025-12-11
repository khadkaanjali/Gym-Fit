<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FitLife Gym Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: #111;
    color: white;
}

nav{
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 7%;
    background: rgba(0,0,0,0.6);
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 10;
}
nav h2 { color: #00e676; }
nav a {
    color: white;
    margin-left: 25px;
    text-decoration: none;
    font-weight: 500;
}
nav a:hover { color: #00e676; }

.hero {
    height: 100vh;
    background: url('https://images.pexels.com/photos/841130/pexels-photo-841130.jpeg') center/cover no-repeat;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
}
.hero h1 {
    font-size: 55px;
    font-weight: 800;
    text-shadow: 0 0 15px black;
}
.hero p {
    font-size: 20px;
    margin-top: -10px;
}
.btn {
    padding: 12px 25px;
    background: #00e676;
    color: black;
    font-weight: 600;
    border-radius: 5px;
    text-decoration: none;
    margin-top: 20px;
    display: inline-block;
}
.btn:hover{ background:#03c95e; }

.section {
    padding: 80px 10%;
    text-align: center;
}
.section h2{
    font-size: 40px;
    margin-bottom: 20px;
}
.features {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
}
.feature-box {
    width: 30%;
    background: #222;
    padding: 25px;
    margin-top: 20px;
    border-radius: 10px;
    transition: .3s;
}
.feature-box:hover {
    transform: scale(1.05);
    background: #333;
}
.feature-box h3 { color: #00e676; }


.services {
    background: #1a1a1a;
    padding: 80px 10%;
}
.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 40px;
}
.service-card {
    background: #222;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    transition: .3s;
}
.service-card:hover {
    transform: translateY(-10px);
    background: #333;
}
.service-icon {
    font-size: 50px;
    color: #00e676;
    margin-bottom: 20px;
}
.service-card h3 {
    color: #00e676;
    margin-bottom: 15px;
}
.service-card ul {
    text-align: left;
    list-style: none;
    padding: 0;
}
.service-card ul li {
    margin: 10px 0;
    padding-left: 20px;
    position: relative;
}
.service-card ul li:before {
    content: "✓";
    color: #00e676;
    position: absolute;
    left: 0;
}


.packages {
    padding: 80px 10%;
    background: #111;
}
.packages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    margin-top: 40px;
}
.package-card {
    background: #222;
    padding: 40px 30px;
    border-radius: 15px;
    text-align: center;
    transition: .3s;
    border: 2px solid #333;
    position: relative;
    overflow: hidden;
}
.package-card:hover {
    transform: translateY(-10px);
    border-color: #00e676;
    background: #2a2a2a;
}
.package-card.popular {
    border-color: #00e676;
    transform: scale(1.05);
}
.popular-badge {
    position: absolute;
    top: 20px;
    right: -30px;
    background: #00e676;
    color: black;
    padding: 5px 40px;
    transform: rotate(45deg);
    font-weight: 600;
    font-size: 14px;
}
.package-price {
    font-size: 48px;
    font-weight: 800;
    color: #00e676;
    margin: 20px 0;
}
.package-period {
    font-size: 16px;
    color: #ccc;
}
.package-features {
    list-style: none;
    padding: 0;
    margin: 30px 0;
}
.package-features li {
    margin: 15px 0;
    padding: 8px 0;
    border-bottom: 1px solid #333;
}
.package-btn {
    background: #00e676;
    color: black;
    padding: 12px 30px;
    border: none;
    border-radius: 5px;
    font-weight: 600;
    cursor: pointer;
    transition: .3s;
    width: 100%;
}
.package-btn:hover {
    background: #03c95e;
}


.special-offers {
    background: #222;
    padding: 40px;
    border-radius: 10px;
    margin-top: 50px;
    border: 2px solid #00e676;
}
.offers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    text-align: left;
    margin-top: 30px;
}
.offer-item {
    background: #333;
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid #00e676;
}

.about {
    background: #1a1a1a;
    padding: 80px 10%;
}
.about-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.about img {
    width: 45%;
    border-radius: 10px;
}
.about-text {
    width: 50%;
}
.about-text p{
    font-size: 18px;
    line-height: 1.6;
}

footer {
    text-align: center;
    padding: 20px;
    background: #000;
    margin-top: 30px;
}
</style>
</head>

<body>

<nav>
   <a href="landing.php"><h2>FitLife Gym</h2></a> 
    <div>
        <a href="#home">Home</a>
        <a href="#features">Features</a>
        <a href="#services">Services</a>
        <a href="#packages">Packages</a>
        <a href="#about">About</a>
        <a href="login.php" class="btn">Login</a>
    </div>
</nav>

<section class="hero" id="home">
    <div>
        <h1>Transform Your Body, Transform Your Life</h1>
        <p>Modern Gym Management System for Smart Fitness Centers</p>
        <a href="register.php" class="btn">Join Now</a>
    </div>
</section>

<section id="features" class="section">
    <h2>Our Features</h2>
    <div class="features">
        <div class="feature-box">
            <h3>Member Management</h3>
            <p>Track member details, plans, fees & attendance easily.</p>
        </div>
        <div class="feature-box">
            <h3>Trainer Management</h3>
            <p>Assign trainers, maintain schedules & monitor performance.</p>
        </div>
        <div class="feature-box">
            <h3>Workout & Diet Plans</h3>
            <p>Customized plans for every member to reach their goals.</p>
        </div>
        <div class="feature-box">
            <h3>Billing System</h3>
            <p>Automated payment tracking & reminders.</p>
        </div>
        <div class="feature-box">
            <h3>Attendance Tracking</h3>
            <p>Smart RFID / manual attendance with reports.</p>
        </div>
        <div class="feature-box">
            <h3>Equipment Management</h3>
            <p>Track inventory, maintenance schedules & stock alerts.</p>
        </div>
    </div>
</section>


<section id="services" class="services">
    <div class="section">
        <h2>Our Services</h2>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">💪</div>
                <h3>Personal Training</h3>
                <p>One-on-one coaching with certified trainers</p>
                <ul>
                    <li>Customized workout plans</li>
                    <li>Nutrition guidance</li>
                    <li>Progress tracking</li>
                    <li>Flexible scheduling</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">👥</div>
                <h3>Group Classes</h3>
                <p>Fun and energetic group workouts</p>
                <ul>
                    <li>Yoga & Pilates</li>
                    <li>HIIT Training</li>
                    <li>Spin Classes</li>
                    <li>Zumba Dance</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🏋️</div>
                <h3>Strength & Conditioning</h3>
                <p>Build power and endurance</p>
                <ul>
                    <li>Weight training programs</li>
                    <li>Cardio equipment</li>
                    <li>Functional training</li>
                    <li>Olympic lifting</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🥗</div>
                <h3>Nutrition Planning</h3>
                <p>Complete dietary guidance</p>
                <ul>
                    <li>Meal plan creation</li>
                    <li>Supplement advice</li>
                    <li>Body composition analysis</li>
                    <li>Weekly consultations</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🏃</div>
                <h3>Cardio Training</h3>
                <p>Improve your cardiovascular health</p>
                <ul>
                    <li>Treadmill workouts</li>
                    <li>Elliptical training</li>
                    <li>Stair climbing</li>
                    <li>Rowing machines</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🧘</div>
                <h3>Recovery Services</h3>
                <p>Enhance your recovery process</p>
                <ul>
                    <li>Massage therapy</li>
                    <li>Sauna & Steam room</li>
                    <li>Stretching sessions</li>
                    <li>Physical therapy</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section id="packages" class="packages">
    <div class="section">
        <h2>Membership Packages</h2>
        <p>Choose the perfect plan for your fitness journey.</p>
        <div class="packages-grid">
            <div class="package-card">
                <h3>Basic</h3>
                <div class="package-price">Rs. 2000<span class="package-period">/month</span></div>
                <ul class="package-features">
                    <li>Gym Access (6AM-9PM)</li>
                    <li>Basic Equipment Usage</li>
                    <li>Locker Room Access</li>
                    <li>1 Free Yoga Class/Week</li>
                   
                </ul>
                <a href="register.php"><button class="package-btn">Join Now</button></a>
            </div>
            
            <div class="package-card popular">
               
                <h3>Standard</h3>
                <div class="package-price">Rs. 3500<span class="package-period">/month</span></div>
                <ul class="package-features">
                    <li>Unlimited Gym Access</li>
                    <li>All Equipment Access</li>
                    <li>Cardio Zone Included</li>
                    <li>2 Group Classes/Week</li>
                  
                </ul>
               <a href="register.php"> <button class="package-btn">Join Now</button></a>
            </div>
            
            <div class="package-card">
                <h3>Premium</h3>
                <div class="package-price">Rs. 5500<span class="package-period">/month</span></div>
                <ul class="package-features">
                    <li>24/7 Gym Access</li>
                    <li>All Premium Equipment</li>
                    <li>Unlimited Group Classes</li>
                    <li>4 Personal Training Sessions</li>
                    <li>Custom Workout Plan</li>
                 
                </ul>
                <a href="register.php"><button class="package-btn">Join Now</button></a>
            </div>
            
            <div class="package-card">
                <h3>Student</h3>
                <div class="package-price">Rs. 1500<span class="package-period">/month</span></div>
                <ul class="package-features">
                    <li>Valid Student ID Required</li>
                    <li>Gym Access (6AM-8PM)</li>
                    <li>All Basic Equipment</li>
                    <li>Student Discount on Classes</li>
                
                    <li>Semester Discount Available</li>
                </ul>
               <a href="register.php"> <button class="package-btn">Join Now</button></a>
            </div>
            
            <div class="package-card">
                <h3>Couple</h3>
                <div class="package-price">Rs. 6000<span class="package-period">/month</span></div>
                <ul class="package-features">
                    <li>For Two People</li>
                    <li>Unlimited Gym Access</li>
                    <li>All Equipment Access</li>
                    <li>4 Group Classes/Week</li>
                    <li>Couple Training Sessions</li>
                 
                </ul>
                <a href="register.php"><button class="package-btn">Join Now</button></a>
            </div>
            
            <div class="package-card">
                <h3>Corporate</h3>
                <div class="package-price">Rs. 4000<span class="package-period">/month</span></div>
                <ul class="package-features">
                    <li>For Office Employees</li>
                    <li>Flexible Timing</li>
                    <li>Group Discount Rates</li>
                    <li>Corporate Wellness Program</li>
                  
                </ul>
               <a href="register.php"> <button class="package-btn">Contact for Deal</button></a>
            </div>
        </div>
        
        
        <div class="special-offers">
            <h3 style="color: #00e676; margin-bottom: 20px; text-align: center;">Special Nepali Offers</h3>
            <div class="offers-grid">
                <div class="offer-item">
                    <h4 style="color: #00e676; margin-bottom: 10px;">🎉 Dashain Offer</h4>
                    <p>15% discount on all annual memberships during Dashain festival</p>
                </div>
                <div class="offer-item">
                    <h4 style="color: #00e676; margin-bottom: 10px;">👨‍👩‍👧‍👦 Family Package</h4>
                    <p>Special rates for families - up to 20% discount for 3+ members</p>
                </div>
                <div class="offer-item">
                    <h4 style="color: #00e676; margin-bottom: 10px;">🎓 Student Special</h4>
                    <p>Additional 10% off for students with valid ID card</p>
                </div>
                <div class="offer-item">
                    <h4 style="color: #00e676; margin-bottom: 10px;">📅 Annual Membership</h4>
                    <p>Get 2 months free when you pay for 12 months upfront</p>
                </div>
                <div class="offer-item">
                    <h4 style="color: #00e676; margin-bottom: 10px;">🏢 Corporate Wellness</h4>
                    <p>Custom corporate packages with flexible payment options</p>
                </div>
                <div class="offer-item">
                    <h4 style="color: #00e676; margin-bottom: 10px;">🕒 Early Bird</h4>
                    <p>10% discount for members who join between 6AM-8AM</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about" class="about">
    <div class="about-content">
        <img src="https://images.pexels.com/photos/3838389/pexels-photo-3838389.jpeg" alt="">
        <div class="about-text">
            <h2>About FitLife</h2>
            <p>
                FitLife Gym Management System is designed specifically for the Nepali fitness market.  
                We understand the unique needs of Nepali fitness enthusiasts and provide tailored solutions  
                for gym management, member tracking, and fitness planning.
                <br><br>
                Our system supports Nepali currency (NPR), local payment methods, and offers packages  
                that are affordable and suitable for the Nepali market. We help gym owners across Nepal  
                manage their operations efficiently while providing excellent service to members.
            </p>
            <a href="login.php" class="btn">Get Started</a>
        </div>
    </div>
</section>

<footer>
    © 2025 FitLife Gym Nepal - All Rights Reserved. 
</footer>

</body>
</html>
