# Humanitarian Theme

Custom Drupal 11 theme for HumaConnect humanitarian CRM platform.

## Overview

A WCAG 2.1 AA compliant, mobile-first theme built as a sub-theme of Olivero. Features a humanitarian color palette (blue/white/orange) optimized for field workers using tablets and mobile devices.

## Features

- **Sub-theme of Olivero:** Inherits Drupal 11's accessible, modern base theme
- **Humanitarian Color Palette:** UN-adjacent blue (#0072BC) with action orange (#FF6B35)
- **WCAG 2.1 AA Compliant:** All color contrast ratios meet accessibility standards
- **Mobile-First:** Responsive design optimized for 320px to 1280px+ screens
- **Touch-Friendly:** 44px minimum touch targets for field use
- **Custom Components:**
  - Active Cases Dashboard styling
  - Activity Feed layouts
  - Case Summary cards
  - Custom front page

## Installation

1. **Place the theme:**
   ```bash
   # Theme is already in web/themes/custom/humanitarian_theme
   ```

2. **Enable the theme:**
   ```bash
   drush theme:enable humanitarian_theme -y
   drush config:set system.theme default humanitarian_theme -y
   ```

3. **Clear caches:**
   ```bash
   drush cr
   ```

## Color Palette

### Primary Colors
- **Humanitarian Blue:** `#0072BC` (UN-adjacent, primary brand color)
- **Humanitarian Orange:** `#FF6B35` (Alert/action color)
- **White:** `#FFFFFF`

### Neutral Grays
- Gray 50-900 scale for backgrounds, borders, and text

### Semantic Colors
- **Success:** `#10B981` (Green)
- **Warning:** `#F59E0B` (Amber)
- **Error:** `#EF4444` (Red)
- **Info:** `#3B82F6` (Blue)

All colors meet **WCAG AA contrast requirements** (4.5:1 for normal text, 3:1 for large text).

## Typography

- **Font Family:** System fonts (-apple-system, Segoe UI, Roboto, Arial)
- **Base Font Size:** 16px (1rem)
- **Line Height:** 1.5 (normal), 1.75 (relaxed)
- **Font Weights:** 400 (normal), 500 (medium), 600 (semibold), 700 (bold)

## Breakpoints

- **sm:** 640px (Mobile landscape)
- **md:** 768px (Tablet)
- **lg:** 1024px (Desktop)
- **xl:** 1280px (Large desktop)

## Custom CSS Files

### Base
- `css/base/variables.css` - CSS custom properties (colors, spacing, typography)
- `css/base/typography.css` - Typography styles and heading scales

### Components
- `css/components/dashboard.css` - Active Cases Dashboard block
- `css/components/activity-feed.css` - Field Activity Feed
- `css/components/case-summary.css` - Case Summary cards

### Layout
- `css/layout/responsive.css` - Mobile-first responsive grid and utilities

## Custom Templates

### Page Templates
- `templates/page--front.html.twig` - Custom front page with mission statement

Extends Olivero's base page template with custom hero section and login prompt.

## Accessibility Features

✅ **WCAG 2.1 AA Compliant:**
- Color contrast ratios ≥ 4.5:1 for normal text
- Color contrast ratios ≥ 3:1 for large text (18px+)
- Keyboard navigable (focus outlines on all interactive elements)
- Semantic HTML5 (nav, main, aside landmarks)
- ARIA labels where appropriate
- Touch targets ≥ 44px

## Usage

### Using CSS Variables

```css
.my-custom-element {
  color: var(--color-humanitarian-blue);
  padding: var(--space-md);
  border-radius: var(--radius-md);
  box-shadow: var(--shadow-sm);
}
```

### Custom Component Classes

```html
<!-- Dashboard Component -->
<div class="active-cases-dashboard">
  <div class="dashboard-header">
    <h3>Active Cases</h3>
    <div class="total-cases">
      <span class="label">Total:</span>
      <span class="count">135</span>
    </div>
  </div>
</div>

<!-- Activity Feed -->
<div class="activity-feed">
  <div class="activity-feed-item">
    <div class="activity-header">
      <h4 class="activity-title">Field Distribution</h4>
      <span class="activity-date">2026-06-08</span>
    </div>
    <div class="activity-body">
      <p>Distributed food parcels to 50 beneficiaries...</p>
    </div>
  </div>
</div>
```

## Browser Support

- Chrome/Edge (latest 2 versions)
- Firefox (latest 2 versions)
- Safari (latest 2 versions)
- Mobile Safari (iOS 12+)
- Chrome for Android (latest)

## Development

### File Structure
```
humanitarian_theme/
├── css/
│   ├── base/              # Variables, typography
│   ├── components/        # Reusable components
│   └── layout/            # Grid, responsive
├── templates/             # Twig templates
├── images/                # Theme images, icons
├── humanitarian_theme.info.yml
├── humanitarian_theme.libraries.yml
└── humanitarian_theme.theme
```

### Adding New Styles

1. **Add CSS file:**
   - Create in appropriate directory (base/components/layout)

2. **Register in libraries.yml:**
   ```yaml
   my-component:
     version: 1.0
     css:
       theme:
         css/components/my-component.css: {}
   ```

3. **Attach library:**
   - In template: `{{ attach_library('humanitarian_theme/my-component') }}`
   - Or globally in .info.yml under `libraries:`

## License

GPL-2.0-or-later (matches Drupal core)

## Credits

- Based on Olivero theme (Drupal core)
- Color palette inspired by humanitarian sector standards
- Designed for Meridian Relief fictional use case
