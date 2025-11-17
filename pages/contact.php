<?php
require_once '../includes/config.php';
require_once '../includes/header.php';

// Process contact form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    // Validate form data
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($subject)) {
        $errors[] = 'Subject is required';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    }
    
    // If no errors, send email (in a real application, you would implement email sending)
    if (empty($errors)) {
        // In a real application, you would send an email here
        // For this example, we'll just show a success message
        setMessage('success', 'Your message has been sent successfully. We will get back to you soon.');
        redirect('contact.php');
    } else {
        $errorString = '';
        foreach ($errors as $error) {
            $errorString .= $error . '<br>';
        }
        setMessage('error', $errorString);
    }
}
?>

<div class="container">
    <h1>Contact Us</h1>
    
    <div class="contact-container">
        <div class="contact-info">
            <h3>Get in Touch</h3>
            <p>If you have any questions, feel free to contact us using the contact form or the information below.</p>
            
            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <h4>Address</h4>
                    <p>123 Shopping Street, Retail City, RC 12345</p>
                </div>
            </div>
            
            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <div>
                    <h4>Phone</h4>
                    <p>(123) 456-7890</p>
                </div>
            </div>
            
            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <h4>Email</h4>
                    <p>info@shopeasy.com</p>
                </div>
            </div>
            
            <div class="contact-item">
                <i class="fas fa-clock"></i>
                <div>
                    <h4>Business Hours</h4>
                    <p>Monday - Friday: 9am - 6pm</p>
                    <p>Saturday: 10am - 4pm</p>
                    <p>Sunday: Closed</p>
                </div>
            </div>
            
            <div class="social-media">
                <h4>Follow Us</h4>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        
        <div class="contact-form">
            <h3>Send us a Message</h3>
            
            <form method="post" action="contact.php">
                <div class="form-group">
                    <label for="name">Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <input type="text" id="subject" name="subject" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    </div>
</div>

<style>
body {
    background: #f4f7fa;
}
.container {
    max-width: 1200px;
    margin: 40px auto 0 auto;
    padding: 0 18px;
}
.container h1 {
    font-size: 2rem;
    color: #2c3e50;
    margin-bottom: 30px;
    font-weight: 700;
    text-align: center;
}
.contact-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-top: 30px;
}
.contact-info, .contact-form {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(44,62,80,0.08);
    padding: 32px 28px;
}
.contact-info h3, .contact-form h3 {
    font-size: 1.4rem;
    color: #4a89dc;
    margin-bottom: 20px;
    font-weight: 700;
}
.contact-info p {
    color: #888;
    font-size: 1.05rem;
    line-height: 1.6;
    margin-bottom: 24px;
}
.contact-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 24px;
    padding: 16px;
    background: #f8fafc;
    border-radius: 8px;
    transition: background 0.2s;
}
.contact-item:hover {
    background: #f0f7ff;
}
.contact-item i {
    font-size: 1.3rem;
    color: #4a89dc;
    margin-right: 16px;
    margin-top: 2px;
    width: 20px;
}
.contact-item h4 {
    font-size: 1.1rem;
    color: #2c3e50;
    margin-bottom: 6px;
    font-weight: 600;
}
.contact-item p {
    color: #888;
    font-size: 1rem;
    margin: 0;
    line-height: 1.4;
}
.social-media {
    margin-top: 32px;
    padding-top: 24px;
    border-top: 1px solid #f0f0f0;
}
.social-media h4 {
    font-size: 1.1rem;
    color: #2c3e50;
    margin-bottom: 16px;
    font-weight: 600;
}
.social-icons {
    display: flex;
    gap: 12px;
}
.social-icons a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    background: #f8fafc;
    border-radius: 50%;
    color: #4a89dc;
    font-size: 1.2rem;
    transition: all 0.2s;
    text-decoration: none;
}
.social-icons a:hover {
    background: #4a89dc;
    color: #fff;
    transform: translateY(-2px);
}
.form-group {
    margin-bottom: 22px;
}
.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #2c3e50;
    font-weight: 500;
    font-size: 1.05rem;
}
.form-group input[type="text"],
.form-group input[type="email"],
.form-group textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #dbe6f3;
    border-radius: 6px;
    font-size: 1rem;
    background: #f8fafc;
    transition: border 0.2s;
    box-sizing: border-box;
}
.form-group input:focus,
.form-group textarea:focus {
    border-color: #4a89dc;
    outline: none;
    background: #fff;
}
.form-group textarea {
    resize: vertical;
    min-height: 120px;
}
.btn.btn-primary {
    background: #4a89dc;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 14px 32px;
    font-size: 1.08rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    width: 100%;
}
.btn.btn-primary:hover {
    background: #357ab8;
}
@media (max-width: 900px) {
    .contact-container {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    .contact-info, .contact-form {
        padding: 24px 20px;
    }
}
@media (max-width: 600px) {
    .container h1 {
        font-size: 1.5rem;
    }
    .contact-item {
        padding: 12px;
    }
    .social-icons a {
        width: 40px;
        height: 40px;
        font-size: 1.1rem;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
