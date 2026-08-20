@extends("layouts.app")
@section("title", "Your Financial Data, Your Control")
@php
    $page_class = "full-screen splash";
@endphp
@section("nav-items")
    <li><a href="#features">Features</a></li>
    <li><a href="#privacy">Privacy</a></li>
    <li><a href="{{ route("contact-us") }}">Contact Us</a></li>
    {{-- <li><a href="#blog">Blog</a></li> --}}
    {{-- <li><a href="#about">About</a></li> --}}
    {{-- <li><a href="#testimonials">Testimonials</a></li> --}}
    {{-- <li><a href="#pricing">Pricing</a></li> --}}
@endsection
@section("content")

    <body>
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <div class="hero-text">
                        <h2>Your Money. Your Data. Your Control.</h2>
                        <p>BalanceCloud is the financial tracker built for those who value privacy and freedom. No bank
                            synchronization means your financial data stays completely private - just how you want it.</p>
                        <a href="https://app.balancecloud.app" class="cta-button">Start For Free</a>
                    </div>
                    <div class="hero-image">
                        <img src="{{ asset("/images/bc001.png") }}" alt="BalanceCloud App Screenshot">
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="features">
            <div class="container">
                <div class="section-header">
                    <h3>Financial Freedom, Your Way</h3>
                    <p>BalanceCloud is designed for those who believe their financial data belongs to them alone.</p>
                </div>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-lock"></i></div>
                        <h4>Complete Privacy</h4>
                        <p>No bank synchronization, no third-party access. Your financial data stays on your device,
                            accessible only by you.</p>
                    </div>
                    {{-- <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h4>Powerful Analytics</h4>
                    <p>Track spending patterns, monitor your net worth, and gain insights without compromising your privacy.</p>
                </div> --}}
                    {{-- <div class="feature-card">
                    <div class="feature-icon">🔄</div>
                    <h4>Manual Control</h4>
                    <p>Enter transactions on your terms. You decide what gets tracked and how your financial data is categorized.</p>
                </div> --}}
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-mobile-screen-button"></i></div>
                        <h4>Cross-Device Access</h4>
                        <p>Use BalanceCloud on multiple devices while maintaining control over your data at all times.</p>
                    </div>
                    {{-- <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h4>Fast & Responsive</h4>
                    <p>Enjoy a snappy experience designed to respect both your time and your liberty.</p>
                </div> --}}
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-globe"></i></div>
                        <h4>No Surveillance</h4>
                        <p>We don't track your spending habits or sell your data to advertisers. Your finances remain your
                            business.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="privacy" class="privacy-section">
            <div class="container">
                <div class="privacy-content">
                    <div class="privacy-text">
                        <h3>Privacy By Design, Not Afterthought</h3>
                        <p>While other financial apps boast about their "security" while connecting to every account you
                            own, BalanceCloud takes a fundamentally different approach.</p>
                        <p>We believe your financial data should be yours alone. That's why we've built an app that
                            deliberately avoids bank synchronization - not as a limitation, but as a feature.</p>
                        <p>With BalanceCloud, you're not the product. Your spending habits aren't being analyzed by
                            algorithms or sold to the highest bidder. Your financial sovereignty remains intact.</p>
                        <a href="/privacy" class="cta-button">Learn More About Our Privacy Commitment</a>
                    </div>
                    <div class="privacy-image">
                        <img src="{{ asset("/images/privacy.png") }}" alt="Privacy First Design">
                    </div>
                </div>
            </div>
        </section>

        <section id="testimonials" class="testimonials">
            <div class="container">
                <div class="section-header">
                    <h3>What Our Users Say</h3>
                    <p>Join the community of liberty-minded individuals taking control of their financial data.</p>
                </div>
                <div class="testimonial-cards">
                    <div class="testimonial-card">
                        <p class="testimonial-text">"Finally, a financial app that respects my privacy. No more worrying
                            about my spending habits being monitored or sold to advertisers."</p>
                        <div class="testimonial-author">
                            <div class="author-image"></div>
                            <div>
                                <div class="author-name">Michael R.</div>
                                <div class="author-title">Software Engineer</div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <p class="testimonial-text">"As someone who values financial independence, I appreciate an app that
                            gives me complete control over my data while still providing powerful tracking tools."</p>
                        <div class="testimonial-author">
                            <div class="author-image"></div>
                            <div>
                                <div class="author-name">Sarah T.</div>
                                <div class="author-title">Small Business Owner</div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <p class="testimonial-text">"BalanceCloud strikes the perfect balance between functionality and
                            privacy. I've recommended it to everyone in my circle who values their financial freedom."</p>
                        <div class="testimonial-author">
                            <div class="author-image"></div>
                            <div>
                                <div class="author-name">David L.</div>
                                <div class="author-title">Privacy Advocate</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="pricing" class="cta-section">
            <div class="container">
                <div class="cta-content">
                    <h3>Take Control of Your Financial Data Today</h3>
                    <p>Join thousands of liberty-minded individuals who have chosen financial privacy and self-reliance with
                        BalanceCloud.</p>
                    <a href="https://app.balancecloud.app" class="cta-button">Get Started For Free</a>
                </div>
            </div>
        </section>
    @endsection
    @push("js")
        <script src="https://www.google.com/recaptcha/api.js"></script>
    @endpush
