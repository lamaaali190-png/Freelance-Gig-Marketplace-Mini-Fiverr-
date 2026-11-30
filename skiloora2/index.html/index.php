

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Skillora | Discover Small Talents</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top custom-nav">
    <div class="container">

        <a class="navbar-brand logo" href="#">
            Skill<span>ora.</span>
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#explore">Explore</a></li>
                <li class="nav-item"><a class="nav-link" href="#categories">Categories</a></li>
                <li class="nav-item"><a class="nav-link" href="#how">How it works</a></li>
            </ul>

            <div class="nav-buttons">
                <button class="btn login-btn" data-bs-toggle="modal" data-bs-target="#authModal">Login</button>
                <button class="btn join-btn" data-bs-toggle="modal" data-bs-target="#authModal">Join Skillora</button>
            </div>

        </div>
    </div>
</nav>


<!-- HERO SECTION -->
<section class="hero-section" id="home">

    <div class="floating-shape shape-one"></div>
    <div class="floating-shape shape-two"></div>

    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7 hero-content">

                <span class="hero-tag">✦ A marketplace for everyday talent</span>

                <h1>
                    Small services.<br>
                    <span>Big possibilities.</span>
                </h1>

                <p>
                    Discover talented people, find affordable services
                    and turn your skills into opportunities.
                </p>

                <form class="search-box" id="searchForm">
                    <span class="search-icon">⌕</span>

                    <input type="text" id="searchInput"
                    placeholder="What service are you looking for?">

                    <button type="submit">Explore →</button>
                </form>

                <div class="popular">
                    <span>Popular:</span>
                    <a href="#explore" class="quick-search">Logo Design</a>
                    <a href="#explore" class="quick-search">Writing</a>
                    <a href="#explore" class="quick-search">Video Editing</a>
                </div>

            </div>

            <div class="col-lg-5 hero-visual">

                <div class="hero-card main-hero-card">
                    <div class="hero-card-top">
                        <span class="online-dot"></span>
                        <span>Talent is everywhere</span>
                    </div>

                    <div class="hero-art">
                        <div class="art-circle">✦</div>
                        <div class="art-icon icon-one">🎨</div>
                        <div class="art-icon icon-two">💻</div>
                        <div class="art-icon icon-three">✍️</div>
                        <div class="art-icon icon-four">📸</div>
                    </div>

                    <h4>Find your next favourite talent.</h4>
                    <p>Creative people. Simple services. Real opportunities.</p>

                    <div class="hero-stats">
                        <div>
                            <h5>Easy</h5>
                            <small>To get started</small>
                        </div>
                        <div>
                            <h5>Unique</h5>
                            <small>Skills to discover</small>
                        </div>
                    </div>
                </div>

                <div class="floating-label label-one">
                    ✨ New opportunities
                </div>

                <div class="floating-label label-two">
                    🚀 Start creating
                </div>

            </div>

        </div>
    </div>
</section>


<!-- CATEGORIES -->
<section class="categories-section" id="categories">

    <div class="container">

        <div class="section-heading">
            <div>
                <span class="small-heading">EXPLORE YOUR INTERESTS</span>
                <h2>Find what you need.</h2>
            </div>

            <a href="#explore">Explore all services →</a>
        </div>

        <div class="row g-3">

            <div class="col-6 col-md-4 col-lg-2">
                <div class="category-card" data-category="Design">
                    <div class="category-icon">🎨</div>
                    <h6>Design</h6>
                    <p>Creative ideas</p>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <div class="category-card" data-category="Writing">
                    <div class="category-icon">✍️</div>
                    <h6>Writing</h6>
                    <p>Words that work</p>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <div class="category-card" data-category="Technology">
                    <div class="category-icon">💻</div>
                    <h6>Technology</h6>
                    <p>Digital solutions</p>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <div class="category-card" data-category="Video Editing">
                    <div class="category-icon">🎬</div>
                    <h6>Video Editing</h6>
                    <p>Bring ideas alive</p>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <div class="category-card" data-category="Marketing">
                    <div class="category-icon">📈</div>
                    <h6>Marketing</h6>
                    <p>Grow your reach</p>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <div class="category-card" data-category="Photography">
                    <div class="category-icon">📸</div>
                    <h6>Photography</h6>
                    <p>Capture moments</p>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- GIGS SECTION -->
