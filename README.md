# Allergysaffa WordPress Site

A complete WordPress replica of the Allergysaffa.com website, featuring a custom theme designed for allergy and immunology specialists.

## Features

- **Custom WordPress Theme**: Professional medical practice theme with modern design
- **Responsive Design**: Mobile-friendly layout that works on all devices
- **Medical-Focused Content**: Specialized content for allergy and immunology services
- **Interactive Elements**: Smooth scrolling, hover effects, and animations
- **SEO Optimized**: Clean code structure and semantic HTML
- **Contact Integration**: Phone numbers, contact forms, and appointment scheduling

## Site Structure

### Pages
- **Home**: Hero section, services overview, about section, contact information
- **Services**: Detailed service descriptions
- **About**: Practice information and team details
- **Contact**: Contact form and location information
- **Appointments**: Online booking system

### Services Offered
- Allergy Testing
- Asthma Management
- Immunotherapy
- Food Allergies
- Eczema Treatment
- Immunodeficiency

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- WordPress 6.0 or higher

### Setup Steps

1. **Database Setup**
   ```sql
   CREATE DATABASE allergysaffa;
   CREATE USER 'allergysaffa_user'@'localhost' IDENTIFIED BY 'your_password';
   GRANT ALL PRIVILEGES ON allergysaffa.* TO 'allergysaffa_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

2. **WordPress Installation**
   - Upload all files to your web server
   - Navigate to your domain in a web browser
   - Follow the WordPress installation wizard
   - Use the database credentials created above

3. **Theme Activation**
   - Log into WordPress admin
   - Go to Appearance > Themes
   - Activate the "Allergysaffa" theme

4. **Content Setup**
   - Create pages for Services, About, Contact, and Appointments
   - Add your practice information
   - Upload and set your logo
   - Customize contact information in Appearance > Customize

## Theme Customization

### Colors
- Primary: #1e3c72 (Dark Blue)
- Secondary: #2a5298 (Medium Blue)
- Accent: #4CAF50 (Green)
- Text: #333 (Dark Gray)

### Typography
- Primary Font: Inter (Google Fonts)
- Fallback: Arial, sans-serif

### Layout
- Maximum width: 1200px
- Responsive grid system
- Mobile-first approach

## File Structure

```
wp-content/themes/allergysaffa/
├── style.css              # Main stylesheet
├── index.php              # Main template
├── header.php             # Header template
├── footer.php             # Footer template
├── functions.php          # Theme functions
├── js/
│   └── main.js           # JavaScript functionality
└── README.md             # This file
```

## Customization Options

### Theme Customizer
- Contact Information (Phone, Address)
- Logo and Site Title
- Color Scheme
- Header and Footer Content

### Widget Areas
- Sidebar (if needed)
- Footer Widget Area

### Custom Post Types
- Services
- Team Members
- Testimonials

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Internet Explorer 11+

## Performance Features

- Optimized CSS and JavaScript
- Lazy loading for images
- Minified assets
- Efficient database queries
- Caching ready

## Security Features

- WordPress security best practices
- Sanitized inputs
- Prepared statements
- Nonce verification
- User capability checks

## Maintenance

### Regular Updates
- Keep WordPress core updated
- Update plugins and themes
- Monitor security updates
- Backup database and files regularly

### Content Updates
- Update service information
- Add new team members
- Update contact information
- Refresh testimonials

## Support

For technical support or customization requests, please contact your web developer.

## License

This theme is custom-developed for Allergysaffa.com. All rights reserved.

## Version History

- **v1.0**: Initial release with basic functionality
- Future versions will include additional features and improvements

---

**Note**: This is a replica website for demonstration purposes. Please ensure all content is accurate and up-to-date for your actual medical practice.