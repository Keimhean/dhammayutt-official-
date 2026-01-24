@extends('layouts.app')

@section('content')
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <a href="http://thamayout.com/" class="logo">
                <img src="{{ asset('assest/tamayut.jpeg') }}" alt="Tamayut logo" class="logo-image">
                <span class="logo-text"> វត្តធម្មយុត្ត</span>
            </a>
            <nav class="main-nav">
                <a href="#home">ទំព័រដើម</a>
                <a href="#products">រចនាសម្ព័ន្ធ</a>
                <a href="{{ route('history') }}">ប្រវត្តិ</a>
                <a href="{{ route('contact') }}">ទំនាក់ទំនង</a>
            </nav>
            <form class="search-bar" role="search">
                <input class="search-input" type="search" name="q" placeholder="Search" aria-label="Search">
                <button class="search-btn" type="submit" aria-label="Search">
                    <i class="bi bi-search"></i>
                </button>
            </form>
           
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">សូមស្វាគមន៍មកកាន់ វត្តធម្មយុត្ត</h1>
            <p class="hero-subtitle">
                <a href="https://maps.app.goo.gl/xepcpgs1tmzjTnYD7" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-geo-alt"></i> ទីតាំងវត្តធម្មយុត្ត
                </a>
            </p>
            <button class="hero-btn">ព័ត៏មានបន្ថែម</button>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="section-container">
            <h2 class="section-title">សៀវភៅ និងឯកសារផ្សេងៗ</h2>
            <div class="categories-grid">
                <div class="category-card">
                    <div class="category-icon"><i class="bi bi-book"></i></div>
                    <h3>សៀវភៅ</h3>
                    <p>Latest trends</p>
                </div>
                <div class="category-card">
                    <div class="category-icon"><i class="bi bi-phone"></i></div>
                    <h3>Electronics</h3>
                    <p>Tech gadgets</p>
                </div>
                <div class="category-card">
                    <div class="category-icon"><i class="bi bi-house"></i></div>
                    <h3>ហេដ្ឋារចនាសម្ព័ន្ធ</h3>
                    <p>ព្រះវិហារ </p>
                </div>
                <div class="category-card">
                    <div class="category-icon"><i class="bi bi-basketball"></i></div>
                    <h3>Sports</h3>
                    <p>Fitness gear</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="products-section">
        <div class="section-container">
            <h2 class="section-title">សកម្មភាពថ្មីៗ</h2>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <div class="product-badge">IT</div>
                        <img src="{{ asset('assest/p1.jpeg') }}" alt="ព្រះមហាធម្មបិដក ម៉ែត្រ តាន" class="product-img">
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">ព្រះមហាអភិធម្មបិដក ម៉ែត្រ តាន</h3>
                        <p class="product-desc">និស្សិឆ្នាំទី២  សាកលវិទ្យាល័យភូមិន្ទភ្នំពេញ</p>
                        <div class="product-footer">
                            <span class="product-price">កំពង់ចាម</span>
                            <button class="add-to-cart-btn">ព័ត៏មានបន្ថែម</button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <div class="product-badge sale">Math</div>
                        <img src="{{ asset('assest/p2.jpeg') }}" alt="ព្រះគណិតវិទ្យា ពៅ កកដ្កា" class="product-img">
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">ព្រះគណិតវិទ្យា ពៅ កកដ្កា</h3>
                        <p class="product-desc">និស្សិឆ្នាំទី១  សាកលវិទ្យាល័យភូមិន្ទភ្នំពេញ</p>
                        <div class="product-footer">
                            <span class="product-price">បន្ទាយមានជ័យ</span>
                            <button class="add-to-cart-btn">ព័ត៏មានបន្ថែម</button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <div class="product-badge sale">អប់រំ</div>
                        <img src="{{ asset('assest/p3.JPG') }}" alt="ព្រះមហា ម៉ាង ចាន់ឌីម" class="product-img">
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">ព្រះមហា ម៉ាង ចាន់ឌីម</h3>
                        <p class="product-desc">វិទ្យាសាស្ត្រអប់រំ សាកលវិទ្យាល័យភូមិន្ទភ្នំពេញ</p>
                        <div class="product-footer">
                            <span class="product-price">កំពង់ស្ពឺ</span>
                            <button class="add-to-cart-btn">ព័ត៏មានបន្ថែម</button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <div class="product-badge">ENG</div>
                        <image src="{{ asset('assest/p4.jpeg') }}" alt="សាមណេរ សួន វិច្ឆិកា" class="product-img">
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">សាមណេរ សួន វិច្ឆិកា</h3>
                        <p class="product-desc">វិទ្យាស្ថានភាសាបរទេស IFL</p>
                        <div class="product-footer">
                            <span class="product-price">បាត់ដំបង</span>
                            <button class="add-to-cart-btn">ព័ត៏មានបន្ថែម</button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <div class="product-badge">IT</div>
                        <img src="{{ asset('assest/p5.jpeg') }}" alt="ភិក្ខុ សន គីមសុង" class="product-img">
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">ភិក្ខុ សន គីមសុង</h3>
                        <p class="product-desc">សាកលវិទ្យាល័យ អាស៊ីអឺរ៉ុប</p>
                        <div class="product-footer">
                            <span class="product-price">កំពង់ចាម</span>
                            <button class="add-to-cart-btn">ព័ត៏មានបន្ថែម</button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <div class="product-badge">IT</div>
                        <img src="{{ asset('assest/p6.jpeg') }}" alt="ភិក្ខុ ហួន គឹមហ៊ាន" class="product-img">
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">ភិក្ខុ ហួន គឹមហ៊ាន</h3>
                        <p class="product-desc">មហាវិទ្យាល័យវិទ្យាសាស្ត្រ សាកលវិទ្យាល័យភូមិន្ទភ្នំពេញ</p>
                        <div class="product-footer">
                            <span class="product-price">ពោធិ៍សាត់</span>
                            <button class="add-to-cart-btn">ព័ត៏មានបន្ថែម</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="section-container">
            <h2>Subscribe to Our Newsletter</h2>
            <p>Get exclusive deals and updates delivered to your inbox</p>
            <div class="newsletter-form">
                <input type="email" placeholder="Enter your email" class="newsletter-input">
                <button class="newsletter-btn">Subscribe</button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-column">
                <h3>វត្តធម្មយុត្ត</h3>
                <p>ទស្សនាគេហទំព័ររបស់យើង <a href="http://thamayout.com/" target="_blank" rel="noopener noreferrer" style="color: #667eea; text-decoration: none;">thamayout.com</a></p>
            </div>
            <div class="footer-column">
                <h4>Quick Links</h4>
                <a href="#">About Us</a>
                <a href="#">Contact</a>
                <a href="#">FAQs</a>
                <a href="#">Shipping</a>
            </div>
            <div class="footer-column">
                <h4>ប្រភេទសៀវភៅ</h4>
                <a href="#">ពុទ្ធសាសនា</a>
                <a href="#">អប់រំ</a>
                <a href="#">វិទ្យាសាស្ត្រ</a>
                <a href="#">សិល្បៈ</a>
            </div>
            <div class="footer-column">
                <h4>Customer Service</h4>
                <a href="#">Returns</a>
                <a href="#">Track Order</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms & Conditions</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 រក្សាសិទ្ធិគ្រប់យ៉ាង វត្តធម្មយុត្ត | <a href="http://thamayout.com/" style="color: #bdc3c7; text-decoration: none;">Dhamayoutt.com</a></p>
        </div>
    </footer>
@endsection
