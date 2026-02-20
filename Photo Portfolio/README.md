# Photography Portfolio Website

A modern, responsive photography portfolio website built with PHP and CSS (no frameworks).

## Features

- **Minimal & Clean Design**: Modern, professional layout
- **Responsive Masonry Grid**: Beautiful image gallery with masonry layout
- **Smooth Animations**: Hover effects and transitions throughout
- **Mobile-First**: Fully responsive design that works on all devices
- **Dynamic Image Loading**: Automatically loads images from the `images/` folder
- **Contact Form**: Ready-to-use contact form section

## Folder Structure

```
Photo Portfolio/
├── index.php          # Main PHP file with all sections
├── assets/
│   └── styles.css     # All CSS styles
├── images/            # Place your photos here
└── README.md         # This file
```

## Setup Instructions

1. **Add Your Images**
   - Place your photography images in the `images/` folder
   - Supported formats: JPG, JPEG, PNG, WEBP, GIF
   - Images will automatically appear in the gallery

2. **Customize Content**
   - Open `index.php` and update:
     - Your name in the hero section (line ~30)
     - Your tagline (line ~31)
     - About Me section content (lines ~75-85)
     - Contact information (lines ~110-120)

3. **Run the Website**
   - Use a local PHP server:
     ```bash
     php -S localhost:8000
     ```
   - Or use XAMPP, WAMP, or any PHP-enabled web server
   - Open `http://localhost:8000` in your browser

## Customization

### Colors
Edit the CSS variables in `assets/styles.css` (lines 10-20):
- `--primary-color`: Main dark color
- `--accent-color`: Accent/gold color
- `--text-light`: Light text color
- `--bg-light`: Light background color

### Typography
Change font families in CSS variables:
- `--font-primary`: Body text font
- `--font-heading`: Heading font

### Contact Form
The contact form is currently set up for display. To make it functional:
1. Add PHP form processing script
2. Configure email settings
3. Add form validation

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Notes

- Images are loaded lazily for better performance
- The masonry grid automatically adjusts based on screen size
- Navigation includes smooth scrolling
- Mobile menu toggle for small screens

## License

Free to use and modify for personal or commercial projects.
