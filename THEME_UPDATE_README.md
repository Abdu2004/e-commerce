# E-Commerce Pink Cosmetics Theme Update

## What Changed

### Theme (Pink/Cosmetics)
- **Color palette**: Soft pink (#d6336c primary) with gradient accents
- **Fonts**: Playfair Display (fancy serif for headings) + Inter (clean body text)
- **Icons**: Font Awesome 6.5.1 used throughout
- **Shadows/Borders**: Soft pink-tinted shadows, warm border colors
- **Buttons**: Gradient pink buttons with hover animations
- **Cards**: Subtle pink borders with smooth hover transitions

### New Feature: Store Logo Upload
- Super Admin can upload a store logo/icon from **Settings** page
- Logo appears in: storefront header, admin sidebar, login pages
- Supports: JPG, PNG, GIF, WebP, SVG
- Stored in: `uploads/logo/`
- Can be removed/replaced at any time

### Subcategory Display
- Category page now shows subcategory pills for easy navigation
- Products from subcategories are included when viewing parent category
- Breadcrumb-style category link on product detail page

### Fixes & Improvements
- Sticky header on storefront
- Better responsive design (mobile grid adjustments)
- Stock status indicators with icons
- Hero banner on homepage with store branding
- Improved admin sidebar with section labels
- Better form focus states (pink glow effect)
- Consistent Font Awesome icons on all actions

## Installation Steps

1. **Run the SQL migration** in phpMyAdmin:
   ```sql
   INSERT INTO settings (setting_key, setting_value) 
   VALUES ('store_logo', '')
   ON DUPLICATE KEY UPDATE setting_key = setting_key;
   ```

2. **Create the logo upload directory**:
   ```
   mkdir uploads/logo
   ```
   Make sure it's writable by your web server.

3. **Replace the following files** in your project (back up originals first!):
   - `assets/css/style.css`
   - `assets/css/admin.css`
   - `admin/settings.php`
   - `admin/dashboard.php`
   - `admin/superadmin_dashboard.php`
   - `admin/partials/sidebar.php`
   - `admin/login.php`
   - `auth/login.php`
   - `auth/register.php`
   - `partials/storefront_header.php`
   - `partials/storefront_footer.php`
   - `index.php`
   - `customer/product.php`
   - `customer/category.php`

4. **Test**: Clear browser cache and reload. The pink theme should be live.

## File Map
```
e-commerce/
├── assets/css/
│   ├── style.css          ← NEW (pink storefront theme)
│   └── admin.css          ← NEW (pink admin theme)
├── admin/
│   ├── partials/sidebar.php ← UPDATED (logo + section labels)
│   ├── login.php          ← UPDATED (pink theme + logo)
│   ├── dashboard.php      ← UPDATED (pink theme)
│   ├── superadmin_dashboard.php ← UPDATED (pink theme)
│   └── settings.php       ← UPDATED (+ store logo upload)
├── auth/
│   ├── login.php          ← UPDATED (pink theme + logo)
│   └── register.php       ← UPDATED (pink theme + logo)
├── customer/
│   ├── product.php        ← UPDATED (pink theme + category link)
│   └── category.php       ← UPDATED (+ subcategory pills)
├── partials/
│   ├── storefront_header.php ← UPDATED (logo + sticky + icons)
│   └── storefront_footer.php ← UPDATED (pink heart)
├── index.php              ← UPDATED (hero banner + theme)
├── uploads/logo/          ← NEW directory for store logo
└── migration_add_store_logo.sql ← Run this in phpMyAdmin
```
