# Will's Custom WordPress Theme

A modern, dark-themed WordPress theme built from scratch with a clean, minimal design.

## Features

- **Dark Theme**: Sleek dark color scheme with subtle grays and blue accents
- **Responsive Design**: Fully responsive with mobile-friendly sidebar that hides on smaller screens
- **Random Taglines**: Displays a random tagline from a collection of 89+ custom phrases on each page load
- **Left Sidebar**: Includes search, categories, and recent posts widgets
- **Featured Images**: Displays post thumbnails as horizontal banners in listings
- **Image Lightbox**: Click any image in posts to view in a fullscreen lightbox with zoom effect
- **Clean Typography**: Modern sans-serif fonts optimized for readability
- **Sticky Sidebar**: Sidebar stays visible while scrolling on desktop
- **Post Navigation**: Easy navigation between previous and next posts

## Installation

1. Upload the theme folder to `wp-content/themes/` in your WordPress installation
2. Go to WordPress Admin → Appearance → Themes
3. Activate "Will's Custom Theme"

## SFTP Upload Script

The theme includes an SFTP upload script for easy deployment:

```bash
./upload_theme.sh YOUR_PASSWORD
```

**Requirements**: `sshpass` (install via `brew install sshpass`)

## File Structure

```
will_wordpress_theme/
├── style.css           # Main stylesheet with theme metadata
├── index.php           # Main template for blog listings
├── single.php          # Single post template
├── page.php            # Static page template
├── header.php          # Header template
├── footer.php          # Footer template
├── sidebar.php         # Sidebar template
├── functions.php       # Theme functions and features
├── script.js           # JavaScript for lightbox functionality
└── upload_theme.sh     # SFTP deployment script
```

## Customization

### Random Taglines

Edit the taglines in `functions.php` (lines 49-139). Add or remove phrases from the `$taglines` array:

```php
$taglines = array(
    "Your custom tagline here",
    "Another tagline",
    // Add more...
);
```

### Colors

Main color variables in `style.css`:
- Background: `#0f0f0f` (very dark)
- Content boxes: `#1a1a1a` (dark gray)
- Accent/links: `#4a9eff` (blue)
- Text: `#e0e0e0` (light gray)

### Sidebar Widgets

The sidebar displays three built-in widgets:
1. Search form
2. Categories with post counts
3. Recent posts (last 5)

Additional widgets can be added via WordPress Admin → Appearance → Widgets

## Theme Support

- Title tag
- Post thumbnails
- Automatic feed links
- HTML5 markup
- Navigation menus
- Widget areas

## Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers

## Credits

Created by Will Kolb

Built with assistance from Claude Code

## License

GNU General Public License v2 or later
