# WhatsApp Floating Button Module for WHMCS

> A modern, feature-rich WhatsApp floating button addon module for WHMCS that adds a beautiful, interactive WhatsApp chat widget to your website.

[![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)](https://github.com/yourusername/whatsapp-float)
[![WHMCS](https://img.shields.io/badge/WHMCS-7%2B%20%7C%208%2B%20%7C%209%2B-brightgreen.svg)](https://www.whmcs.com/)
[![PHP](https://img.shields.io/badge/PHP-7.2%2B-purple.svg)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-MIT-orange.svg)](LICENSE)

## ✨ Features

### 🎨 **Modern Chat Interface**
- **Interactive Chat Popup** - Click the button to open a WhatsApp-style chat window
- **Customizable Greeting** - Set your own welcome message in the chat bubble
- **Message Composer** - Users can type and edit their message before sending
- **Smooth Animations** - Spring-bounce effects with glass-morphism design

### 🎯 **Highly Configurable**
- **5 Animation Styles** - Pulse, Bounce, Shake, Glow, and Swing effects
- **Position Control** - Place button on bottom-right or bottom-left
- **Size Options** - Small (50px), Medium (60px), or Large (70px)
- **Logo Customization** - Upload company logo with object-fit and position controls
- **Smart Display** - Show on homepage only or all pages
- **Tooltip Support** - Customizable hover tooltips

### 📱 **Responsive & Accessible**
- Fully responsive design (mobile, tablet, desktop)
- Touch-friendly tap targets (44px minimum)
- Keyboard accessible (Enter to send, Shift+Enter for new line)
- ARIA labels for screen readers
- Auto-growing textarea

### 🚀 **Developer Friendly**
- Clean, documented code
- Hook-based architecture (follows WHMCS best practices)
- No template modifications required
- Compatible with all WHMCS themes
- Easy to customize CSS/JS

## 📦 Installation

### Prerequisites
- WHMCS 7.0 or higher
- PHP 7.2 or higher
- Active WHMCS installation with admin access

### Step-by-Step Installation

1. **Download & Upload the Module**
   ```bash
   # Your WHMCS installation structure should be:
   /modules/addons/whatsapp_float/
   ├── whatsapp_float.php    # Main module file
   └── hooks.php             # Hook registrations
   ```
   
   - Download the module files
   - Upload the entire `whatsapp_float` folder to `/modules/addons/`
   - Ensure both `whatsapp_float.php` and `hooks.php` are present

2. **Set Proper Permissions**
   ```bash
   chmod 644 whatsapp_float.php
   chmod 644 hooks.php
   ```

3. **Activate the Module**
   - Log in to **WHMCS Admin Panel**
   - Navigate to **Setup → Addon Modules**
   - Find "WhatsApp Floating Button" in the list
   - Click **Activate**
   - ✅ You should see "Activated Successfully" message

4. **Configure the Module**
   - Click **Configure** next to the module
   - Fill in the required settings (see Configuration section below)
   - Click **Save Changes**

5. **Verify Installation**
   - Open your WHMCS homepage in an incognito/private window
   - Look for the floating WhatsApp button in the bottom corner
   - Click it to test the chat popup functionality

### Troubleshooting Installation

**Button Not Showing?**
- Verify `hooks.php` exists in `/modules/addons/whatsapp_float/`
- Check that Phone Number is filled in the configuration
- Temporarily enable "Force Show (Troubleshooting)" in settings
- Clear browser cache and WHMCS template cache
- Check browser console for JavaScript errors

**Parse Errors?**
- Ensure PHP version is 7.2 or higher
- Check file encoding is UTF-8 without BOM
- Verify both files uploaded completely (check file sizes)

## ⚙️ Configuration Options

Access configuration at: **WHMCS Admin → Setup → Addon Modules → WhatsApp Floating Button → Configure**

### Core Settings

#### **Phone Number** (Required)
Your WhatsApp business number with country code (digits only).

**Format**: Remove all spaces, dashes, plus signs, and parentheses
```
❌ Wrong: +1 (234) 567-890
❌ Wrong: +1234567890
✅ Correct: 1234567890

❌ Wrong: +44 20 1234 5678
✅ Correct: 442012345678
```

#### **Company Name** (Required)
Your business name displayed in the chat header.
```
Example: "Acme Support Team"
```

#### **Logo URL** (Optional)
Full URL to your company logo (shown as avatar in chat header).
```
Example: https://yourdomain.com/assets/logo.png
Formats: PNG, JPG, WEBP (square images work best)
```

#### **Logo Object Fit**
How the logo fits inside the circular avatar:
- **Cover** (default) - Fill and crop to cover circle (best for profile photos)
- **Contain** - Fit entire logo inside without cropping (best for logos with transparency)
- **Fill** - Stretch to fill the circle
- **Scale Down** - Show at original size or smaller

#### **Logo Position**
Logo alignment inside the avatar circle:
- **Center** (default) - Centered alignment
- **Top/Bottom/Left/Right** - Edge alignment
- **Corners** - Top Left, Top Right, Bottom Left, Bottom Right

### Message Settings

#### **Default Message**
Pre-filled message in the chat textarea when user opens the popup.
```
Example: "Hello! I would like to know more about your hosting services."
Max: 500 characters
```

#### **Greeting Message**
The welcome message shown in the chat bubble (appears above the input).
```
Default: "Hi! How can we help you?"
Examples:
  - "👋 Welcome! How can we assist you today?"
  - "Need help? We're here for you!"
  - "Hello! Ready to chat?"
```

### Appearance Settings

#### **Button Position**
Where the floating button appears on the page.
- **Bottom Right** (default) - Standard position
- **Bottom Left** - Alternative position

#### **Button Size**
Size of the circular floating button.
- **Small** - 50px diameter
- **Medium** - 60px diameter (default)
- **Large** - 70px diameter

#### **Animation Style**
Visual effect applied to the button.
- **Pulse** (default) - Subtle scale animation
- **Bounce** - Up and down bouncing
- **Shake** - Left-right shaking
- **Glow** - Glowing shadow effect
- **Swing** - Swinging rotation

#### **Show Tooltip**
Enable/disable the hover tooltip that appears next to the button.
- **Yes** (default) - Show tooltip on hover
- **No** - Hide tooltip

#### **Tooltip Text**
Custom text for the hover tooltip.
```
Default: "Chat with us on WhatsApp"
Examples:
  - "Need help? Click to chat!"
  - "WhatsApp Support Available"
  - "Contact us now"
```

### Display Settings

#### **Homepage Only**
Control which pages display the button.
- **Yes** (default) - Show only on homepage
- **No** - Show on all client area pages

#### **Force Show (Troubleshooting)**
Override homepage detection (for debugging).
- **Off** (default) - Respect "Homepage Only" setting
- **On** - Force display on all pages regardless of detection

> **Note**: Enable "Force Show" temporarily if the button isn't appearing on the homepage.

## 🎨 Customization

### Custom Styling
The module uses inline styles for easy customization. To modify the design:

1. **Edit Colors**
   - Locate the `<style>` section in `whatsapp_float.php`
   - Modify gradient colors, shadows, and backgrounds
   ```css
   /* Button gradient */
   background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
   
   /* Send button gradient */
   background: linear-gradient(135deg, #25D366 0%, #1fa855 100%);
   ```

2. **Adjust Positioning**
   ```css
   .whatsapp-float-wrapper {
       bottom: 30px;  /* Distance from bottom */
       right: 30px;   /* Distance from right */
   }
   ```

3. **Modify Popup Size**
   ```css
   .whatsapp-chat-popup {
       width: 360px;  /* Popup width */
   }
   ```

### Advanced Customization
For developers who want to extend functionality:

- **Add Custom Events**: Modify the JavaScript in `whatsapp_float_generateHTML()`
- **Custom Animations**: Add new `@keyframes` in the CSS section
- **Theme Integration**: Hook into WHMCS template variables in `hooks.php`

## 🔧 Technical Details

### File Structure
```
whatsapp_float/
├── whatsapp_float.php    # Main module file with HTML generator
├── hooks.php             # WHMCS hook registrations
└── README.md             # This file
```

### How It Works
1. **Hook Loading**: WHMCS auto-loads `hooks.php` from addon modules
2. **Settings Cached**: `ClientAreaPage` hook loads settings once per request
3. **Injection**: `ClientAreaFooterOutput` and `FrontEndOutput` inject the button HTML
4. **Deduplication**: Global flag prevents double injection
5. **Homepage Detection**: Multi-method detection for reliable homepage identification

### Hooks Used
- `ClientAreaPage` - Load and cache module settings
- `ClientAreaFooterOutput` - Primary injection point
- `FrontEndOutput` - Fallback for themes without footer output

### Database Schema
Settings stored in `tbladdonmodules`:
- `module` = 'whatsapp_float'
- `setting` = field name
- `value` = field value

## 🐛 Troubleshooting

### Button Not Appearing

**Check 1: Module Activated?**
```
Admin → Setup → Addon Modules → WhatsApp Floating Button → [Activated?]
```

**Check 2: Phone Number Filled?**
```
Configure → Phone Number → Must have value
```

**Check 3: Homepage Detection**
```
Configure → Force Show (Troubleshooting) → Turn ON temporarily
```

**Check 4: Files Present?**
```bash
# Verify both files exist:
/modules/addons/whatsapp_float/whatsapp_float.php
/modules/addons/whatsapp_float/hooks.php
```

**Check 5: Browser Console**
```
Press F12 → Console tab → Look for JavaScript errors
```

### Chat Popup Not Opening

1. **Clear Browser Cache**: Hard refresh (Ctrl+Shift+R / Cmd+Shift+R)
2. **Check JavaScript**: Look for console errors
3. **Test Different Browser**: Rule out browser-specific issues
4. **Disable Ad Blockers**: Some may interfere with the popup

### Logo Not Displaying

1. **Check URL**: Must be full URL (https://...)
2. **Check Image Format**: Use PNG, JPG, or WEBP
3. **Try Different Object Fit**: Switch from "Cover" to "Contain"
4. **Check CORS**: Ensure image is accessible from your domain

### Message Not Pre-filling

1. **Special Characters**: Avoid emojis in default message
2. **URL Encoding**: Module handles encoding automatically
3. **Message Length**: Keep under 500 characters

### Mobile Issues

1. **Button Too Small**: Increase button size to "Large"
2. **Popup Off Screen**: Module is responsive, check viewport meta tag
3. **Touch Not Working**: Ensure touch events aren't blocked by theme CSS

### Performance Issues

The module is lightweight (<10KB total). If you notice issues:
- **Minimize CSS/JS**: Already minified in production
- **Cache Static Assets**: Use CDN for logo images
- **Lazy Load**: Module loads on page render, no external dependencies

## 📊 Browser Compatibility

| Browser | Version | Status |
|---------|---------|--------|
| Chrome | 90+ | ✅ Full Support |
| Firefox | 88+ | ✅ Full Support |
| Safari | 14+ | ✅ Full Support |
| Edge | 90+ | ✅ Full Support |
| iOS Safari | 14+ | ✅ Full Support |
| Chrome Mobile | Latest | ✅ Full Support |
| Opera | Latest | ✅ Full Support |
| Samsung Internet | Latest | ✅ Full Support |

**Features Used:**
- CSS Grid/Flexbox (Full support)
- CSS Custom Properties (Full support)
- ES6 JavaScript (Transpiled for compatibility)
- CSS Animations (Hardware accelerated)

## 🚀 Performance

- **File Size**: ~8KB (PHP + hooks)
- **CSS Size**: ~4KB inline
- **JavaScript**: ~2KB inline, vanilla JS (no dependencies)
- **Load Time**: <5ms (inline, no external requests)
- **Render Blocking**: None (injected at footer)

## 📋 Requirements

### Minimum Requirements
- **WHMCS**: 7.0+
- **PHP**: 7.2+
- **Database**: MySQL 5.7+ / MariaDB 10.2+
- **Browser**: Modern browser with JavaScript enabled

### Recommended
- **WHMCS**: 8.0+
- **PHP**: 7.4+ or 8.0+
- **SSL**: HTTPS enabled (for WhatsApp compatibility)
- **Theme**: Any WHMCS theme with footer output

## 📝 Changelog

### Version 1.0.0 (February 4, 2026)
#### 🎉 Initial Release
- ✅ Interactive chat popup window
- ✅ Customizable greeting message
- ✅ Logo object-fit and position controls
- ✅ 5 animation styles (Pulse, Bounce, Shake, Glow, Swing)
- ✅ Responsive design (mobile, tablet, desktop)
- ✅ Position control (left/right)
- ✅ Size options (small, medium, large)
- ✅ Tooltip support with custom text
- ✅ Homepage-only display option
- ✅ Force show troubleshooting mode
- ✅ Modern WhatsApp-style UI
- ✅ Auto-growing message textarea
- ✅ Keyboard shortcuts (Enter to send, Shift+Enter new line)
- ✅ Click-outside to close
- ✅ ARIA accessibility labels
- ✅ Glass-morphism design effects
- ✅ Smooth spring animations

## 🤝 Support & Contributing

### Getting Help
- **Documentation**: Read this README thoroughly
- **Troubleshooting**: Check the troubleshooting section above
- **WHMCS Forums**: Search for similar issues
- **Developer**: Contact module developer for support

### Reporting Issues
When reporting issues, please include:
1. WHMCS version
2. PHP version
3. Browser and version
4. Steps to reproduce
5. Screenshots (if applicable)
6. Browser console errors (if any)

### Feature Requests
We welcome feature suggestions! Please provide:
- Clear use case
- Expected behavior
- Mock-ups (if UI related)

## 📄 License

This module is provided as-is for use with WHMCS installations.

**Copyright © 2026 Boostala**

Permission is hereby granted to use, copy, and modify this software for use with WHMCS installations, subject to the following conditions:

- The above copyright notice shall be included in all copies
- The software is provided "as is" without warranty
- The authors are not liable for any damages arising from use

## 🙏 Credits

**Developed by**: Boostala  
**Framework**: WHMCS Addon Module System  
**Icons**: WhatsApp Official Logo (used under fair use)  
**Design Inspiration**: WhatsApp Web Interface

### Technologies Used
- PHP 7.2+
- WHMCS Hook System
- Vanilla JavaScript (no dependencies)
- CSS3 (Grid, Flexbox, Animations)
- HTML5

---

<div align="center">

**Made with ❤️ for the WHMCS Community**

[Report Bug](https://github.com/yourusername/whatsapp-float/issues) · [Request Feature](https://github.com/yourusername/whatsapp-float/issues)

</div>