<section class="gigs-section" id="explore">

    <div class="container">

        <div class="section-heading">
            <div>
                <span class="small-heading">HANDPICKED FOR YOU</span>
                <h2>Discover amazing services.</h2>
                <p>Small gigs, talented people and endless possibilities.</p>
            </div>

            <span class="gig-count">Explore talents ✦</span>
        </div>

        <div class="row g-3 mb-4">

            <div class="col-12 col-md-6">
                <input type="text" id="gigSearch"
                class="form-control filter-search"
                placeholder="Search services...">
            </div>

            <div class="col-12 col-md-6">
                <select id="categoryFilter" class="form-select filter-search">
                    <option value="all">All Categories</option>
                    <option value="Design">Design</option>
                    <option value="Writing">Writing</option>
                    <option value="Technology">Technology</option>
                    <option value="Video Editing">Video Editing</option>
                    <option value="Marketing">Marketing</option>
                    <option value="Photography">Photography</option>
                </select>
            </div>

        </div>

        <div class="row g-4" id="gigContainer">

            <!-- GIG 1 -->
            <div class="col-md-6 col-lg-4 gig-item" data-category="Design">

                <div class="gig-card">

                    <div class="gig-image gig-design">
                        <span>DESIGN</span>
                        <div class="gig-emoji">🎨</div>
                    </div>

                    <div class="gig-info">
                        <div class="seller">
                            <div class="avatar">A</div>
                            <div>
                                <strong>Ali Ahmed</strong>
                                <small>Creative Designer</small>
                            </div>
                        </div>

                        <h5>I will design a modern and creative logo</h5>

                        <div class="gig-bottom">
                            <span>★ 4.9 <small>(12)</small></span>
                            <strong>Rs. 1,500</strong>
                        </div>

                        <button class="view-gig"
                        data-title="Modern Logo Design"
                        data-seller="Ali Ahmed"
                        data-price="1500"
                        data-category="Design"
                        data-description="I will create a unique, professional and memorable logo for your brand.">
                            View Details →
                        </button>
                    </div>

                </div>
            </div>


            <!-- GIG 2 -->
            <div class="col-md-6 col-lg-4 gig-item" data-category="Writing">

                <div class="gig-card">

                    <div class="gig-image gig-writing">
                        <span>WRITING</span>
                        <div class="gig-emoji">✍️</div>
                    </div>

                    <div class="gig-info">

                        <div class="seller">
                            <div class="avatar avatar-two">S</div>
                            <div>
                                <strong>Sara Khan</strong>
                                <small>Content Writer</small>
                            </div>
                        </div>

                        <h5>I will write engaging articles and blog posts</h5>

                        <div class="gig-bottom">
                            <span>★ 5.0 <small>(8)</small></span>
                            <strong>Rs. 1,000</strong>
                        </div>

                        <button class="view-gig"
                        data-title="Article Writing"
                        data-seller="Sara Khan"
                        data-price="1000"
                        data-category="Writing"
                        data-description="I will write clear, engaging and original articles for your website or blog.">
                            View Details →
                        </button>

                    </div>
                </div>
            </div>


            <!-- GIG 3 -->
            <div class="col-md-6 col-lg-4 gig-item" data-category="Technology">

                <div class="gig-card">

                    <div class="gig-image gig-tech">
                        <span>TECHNOLOGY</span>
                        <div class="gig-emoji">💻</div>
                    </div>

                    <div class="gig-info">

                        <div class="seller">
                            <div class="avatar avatar-three">U</div>
                            <div>
                                <strong>Usman Ali</strong>
                                <small>Web Developer</small>
                            </div>
                        </div>

                        <h5>I will create a responsive HTML website</h5>

                        <div class="gig-bottom">
                            <span>★ 4.8 <small>(15)</small></span>
                            <strong>Rs. 2,500</strong>
                        </div>

                        <button class="view-gig"
                        data-title="Responsive Website"
                        data-seller="Usman Ali"
                        data-price="2500"
                        data-category="Technology"
                        data-description="I will build a clean and responsive website using HTML, CSS and Bootstrap.">
                            View Details →
                        </button>

                    </div>
                </div>
            </div>


            <!-- GIG 4 -->
            <div class="col-md-6 col-lg-4 gig-item" data-category="Video Editing">

                <div class="gig-card">

                    <div class="gig-image gig-video">
                        <span>VIDEO EDITING</span>
                        <div class="gig-emoji">🎬</div>
                    </div>

                    <div class="gig-info">

                        <div class="seller">
                            <div class="avatar avatar-four">M</div>
                            <div>
                                <strong>Maryam Noor</strong>
                                <small>Video Editor</small>
                            </div>
                        </div>

                        <h5>I will edit attractive social media videos</h5>

                        <div class="gig-bottom">
                            <span>★ 4.9 <small>(10)</small></span>
                            <strong>Rs. 1,800</strong>
                        </div>

                        <button class="view-gig"
                        data-title="Social Media Video Editing"
                        data-seller="Maryam Noor"
                        data-price="1800"
                        data-category="Video Editing"
                        data-description="I will edit engaging short videos for Instagram, YouTube and other platforms.">
                            View Details →
                        </button>

                    </div>
                </div>
            </div>


            <!-- GIG 5 -->
            <div class="col-md-6 col-lg-4 gig-item" data-category="Marketing">

                <div class="gig-card">

                    <div class="gig-image gig-marketing">
                        <span>MARKETING</span>
                        <div class="gig-emoji">📈</div>
                    </div>

                    <div class="gig-info">

                        <div class="seller">
                            <div class="avatar avatar-five">H</div>
                            <div>
                                <strong>Hassan Malik</strong>
                                <small>Digital Marketer</small>
                            </div>
                        </div>

                        <h5>I will create a social media content plan</h5>

                        <div class="gig-bottom">
                            <span>★ 4.7 <small>(7)</small></span>
                            <strong>Rs. 1,200</strong>
                        </div>

                        <button class="view-gig"
                        data-title="Social Media Content Plan"
                        data-seller="Hassan Malik"
                        data-price="1200"
                        data-category="Marketing"
                        data-description="I will prepare a practical content plan to help organize your social media presence.">
                            View Details →
                        </button>

                    </div>
                </div>
            </div>


            <!-- GIG 6 -->
            <div class="col-md-6 col-lg-4 gig-item" data-category="Photography">

                <div class="gig-card">

                    <div class="gig-image gig-photo">
                        <span>PHOTOGRAPHY</span>
                        <div class="gig-emoji">📸</div>
                    </div>

                    <div class="gig-info">

                        <div class="seller">
                            <div class="avatar avatar-six">N</div>
                            <div>
                                <strong>Noor Fatima</strong>
                                <small>Photo Editor</small>
                            </div>
                        </div>

                        <h5>I will professionally edit your photos</h5>

                        <div class="gig-bottom">
                            <span>★ 5.0 <small>(9)</small></span>
                            <strong>Rs. 900</strong>
                        </div>

                        <button class="view-gig"
                        data-title="Photo Editing"
                        data-seller="Noor Fatima"
                        data-price="900"
                        data-category="Photography"
                        data-description="I will professionally enhance your photographs with clean and natural editing.">
                            View Details →
                        </button>

                    </div>
                </div>
            </div>

        </div>

        <div class="text-center mt-5">
            <button class="outline-btn" id="showAll">Explore all services →</button>
        </div>

    </div>
            </div> <!-- End of gig cards row -->

        <div class="no-results" id="noResults">
            <h4>No services found!</h4>
            <p>Try another search or category.</p>
        </div>

    </div> <!-- End of container -->
