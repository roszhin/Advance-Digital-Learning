<?php require_once __DIR__ . '/includes/header.php'; ?>

<!-- Inject Landing Page Specific CSS -->
<link rel="stylesheet" href="/Advanced-Digital-Learning/assets/css/landing.css?v=<?= time() ?>">
<script>document.body.classList.add('landing-page');</script>

<!-- Aurora Background -->
<div class="aurora-bg"></div>
<canvas id="aurora-canvas"></canvas>

<!-- Custom Glass Navbar -->
<nav class="navbar navbar-expand-lg ai-navbar fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-brain text-purple-gradient"></i> ADL Analytics
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="#overview">Overview</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#analytics">Analytics</a></li>
                <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
            </ul>
            <div class="d-flex gap-3">
                <a href="login.php" class="btn btn-ai-secondary">Login</a>
                <a href="register.php" class="btn btn-ai-primary">Start Free Trial</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<header class="ai-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="display-4">
                    Elevate Learning with <br>
                    <span class="text-purple-gradient">AI Analytics</span>
                </h1>
                <p class="lead">Harness the power of artificial intelligence to track, analyze, and optimize digital learning effectiveness in real-time. The future of education is data-driven.</p>
                <div class="d-flex gap-3 mt-4">
                    <a href="register.php" class="btn btn-ai-primary btn-lg">Get Started</a>
                    <a href="#overview" class="btn btn-ai-secondary btn-lg">Learn More</a>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0" data-aos="fade-left">
                <div class="mockup-container">
                    <div class="mockup-main">
                        <div class="mockup-header">
                            <div class="mockup-dot red"></div>
                            <div class="mockup-dot yellow"></div>
                            <div class="mockup-dot green"></div>
                        </div>
                        <div class="mockup-body">
                            <div class="mockup-widget">
                                <div style="color:var(--text-muted); font-size:0.8rem;">Active Students</div>
                                <div style="font-size:1.8rem; font-weight:700; color:var(--text-main); margin-top:10px;">12,450</div>
                                <div style="color:#27c93f; font-size:0.8rem; margin-top:5px;"><i class="fas fa-arrow-up"></i> 14%</div>
                            </div>
                            <div class="mockup-widget">
                                <div style="color:var(--text-muted); font-size:0.8rem;">Completion Rate</div>
                                <div style="font-size:1.8rem; font-weight:700; color:var(--text-main); margin-top:10px;">87.3%</div>
                                <div class="progress mt-2" style="height:4px; background:rgba(255,255,255,0.1);">
                                    <div class="progress-bar" style="width: 87%; background:var(--purple-primary);"></div>
                                </div>
                            </div>
                            <div class="mockup-widget large d-flex align-items-center justify-content-center">
                                <div class="text-center">
                                    <i class="fas fa-chart-line text-purple-gradient" style="font-size: 3rem; opacity:0.5;"></i>
                                    <div class="mt-3 text-muted">AI Predictive Curve</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Floating Widgets -->
                    <div class="mockup-float float-1 d-flex align-items-center gap-3">
                        <div class="progress-ring">
                            <span style="position:absolute; font-weight:700; font-size:0.9rem;">92%</span>
                        </div>
                        <div style="font-size:0.8rem; color:var(--text-muted);">AI Accuracy<br><span style="color:#fff; font-weight:600;">Optimal</span></div>
                    </div>
                    <div class="mockup-float float-2">
                        <div style="font-size:0.8rem; color:var(--text-muted); margin-bottom:10px;"><i class="fas fa-bolt text-warning"></i> Real-time Sync</div>
                        <div style="height:30px; border-bottom:1px solid rgba(255,255,255,0.1); display:flex; align-items:flex-end; gap:5px;">
                            <div style="width:20px; height:60%; background:var(--purple-secondary); border-radius:3px 3px 0 0;"></div>
                            <div style="width:20px; height:80%; background:var(--purple-secondary); border-radius:3px 3px 0 0;"></div>
                            <div style="width:20px; height:40%; background:var(--purple-secondary); border-radius:3px 3px 0 0;"></div>
                            <div style="width:20px; height:100%; background:var(--accent-glow); border-radius:3px 3px 0 0; box-shadow:0 0 10px var(--accent-glow);"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- 1. Platform Overview -->
