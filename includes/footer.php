<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>About Us</h3>
                <p><?php echo SITE_NAME; ?> is your one-stop online store for all your shopping needs.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="pages/products.php">Products</a></li>
                    <li><a href="pages/categories.php">Categories</a></li>
                    <li><a href="pages/contact.php">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Customer Service</h3>
                <ul>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Shipping Policy</a></li>
                    <li><a href="#">Returns & Refunds</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Info</h3>
                <div class="contact-info">
                    <p><i class="fas fa-map-marker-alt"></i> 123 Shopping Street, Retail City</p>
                    <p><i class="fas fa-phone"></i> (123) 456-7890</p>
                    <p><i class="fas fa-envelope"></i> info@shopeasy.com</p>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>

<style>
footer {
    background: #fff;
    box-shadow: 0 -2px 12px rgba(44,62,80,0.07);
    margin-top: 60px;
    padding-top: 30px;
}
.footer-content {
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
    justify-content: space-between;
    padding-bottom: 18px;
}
.footer-section {
    flex: 1 1 180px;
    min-width: 180px;
    margin-bottom: 18px;
}
.footer-section h3 {
    color: #4a89dc;
    font-size: 1.1rem;
    margin-bottom: 12px;
    font-weight: 700;
}
.footer-section p, .footer-section ul, .footer-section li {
    color: #888;
    font-size: 0.98rem;
    margin: 0;
    padding: 0;
    list-style: none;
}
.footer-section ul {
    margin-top: 8px;
}
.footer-section ul li {
    margin-bottom: 7px;
}
.footer-section ul li a {
    color: #4a89dc;
    text-decoration: none;
    transition: color 0.2s;
}
.footer-section ul li a:hover {
    color: #357ab8;
    text-decoration: underline;
}
.social-icons a {
    color: #4a89dc;
    font-size: 1.2rem;
    margin-right: 10px;
    transition: color 0.2s;
}
.social-icons a:hover {
    color: #357ab8;
}
.contact-info p {
    margin-bottom: 7px;
    color: #888;
    font-size: 0.97rem;
}
.footer-bottom {
    border-top: 1px solid #f0f0f0;
    text-align: center;
    padding: 14px 0 6px 0;
    color: #aaa;
    font-size: 0.97rem;
    background: #fafbfc;
    border-radius: 0 0 12px 12px;
}
@media (max-width: 900px) {
    .footer-content {
        flex-direction: column;
        gap: 0;
    }
    .footer-section {
        margin-bottom: 24px;
    }
}
</style>
