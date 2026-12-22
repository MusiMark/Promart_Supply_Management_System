<footer>
    <div class="footer-content">

        <div class="footer-column">
            <h3>Information</h3>
            <ul class="footer-links">
                <li><a href="{{ route('aboutus') }}"><i class="fas fa-angle-right"></i> About Us</a></li>
                <li><a href="{{ route('contactus') }}"><i class="fas fa-angle-right"></i> Contact Us</a></li>
                <li><a href="#"><i class="fas fa-angle-right"></i> Privacy Policy</a></li>
                <li><a href="#"><i class="fas fa-angle-right"></i> Terms & Conditions</a></li>
                <li><a href="#"><i class="fas fa-angle-right"></i> Shipping Policy</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Customer Service</h3>
            <ul class="footer-links">
                <li><a href="{{ route('profile') }}"><i class="fas fa-angle-right"></i> My Account</a></li>
                <li><a href="{{ route('orders.index') }}"><i class="fas fa-angle-right"></i> Track Your Order</a></li>
                <li><a href="#"><i class="fas fa-angle-right"></i> Returns & Exchanges</a></li>
                <li><a href="#"><i class="fas fa-angle-right"></i> FAQs</a></li>
                <li><a href="#"><i class="fas fa-angle-right"></i> Help Center</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Contact</h3>
            <div class="contact-info">
                <p><i class="fas fa-map-marker-alt"></i> 1234 Shopping Street, Retail City</p>
                <p><i class="fas fa-phone"></i> (123) 456-7890</p>
                <p><i class="fas fa-envelope"></i> info@mart.com</p>
            </div>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-pinterest"></i></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; {{ date('Y') }} ProMart. All Rights Reserved.</p>
    </div>
</footer>