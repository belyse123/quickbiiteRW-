<?php require_once 'header.php'; ?>

<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you!</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">

            <!-- Contact Form -->
            <div class="contact-form-box">
                <h3>Send us a Message</h3>

                <?php
                $success = '';
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $name    = htmlspecialchars(trim($_POST['name']));
                    $email   = htmlspecialchars(trim($_POST['email']));
                    $subject = htmlspecialchars(trim($_POST['subject']));
                    $message = htmlspecialchars(trim($_POST['message']));

                    if ($name && $email && $message) {
                        $success = 'Thank you! Your message has been sent.';
                    }
                }
                ?>

                <?php if($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" required 
                               placeholder="Your full name">
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" required 
                               placeholder="your@email.com">
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" 
                               placeholder="What is this about?">
                    </div>
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" rows="5" required 
                                  placeholder="Write your message here..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">
                        Send Message 📨
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="contact-info">
                <h3>Get in Touch</h3>
                <p>Have questions about your order or want to partner with us? Reach out!</p>

                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div>
                        <h4>Address</h4>
                        <p>KG 123 St, Gasabo<br>Kigali, Rwanda</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">📞</div>
                    <div>
                        <h4>Phone</h4>
                        <p>+250 781866918</p>
                        <p>+250 788 000 345</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">✉️</div>
                    <div>
                        <h4>Email</h4>
                        <p>info@quickbiterw.com</p>
                        <p>support@quickbiterw.com</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">🕐</div>
                    <div>
                        <h4>Working Hours</h4>
                        <p>Monday – Saturday: 8AM – 10PM</p>
                        <p>Sunday: 10AM – 8PM</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>
<html>
    <head>
        <link rel="stylesheet" href="style.css">
        
    </head>
</html>