<?php include 'includes/header.php'; ?>

<section class="hero">
    <div class="hero-content">
        <h1>About Us</h1>
        <p>Learn more about our company and our mission to provide the best cars.</p>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <div class="about-content">
            <h2>Our Story</h2>
            <p>Welcome to CARZ, your premier destination for premium quality cars. Founded in 2020, we have been dedicated to providing our customers with the finest selection of vehicles, backed by exceptional service and unbeatable prices.</p>
            <p>Our team of experienced professionals is passionate about cars and committed to helping you find the perfect ride that matches your lifestyle and budget.</p>
        </div>
        <div class="mission-vision">
            <div class="mission">
                <h3>Our Mission</h3>
                <p>To offer a wide range of high-quality vehicles at competitive prices, ensuring customer satisfaction through transparent dealings and excellent after-sales support.</p>
            </div>
            <div class="vision">
                <h3>Our Vision</h3>
                <p>To become the leading car showroom in the region, known for innovation, integrity, and unparalleled customer service.</p>
            </div>
        </div>
    </div>
</section>

<section class="team-section">
    <div class="container">
        <h2>Meet Our Team</h2>
        <div class="team-grid">
            <div class="team-member">
                <img src="assets/images/team1.jpg" alt="Team Member 1">
                <h3>John Doe</h3>
                <p>CEO & Founder</p>
            </div>
            <div class="team-member">
                <img src="assets/images/team2.jpg" alt="Team Member 2">
                <h3>Jane Smith</h3>
                <p>Sales Manager</p>
            </div>
            <div class="team-member">
                <img src="assets/images/team3.jpg" alt="Team Member 3">
                <h3>Mike Johnson</h3>
                <p>Service Advisor</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<style>
.about-section {
    padding: 4rem 0;
    background: #f8f9fa;
}
.about-content {
    text-align: center;
    margin-bottom: 3rem;
}
.about-content p {
    max-width: 800px;
    margin: 0 auto 1rem;
    font-size: 1.1rem;
    line-height: 1.6;
}
.mission-vision {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}
.mission, .vision {
    background: #fff;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}
.mission h3, .vision h3 {
    color: #007bff;
    margin-bottom: 1rem;
}

.team-section {
    padding: 4rem 0;
}
.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}
.team-member {
    text-align: center;
    background: #fff;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}
.team-member img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    margin-bottom: 1rem;
    object-fit: cover;
}
.team-member h3 {
    margin-bottom: 0.5rem;
}
.team-member p {
    color: #888;
}
</style>
