    <footer>
        <div class="container">
            <div class="footer-content">
                {{-- <div class="footer-column">
                    <h4>BalanceCloud</h4>
                    <ul>
                        <li><a href="#">About</a></li>
                        <li><a href="#">Features</a></li>
                        <li><a href="#">Pricing</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div> --}}
                <div class="footer-column">
                    <h4>Resources</h4>
                    <ul>
                        {{-- <li><a href="#">Documentation</a></li> --}}
                        {{-- <li><a href="#">Tutorials</a></li> --}}
                        <li><a href="#" onclick="comingSoon(event)">User Guide</a></li>
                        <li><a href="#" onclick="comingSoon(event)">FAQs</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}">Terms of Service</a></li>
                        {{-- <li><a href="{{ route('privacy') }}">Cookie Policy</a></li>
                        <li><a href="{{ route('privacy') }}">GDPR Compliance</a></li> --}}
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Connect</h4>
                    <ul>
                        {{-- <li><a href="https://twitter.com/jasondidathing" target="_blank">Twitter</a></li> --}}
                        <li><a href="https://github.com/jvjvjv" target="_blank">GitHub</a></li>
                        {{-- <li><a href="#">Reddit</a></li> --}}
                        <li><a href="{{ route('contact-us') }}">Contact Us</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> BalanceCloud. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script>
        function comingSoon(e) {
            e.preventDefault();
            alert("This page is coming soon!");
        }
        document.querySelectorAll.addEventListener
    </script>