</section>
</section>


<!-- HOW IT WORKS -->
<section class="how-section" id="how">

    <div class="container">

        <div class="text-center section-title">
            <span class="small-heading">SIMPLE AND EASY</span>
            <h2>How Skillora works.</h2>
            <p>Three simple steps to get things done.</p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="how-card">
                    <div class="how-icon">🔎</div>
                    <h5>01. Find a Service</h5>
                    <p>Explore services and discover talented sellers.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="how-card">
                    <div class="how-icon">🤝</div>
                    <h5>02. Place an Order</h5>
                    <p>Choose your service and let the seller get started.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="how-card">
                    <div class="how-icon">⭐</div>
                    <h5>03. Complete & Review</h5>
                    <p>Receive your work, confirm delivery and share a review.</p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- CTA -->
<section class="cta-section">
    <div class="container text-center">
        <span>YOUR SKILLS HAVE VALUE</span>
        <h2>Have a skill? Make it count.</h2>
        <p>Join Skillora and turn your talent into opportunities.</p>

        <button class="cta-button"
        data-bs-toggle="modal"
        data-bs-target="#authModal">
            Get Started Today →
        </button>
    </div>
</section>


<!-- FOOTER -->
<footer class="footer">
    <div class="container">

        <div class="row g-4">

            <div class="col-md-6">
                <a class="footer-logo" href="#">Skill<span>ora.</span></a>
                <p>Small services. Big possibilities.<br>
                A place where skills meet opportunities.</p>
            </div>

            <div class="col-md-3">
                <h6>Explore</h6>
                <a href="#explore">Find Services</a>
                <a href="#categories">Categories</a>
                <a href="#how">How it works</a>
            </div>

            <div class="col-md-3">
                <h6>Get Started</h6>
                <a href="#" data-bs-toggle="modal" data-bs-target="#authModal">Join Skillora</a>
                <a href="#" data-bs-toggle="modal" data-bs-target="#authModal">Become a Seller</a>
            </div>

        </div>

        <hr>

        <div class="copyright">
            © 2026 Skillora. Built for skills and opportunities.
        </div>

    </div>
