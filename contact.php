<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="../assests/css/style.css">

<main class="page-content">
    <section class="hero">
        <div class="hero-content">
            <h1>Contact Us</h1>
            <p>Have questions or need assistance? We're here to help you anytime!</p>
        </div>
    </section>

    <section class="contact-form-section">
        <form class="contact-form" method="POST" action="#">
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Your Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Your Message:</label>
            <textarea id="message" name="message" rows="5" required></textarea>

            <button type="submit" class="btn signup-btn">Send Message</button>
        </form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
