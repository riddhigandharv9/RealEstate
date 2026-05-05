    <footer class="footer">
        <div class="container footer-content">
            <div class="footer-col">
                <a href="{{ route('home') }}" class="logo footer-logo">
                    <i class="fa-solid fa-house-chimney"></i> Rent<span>Nest</span>
                </a>
                <p>Your smart platform to buy, sell, or rent your properties without any hassle.</p>
                <div class="social-links">
                    <a href="#" target="_blank" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" target="_blank" title="X (Twitter)"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" target="_blank" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" target="_blank" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About Us</a>
                <a href="{{ route('properties') }}">Properties</a>
                <a href="{{ route('contact') }}">Contact</a>
                <a href="#" id="adminLoginLink">Admin Access</a>
            </div>
            <div class="footer-col">
                <h4>Legal</h4>
                <a href="#">Terms of Service</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Cookie Policy</a>
            </div>
            <div class="footer-col">
                <h4>Newsletter</h4>
                <p>Subscribe to get the latest property updates.</p>
                <div class="newsletter-form">
                    <input type="email" placeholder="Your Email">
                    <button class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i></button>
                </div>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>&copy; {{ date('Y') }} RentNest. All rights reserved.</p>
        </div>
    </footer>
