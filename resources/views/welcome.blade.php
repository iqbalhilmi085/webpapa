<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Profil Sound Engineering - Layanan profesional untuk produksi audio, mixing, mastering, dan sound design berkualitas tinggi.">
    <meta name="keywords" content="sound engineering, audio production, mixing, mastering, sound design">
    <title>Sound Profile - Professional Audio Engineering</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="nav-brand">
                <span class="logo-icon">🎵</span>
                <span class="logo-text">SoundPro</span>
            </div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="#home" class="nav-link active">Home</a></li>
                <li><a href="#about" class="nav-link">About</a></li>
                <li><a href="#services" class="nav-link">Services</a></li>
                <li><a href="#portfolio" class="nav-link">Portfolio</a></li>
                <li><a href="#contact" class="nav-link">Contact</a></li>
            </ul>
            <button class="mobile-toggle" id="mobileToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-background">
            <div class="wave-container">
                <canvas id="waveCanvas"></canvas>
            </div>
        </div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <span class="title-line">Professional</span>
                    <span class="title-line gradient-text">Sound Engineering</span>
                </h1>
                <p class="hero-subtitle">Transforming your audio vision into sonic excellence</p>
                <div class="hero-buttons">
                    <a href="#portfolio" class="btn btn-primary">View Portfolio</a>
                    <a href="#contact" class="btn btn-secondary">Get in Touch</a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Projects</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">10+</span>
                        <span class="stat-label">Years</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Satisfaction</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <span>Scroll Down</span>
            <div class="scroll-arrow"></div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">About Me</span>
                <h2 class="section-title">Crafting Audio Experiences</h2>
            </div>
            <div class="about-content">
                <div class="about-image">
                    <div class="image-wrapper">
                        <div class="image-placeholder">
                            <span class="placeholder-icon">🎧</span>
                        </div>
                        <div class="floating-card card-1">
                            <span class="card-icon">🎼</span>
                            <span class="card-text">Mixing</span>
                        </div>
                        <div class="floating-card card-2">
                            <span class="card-icon">🎚️</span>
                            <span class="card-text">Mastering</span>
                        </div>
                    </div>
                </div>
                <div class="about-text">
                    <p class="about-description">
                        Dengan pengalaman lebih dari 10 tahun di industri audio, saya berdedikasi untuk menghadirkan kualitas suara terbaik untuk setiap proyek. Dari musik hingga podcast, dari film hingga game, setiap detail audio mendapat perhatian penuh.
                    </p>
                    <div class="skills-grid">
                        <div class="skill-item">
                            <div class="skill-icon">🎵</div>
                            <h3>Music Production</h3>
                            <p>Produksi musik profesional dari awal hingga akhir</p>
                        </div>
                        <div class="skill-item">
                            <div class="skill-icon">🎙️</div>
                            <h3>Podcast Editing</h3>
                            <p>Editing dan mixing podcast berkualitas broadcast</p>
                        </div>
                        <div class="skill-item">
                            <div class="skill-icon">🎬</div>
                            <h3>Sound Design</h3>
                            <p>Desain suara kreatif untuk film dan game</p>
                        </div>
                        <div class="skill-item">
                            <div class="skill-icon">🎚️</div>
                            <h3>Audio Mastering</h3>
                            <p>Mastering profesional untuk semua platform</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Services</span>
                <h2 class="section-title">What I Offer</h2>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">🎼</div>
                    <h3>Mixing & Mastering</h3>
                    <p>Mixing profesional dengan teknik modern dan mastering yang siap untuk semua platform distribusi digital.</p>
                    <ul class="service-features">
                        <li>Stereo & Surround Mixing</li>
                        <li>Stem Mastering</li>
                        <li>Loudness Optimization</li>
                    </ul>
                </div>
                <div class="service-card featured">
                    <div class="featured-badge">Popular</div>
                    <div class="service-icon">🎵</div>
                    <h3>Music Production</h3>
                    <p>Produksi musik lengkap dari konsep hingga final master, termasuk arrangement dan programming.</p>
                    <ul class="service-features">
                        <li>Full Production</li>
                        <li>Beat Making</li>
                        <li>Vocal Production</li>
                    </ul>
                </div>
                <div class="service-card">
                    <div class="service-icon">🎙️</div>
                    <h3>Podcast Production</h3>
                    <p>Layanan lengkap untuk podcast termasuk recording, editing, mixing, dan post-production.</p>
                    <ul class="service-features">
                        <li>Audio Cleanup</li>
                        <li>Multi-track Editing</li>
                        <li>Intro/Outro Creation</li>
                    </ul>
                </div>
                <div class="service-card">
                    <div class="service-icon">🎬</div>
                    <h3>Sound Design</h3>
                    <p>Kreasi sound effect dan desain audio untuk film, game, dan konten multimedia.</p>
                    <ul class="service-features">
                        <li>SFX Creation</li>
                        <li>Foley Recording</li>
                        <li>Audio Branding</li>
                    </ul>
                </div>
                <div class="service-card">
                    <div class="service-icon">🎸</div>
                    <h3>Recording Session</h3>
                    <p>Studio recording dengan equipment berkualitas tinggi dan akustik yang optimal.</p>
                    <ul class="service-features">
                        <li>Vocal Recording</li>
                        <li>Instrument Recording</li>
                        <li>Live Session</li>
                    </ul>
                </div>
                <div class="service-card">
                    <div class="service-icon">🔊</div>
                    <h3>Audio Restoration</h3>
                    <p>Restorasi dan perbaikan audio lama atau rusak dengan teknologi terkini.</p>
                    <ul class="service-features">
                        <li>Noise Reduction</li>
                        <li>Audio Enhancement</li>
                        <li>Format Conversion</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section class="portfolio" id="portfolio">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Portfolio</span>
                <h2 class="section-title">Recent Works</h2>
            </div>
            <div class="portfolio-filter">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="music">Music</button>
                <button class="filter-btn" data-filter="podcast">Podcast</button>
                <button class="filter-btn" data-filter="film">Film</button>
            </div>
            <div class="portfolio-grid">
                <div class="portfolio-item" data-category="music">
                    <div class="portfolio-image">
                        <div class="image-placeholder">🎵</div>
                    </div>
                    <div class="portfolio-info">
                        <h3>Electronic Music Album</h3>
                        <p>Full production & mastering</p>
                        <span class="portfolio-tag">Music</span>
                    </div>
                </div>
                <div class="portfolio-item" data-category="podcast">
                    <div class="portfolio-image">
                        <div class="image-placeholder">🎙️</div>
                    </div>
                    <div class="portfolio-info">
                        <h3>Tech Podcast Series</h3>
                        <p>Editing & post-production</p>
                        <span class="portfolio-tag">Podcast</span>
                    </div>
                </div>
                <div class="portfolio-item" data-category="film">
                    <div class="portfolio-image">
                        <div class="image-placeholder">🎬</div>
                    </div>
                    <div class="portfolio-info">
                        <h3>Short Film Soundtrack</h3>
                        <p>Sound design & mixing</p>
                        <span class="portfolio-tag">Film</span>
                    </div>
                </div>
                <div class="portfolio-item" data-category="music">
                    <div class="portfolio-image">
                        <div class="image-placeholder">🎸</div>
                    </div>
                    <div class="portfolio-info">
                        <h3>Rock Band EP</h3>
                        <p>Recording & mixing</p>
                        <span class="portfolio-tag">Music</span>
                    </div>
                </div>
                <div class="portfolio-item" data-category="podcast">
                    <div class="portfolio-image">
                        <div class="image-placeholder">📻</div>
                    </div>
                    <div class="portfolio-info">
                        <h3>Business Podcast</h3>
                        <p>Complete audio production</p>
                        <span class="portfolio-tag">Podcast</span>
                    </div>
                </div>
                <div class="portfolio-item" data-category="film">
                    <div class="portfolio-image">
                        <div class="image-placeholder">🎮</div>
                    </div>
                    <div class="portfolio-info">
                        <h3>Indie Game Audio</h3>
                        <p>SFX & background music</p>
                        <span class="portfolio-tag">Film</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Get in Touch</span>
                <h2 class="section-title">Let's Work Together</h2>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Contact Information</h3>
                    <p class="contact-description">Siap membantu mewujudkan proyek audio Anda. Hubungi saya untuk diskusi lebih lanjut.</p>
                    <div class="contact-items">
                        <div class="contact-item">
                            <div class="contact-icon">📧</div>
                            <div class="contact-details">
                                <h4>Email</h4>
                                <p>soundpro@example.com</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">📱</div>
                            <div class="contact-details">
                                <h4>Phone</h4>
                                <p>+62 812-3456-7890</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">📍</div>
                            <div class="contact-details">
                                <h4>Location</h4>
                                <p>Jakarta, Indonesia</p>
                            </div>
                        </div>
                    </div>
                    <div class="social-links">
                        <a href="#" class="social-link">Instagram</a>
                        <a href="#" class="social-link">YouTube</a>
                        <a href="#" class="social-link">SoundCloud</a>
                    </div>
                </div>
                <form class="contact-form" id="contactForm">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="service">Service</label>
                        <select id="service" name="service" required>
                            <option value="">Select a service</option>
                            <option value="mixing">Mixing & Mastering</option>
                            <option value="production">Music Production</option>
                            <option value="podcast">Podcast Production</option>
                            <option value="sound-design">Sound Design</option>
                            <option value="recording">Recording Session</option>
                            <option value="restoration">Audio Restoration</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <span class="logo-icon">🎵</span>
                    <span class="logo-text">SoundPro</span>
                </div>
                <p class="footer-text">Professional Audio Engineering Services</p>
                <p class="footer-copyright">&copy; 2026 SoundPro. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