<section id="overview" class="ai-section ai-section-alt">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="text-gradient">Intelligent Platform Overview</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">A unified ecosystem designed to transform raw educational data into actionable, predictive insights using advanced machine learning algorithms.</p>
        </div>
        <div class="row align-items-center">
            <div class="col-md-6 mb-4" data-aos="fade-right">
                <div class="ai-glass-card">
                    <h3 class="mb-3">For Educational Institutions</h3>
                    <p class="text-muted mb-0">Monitor global cohort performance, identify curriculum bottlenecks instantly, and allocate resources efficiently based on AI-driven predictions of student success rates.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4" data-aos="fade-left">
                <div class="ai-glass-card" style="border-color: rgba(124, 58, 237, 0.4);">
                    <h3 class="mb-3">For Individual Learners</h3>
                    <p class="text-muted mb-0">Experience a hyper-personalized learning journey. Our AI analyzes your learning patterns to recommend the optimal pace, content, and revision strategies tailored just for you.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Key Features -->
<section id="features" class="ai-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="text-gradient">Next-Generation Features</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">Engineered with cutting-edge technology to provide an unparalleled analytical experience.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="ai-glass-card h-100">
                    <div class="feature-icon-wrapper"><i class="fas fa-brain"></i></div>
                    <h4>Deep Learning Engine</h4>
                    <p class="text-muted mt-3 mb-0">Our proprietary neural network analyzes millions of data points to predict learning outcomes with 94% accuracy.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="ai-glass-card h-100">
                    <div class="feature-icon-wrapper"><i class="fas fa-chart-pie"></i></div>
                    <h4>Real-time Telemetry</h4>
                    <p class="text-muted mt-3 mb-0">Watch student engagement metrics update live as they interact with course materials and assessments.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="ai-glass-card h-100">
                    <div class="feature-icon-wrapper"><i class="fas fa-shield-alt"></i></div>
                    <h4>Enterprise Security</h4>
                    <p class="text-muted mt-3 mb-0">Bank-grade encryption ensures that all educational data and personal analytics remain strictly confidential.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Learning Analytics -->
<section id="analytics" class="ai-section ai-section-alt">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                <div class="position-relative">
                    <div class="ai-glass-card p-0 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=1000" alt="Analytics Dashboard" class="img-fluid" style="opacity: 0.6; mix-blend-mode: luminosity;">
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(45deg, rgba(124, 58, 237, 0.4), transparent);"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 offset-lg-1" data-aos="fade-left">
                <h2 class="text-gradient mb-4">Deep Learning Analytics</h2>
                <p class="text-muted mb-4">Move beyond basic completion rates. Our analytics dive deep into behavioral patterns, measuring cognitive load, focus duration, and concept mastery.</p>
                <ul class="list-unstyled text-muted">
                    <li class="mb-3"><i class="fas fa-check-circle text-purple-gradient me-2"></i> Behavioral Pattern Recognition</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-purple-gradient me-2"></i> Cognitive Load Assessment</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-purple-gradient me-2"></i> Knowledge Retention Tracking</li>
                </ul>
                <a href="register.php" class="btn btn-ai-primary mt-3">Explore Analytics</a>
            </div>
        </div>
    </div>
</section>

<!-- 4. Student Performance Insights -->
<section class="ai-section">
    <div class="container">
        <div class="row align-items-center flex-lg-row-reverse">
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-left">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="ai-glass-card text-center p-4">
                            <h3 class="text-purple-gradient mb-1">A+</h3>
                            <p class="text-muted small mb-0">Predicted Grade</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="ai-glass-card text-center p-4">
                            <h3 class="text-purple-gradient mb-1">98%</h3>
                            <p class="text-muted small mb-0">Focus Score</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="ai-glass-card p-4">
                            <p class="text-muted small mb-2">Mastery Curve</p>
                            <div class="progress" style="height:6px; background:rgba(255,255,255,0.1);">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 75%; background:var(--purple-secondary);"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5" data-aos="fade-right">
                <h2 class="text-gradient mb-4">Individual Performance Insights</h2>
                <p class="text-muted mb-4">Identify at-risk students weeks before they fail. Our predictive algorithms analyze micro-interactions to build a comprehensive profile of each student's current trajectory.</p>
                <a href="#features" class="btn btn-ai-secondary mt-2">View Demo</a>
            </div>
        </div>
    </div>
</section>

<!-- 5. AI Recommendation System -->
<section class="ai-section ai-section-alt">
    <div class="container text-center">
        <div class="section-header" data-aos="fade-up">
            <h2 class="text-gradient">Smart AI Recommendations</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">The system automatically curates the next best action for every user.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-8" data-aos="zoom-in">
                <div class="ai-glass-card p-5">
                    <i class="fas fa-magic text-purple-gradient mb-4" style="font-size: 3rem;"></i>
                    <h3 class="mb-3">Dynamic Pathing</h3>
                    <p class="text-muted">If a student struggles with a specific concept in a quiz, the AI seamlessly injects supplemental micro-lectures into their feed before they proceed to the next module.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. Certificate & Course Analytics -->