</footer>


<!-- AUTH MODAL -->
<div class="modal fade" id="authModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content auth-modal">

            <div class="modal-header border-0">
                <h5 class="modal-title">Welcome to Skillora ✦</h5>
                <button type="button" class="btn-close"
                data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="auth-tabs">
                    <button class="auth-tab active" id="loginTab">Login</button>
                    <button class="auth-tab" id="registerTab">Register</button>
                </div>

                <!-- FRONTEND DEMO FOR NOW -->
                <form id="loginForm">

                    <label>Email Address</label>
                    <input type="email" class="form-control mb-3"
                    placeholder="Enter your email" required>

                    <label>Password</label>
                    <input type="password" class="form-control mb-4"
                    placeholder="Enter your password" required>

                    <button class="auth-submit" type="submit">Login</button>

                </form>

                <form id="registerForm" class="d-none">

                    <label>Full Name</label>
                    <input type="text" class="form-control mb-3"
                    placeholder="Your name" required>

                    <label>Email Address</label>
                    <input type="email" class="form-control mb-3"
                    placeholder="Your email" required>

                    <label>Password</label>
                    <input type="password" class="form-control mb-3"
                    placeholder="Create password" required>

                    <label>Join As</label>
                    <select class="form-select mb-4" required>
                        <option value="">Select your role</option>
                        <option value="buyer">Buyer</option>
                        <option value="seller">Seller</option>
                    </select>

                    <button class="auth-submit" type="submit">Create Account</button>

                </form>

                <p class="auth-note">Simple services. Real opportunities.</p>

            </div>
        </div>
    </div>
</div>


<!-- GIG DETAILS MODAL -->
<div class="modal fade" id="gigModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content gig-modal">

            <div class="modal-header border-0">
                <h5 class="modal-title">Service Details</h5>
                <button type="button" class="btn-close"
                data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <span class="detail-category" id="detailCategory"></span>

                <h3 id="detailTitle"></h3>

                <p id="detailDescription"></p>

                <p>Seller: <strong id="detailSeller"></strong></p>

                <h4 id="detailPrice"></h4>

                <button class="auth-submit mt-3" id="placeOrder">
                    Place Order →
                </button>

                <small class="d-block text-muted mt-3">
                    Ordering will be connected with PHP and MySQL in the next steps.
                </small>

            </div>
        </div>
    </div>
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JavaScript -->
<script src="/js/script.js"></script>

</body>
</html>
