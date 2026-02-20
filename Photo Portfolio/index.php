<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Photography Portfolio - Capturing moments through the lens">
    <title>Photography Portfolio</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">Photo Portfolio</div>
            <ul class="nav-menu">
                <li><a href="#home" class="nav-link">Home</a></li>
                <li><a href="#gallery" class="nav-link">Gallery</a></li>
                <li><a href="#about" class="nav-link">About</a></li>
                <li><a href="#contact" class="nav-link">Contact</a></li>
            </ul>
            <button class="nav-toggle" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-slideshow">
            <?php
            // Load landscape images for hero slideshow
            $imageDir = 'images/';
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $heroImages = [];
            
            if (is_dir($imageDir)) {
                $files = scandir($imageDir);
                
                foreach ($files as $file) {
                    $fileExtension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    $fileName = pathinfo($file, PATHINFO_FILENAME);
                    
                    // Only include valid image files that start with "img"
                    if (in_array($fileExtension, $allowedExtensions) && 
                        stripos($fileName, 'img') === 0) {
                        $imagePath = $imageDir . $file;
                        // For now, include all images (you can add landscape detection if needed)
                        $heroImages[] = $imagePath;
                    }
                }
                
                // Sort images numerically
                usort($heroImages, function($a, $b) {
                    $numA = intval(preg_replace('/[^0-9]/', '', pathinfo($a, PATHINFO_FILENAME)));
                    $numB = intval(preg_replace('/[^0-9]/', '', pathinfo($b, PATHINFO_FILENAME)));
                    return $numA - $numB;
                });
                
                // Display images in slideshow
                if (!empty($heroImages)) {
                    foreach ($heroImages as $index => $imagePath) {
                        $activeClass = $index === 0 ? 'active' : '';
                        echo '<div class="hero-slide ' . $activeClass . '" style="background-image: url(' . htmlspecialchars($imagePath) . ');"></div>';
                    }
                } else {
                    // Fallback gradient if no images found
                    echo '<div class="hero-slide active" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></div>';
                }
            } else {
                // Fallback gradient if directory doesn't exist
                echo '<div class="hero-slide active" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></div>';
            }
            ?>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">John Doe</h1>
            <p class="hero-tagline">Capturing moments, one frame at a time</p>
            <a href="#gallery" class="hero-cta">View My Work</a>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="gallery">
        <div class="container">
            <h2 class="section-title">Featured Photos</h2>
            <div class="masonry-grid">
                <?php
                // Dynamically load images from the images folder
                $imageDir = 'images/';
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                
                // Check if directory exists
                if (is_dir($imageDir)) {
                    $images = [];
                    
                    // Scan directory for image files
                    $files = scandir($imageDir);
                    
                    foreach ($files as $file) {
                        $fileExtension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                        $fileName = pathinfo($file, PATHINFO_FILENAME);
                        
                        // Only include valid image files that start with "img"
                        if (in_array($fileExtension, $allowedExtensions) && 
                            stripos($fileName, 'img') === 0) {
                            $images[] = $file;
                        }
                    }
                    
                    // Sort images numerically (img1, img2, img3...)
                    usort($images, function($a, $b) {
                        $numA = intval(preg_replace('/[^0-9]/', '', pathinfo($a, PATHINFO_FILENAME)));
                        $numB = intval(preg_replace('/[^0-9]/', '', pathinfo($b, PATHINFO_FILENAME)));
                        return $numA - $numB;
                    });
                    
                    // Display images in masonry grid
                    if (!empty($images)) {
                        foreach ($images as $image) {
                            $imagePath = $imageDir . $image;
                            $imageName = pathinfo($image, PATHINFO_FILENAME);
                            
                            echo '<div class="masonry-item">';
                            echo '<div class="image-wrapper" data-image="' . htmlspecialchars($imagePath) . '" data-name="' . htmlspecialchars($imageName) . '">';
                            echo '<img src="' . htmlspecialchars($imagePath) . '" alt="' . htmlspecialchars($imageName) . '" loading="lazy">';
                            echo '<div class="image-overlay">';
                            echo '<p class="image-title">' . htmlspecialchars($imageName) . '</p>';
                            echo '<div class="image-actions">';
                            echo '<span class="view-icon">👁️</span>';
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        // Placeholder message if no images found
                        echo '<div class="no-images">';
                        echo '<p>No images found. Please add images to the <code>images/</code> folder.</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="no-images">';
                    echo '<p>Images directory not found. Please create an <code>images/</code> folder.</p>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2 class="section-title">About Me</h2>
                    <p class="about-description">
                        I'm a passionate photographer with over 10 years of experience capturing 
                        the beauty of everyday moments. My work focuses on natural light, authentic 
                        emotions, and telling stories through imagery.
                    </p>
                    <p class="about-description">
                        Whether it's portraits, landscapes, or street photography, I believe every 
                        photograph has a story to tell. My goal is to create images that resonate 
                        with viewers and stand the test of time.
                    </p>
                    <div class="about-stats">
                        <div class="stat-item">
                            <span class="stat-number">500+</span>
                            <span class="stat-label">Photos Captured</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">50+</span>
                            <span class="stat-label">Projects Completed</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">10+</span>
                            <span class="stat-label">Years Experience</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <p class="contact-description">
                        Interested in working together? Have a project in mind? 
                        Feel free to reach out and let's create something beautiful.
                    </p>
                    <div class="contact-details">
                        <div class="contact-item">
                            <strong>Email:</strong>
                            <a href="mailto:contact@photoportfolio.com">contact@photoportfolio.com</a>
                        </div>
                        <div class="contact-item">
                            <strong>Phone:</strong>
                            <a href="tel:+1234567890">+1 (234) 567-890</a>
                        </div>
                        <div class="contact-item">
                            <strong>Location:</strong>
                            <span>New York, USA</span>
                        </div>
                    </div>
                </div>
                <form class="contact-form" action="#" method="POST">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="lightbox">
        <div class="lightbox-content">
            <button class="lightbox-close" aria-label="Close lightbox">&times;</button>
            <button class="lightbox-prev" aria-label="Previous image">&#8249;</button>
            <button class="lightbox-next" aria-label="Next image">&#8250;</button>
            <img id="lightbox-image" src="" alt="">
            <div class="lightbox-info">
                <h3 id="lightbox-title"></h3>
                <a id="lightbox-download" href="#" download class="download-btn">
                    <span>⬇️</span> Download Image
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Photography Portfolio. All rights reserved.</p>
        </div>
    </footer>

    <!-- Smooth Scroll Script -->
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Mobile menu toggle
        const navToggle = document.querySelector('.nav-toggle');
        const navMenu = document.querySelector('.nav-menu');
        
        if (navToggle) {
            navToggle.addEventListener('click', () => {
                navMenu.classList.toggle('active');
                navToggle.classList.toggle('active');
            });
        }

        // Close mobile menu when clicking on a link
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                navToggle.classList.remove('active');
            });
        });

        // Lightbox functionality
        const lightbox = document.getElementById('lightbox');
        const lightboxImage = document.getElementById('lightbox-image');
        const lightboxTitle = document.getElementById('lightbox-title');
        const lightboxDownload = document.getElementById('lightbox-download');
        const lightboxClose = document.querySelector('.lightbox-close');
        const lightboxPrev = document.querySelector('.lightbox-prev');
        const lightboxNext = document.querySelector('.lightbox-next');
        const imageWrappers = document.querySelectorAll('.image-wrapper');
        let currentImageIndex = 0;
        let images = [];

        // Collect all images
        imageWrappers.forEach((wrapper, index) => {
            const imagePath = wrapper.getAttribute('data-image');
            const imageName = wrapper.getAttribute('data-name');
            images.push({ path: imagePath, name: imageName });
            
            wrapper.addEventListener('click', () => {
                openLightbox(index);
            });
        });

        function openLightbox(index) {
            currentImageIndex = index;
            updateLightbox();
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }

        function updateLightbox() {
            const currentImage = images[currentImageIndex];
            lightboxImage.src = currentImage.path;
            lightboxTitle.textContent = currentImage.name;
            lightboxDownload.href = currentImage.path;
            lightboxDownload.download = currentImage.name + '.' + currentImage.path.split('.').pop();
        }

        function showPrevImage() {
            currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
            updateLightbox();
        }

        function showNextImage() {
            currentImageIndex = (currentImageIndex + 1) % images.length;
            updateLightbox();
        }

        // Event listeners
        lightboxClose.addEventListener('click', closeLightbox);
        lightboxPrev.addEventListener('click', (e) => {
            e.stopPropagation();
            showPrevImage();
        });
        lightboxNext.addEventListener('click', (e) => {
            e.stopPropagation();
            showNextImage();
        });

        // Close lightbox when clicking outside the image
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) {
                closeLightbox();
            }
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (lightbox.classList.contains('active')) {
                if (e.key === 'Escape') {
                    closeLightbox();
                } else if (e.key === 'ArrowLeft') {
                    showPrevImage();
                } else if (e.key === 'ArrowRight') {
                    showNextImage();
                }
            }
        });

        // Hero Slideshow Functionality
        const heroSlides = document.querySelectorAll('.hero-slide');
        let currentSlide = 0;
        const slideInterval = 5000; // 5 seconds between transitions

        function showNextSlide() {
            if (heroSlides.length <= 1) return;
            
            // Remove active class from current slide
            heroSlides[currentSlide].classList.remove('active');
            
            // Move to next slide
            currentSlide = (currentSlide + 1) % heroSlides.length;
            
            // Add active class to new slide
            heroSlides[currentSlide].classList.add('active');
        }

        // Initialize slideshow - ensure first slide is visible
        if (heroSlides.length > 0) {
            heroSlides[0].classList.add('active');
            
            // Auto-advance slideshow if more than one slide
            if (heroSlides.length > 1) {
                // Start transition after initial delay
                setTimeout(() => {
                    setInterval(showNextSlide, slideInterval);
                }, slideInterval);
            }
        }
    </script>
</body>
</html>