<section class="ai-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="ai-glass-card h-100">
                    <div class="feature-icon-wrapper"><i class="fas fa-award"></i></div>
                    <h3 class="mb-3">Verifiable Certification</h3>
                    <p class="text-muted">Generate secure, cryptographically verifiable certificates upon course completion. Integrated directly with LinkedIn for seamless credential sharing.</p>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="ai-glass-card h-100">
                    <div class="feature-icon-wrapper"><i class="fas fa-layer-group"></i></div>
                    <h3 class="mb-3">Course Health Metrics</h3>
                    <p class="text-muted">Analyze your curriculum's effectiveness. Detect which modules cause the highest drop-off rates and optimize them using A/B testing analytics.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. Why Choose Our Platform -->
<section class="ai-section ai-section-alt">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="text-gradient">Why Choose ADL Analytics?</h2>
        </div>
        <div class="row text-center g-4">
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="0">
                <div class="p-3">
                    <i class="fas fa-tachometer-alt text-purple-gradient mb-3" style="font-size:2rem;"></i>
                    <h5 class="mb-0">Ultra Fast</h5>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="100">
                <div class="p-3">
                    <i class="fas fa-desktop text-purple-gradient mb-3" style="font-size:2rem;"></i>
                    <h5 class="mb-0">Modern UI</h5>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
                <div class="p-3">
                    <i class="fas fa-server text-purple-gradient mb-3" style="font-size:2rem;"></i>
                    <h5 class="mb-0">Scalable Infrastructure</h5>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
                <div class="p-3">
                    <i class="fas fa-headset text-purple-gradient mb-3" style="font-size:2rem;"></i>
                    <h5 class="mb-0">24/7 Support</h5>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. Testimonials -->
<section id="testimonials" class="ai-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="text-gradient">Trusted by Innovators</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-right">
                <div class="ai-glass-card">
                    <p class="text-muted font-italic mb-4">"Implementing ADL's AI analytics transformed how we understand our students. We reduced our dropout rate by 34% in just one semester."</p>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:40px; height:40px; border-radius:50%; background:var(--purple-secondary); display:flex; align-items:center; justify-content:center; font-weight:bold;">S</div>
                        <div>
                            <h6 class="mb-0">Sarah Jenkins</h6>
                            <small class="text-muted">Dean of Digital Learning, Tech University</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-left">
                <div class="ai-glass-card">
                    <p class="text-muted font-italic mb-4">"The UI is gorgeous and the insights are incredibly deep. It feels like we finally have a modern tool for education."</p>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:40px; height:40px; border-radius:50%; background:var(--accent-glow); display:flex; align-items:center; justify-content:center; font-weight:bold;">M</div>
                        <div>
                            <h6 class="mb-0">Mark Thompson</h6>
                            <small class="text-muted">CEO, EdTech Solutions</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. Statistics Counter -->
<section id="statistics" class="ai-section ai-section-alt">
    <div class="container">
        <div class="ai-glass-card text-center" data-aos="zoom-in" style="border-color: rgba(168, 85, 247, 0.4);">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0 stat-item">
                    <h3 class="text-purple-gradient counter-value" data-target="250">0</h3>
                    <p class="text-muted mb-0">Institutions Worldwide</p>
                </div>
                <div class="col-md-4 mb-4 mb-md-0 stat-item">
                    <h3 class="text-purple-gradient counter-value" data-target="15000">0</h3>
                    <p class="text-muted mb-0">Active Students</p>
                </div>
                <div class="col-md-4 stat-item">
                    <h3 class="text-purple-gradient counter-value" data-target="94">0</h3>
                    <p class="text-muted mb-0">% Prediction Accuracy</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 10. Footer -->
<footer class="ai-footer">
    <div class="container text-center">
        <a class="navbar-brand text-white text-decoration-none fs-4 fw-bold mb-4 d-block" href="#">
            <i class="fas fa-brain text-purple-gradient"></i> ADL Analytics
        </a>
        <p class="text-muted mb-4">Building the future of educational technology.</p>
        <div class="d-flex justify-content-center gap-3 mb-4">
            <a href="#" class="text-muted text-decoration-none"><i class="fab fa-twitter fs-5"></i></a>
            <a href="#" class="text-muted text-decoration-none"><i class="fab fa-github fs-5"></i></a>
            <a href="#" class="text-muted text-decoration-none"><i class="fab fa-linkedin fs-5"></i></a>
        </div>
        <p class="text-muted small">&copy; <?= date('Y') ?> Advanced Digital Learning. All rights reserved.</p>
    </div>
</footer>

<!-- Inject Landing Page Specific JS -->
<script src="/Advanced-Digital-Learning/assets/js/landing.js?v=<?= time() ?>"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
