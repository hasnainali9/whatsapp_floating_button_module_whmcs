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
- ✅ Correct: `12345678900` (for +1 234-567-8900)
- ❌ Incorrect: `+1 234-567-8900`

### Company Name
Your business name that will be displayed in the chat window.

### Logo URL
Full URL to your company logo. Example:
- `https://yourdomain.com/assets/logo.png`
- Leave empty if you don't want to use a logo

### Default Message
The message that will be pre-filled when customers click the button. Example:
- "Hello! I would like to know more about your services."
- "Hi, I need help with my order"

### Button Position
- **Bottom Right**: Button appears in the bottom-right corner (default)
- **Bottom Left**: Button appears in the bottom-left corner

### Button Size
- **Small**: 50px diameter
- **Medium**: 60px diameter (recommended)
- **Large**: 70px diameter

### Animation Style
Choose from 5 modern animation effects:
- **Pulse**: Gentle pulsing effect (recommended)
- **Bounce**: Bouncing up and down
- **Shake**: Gentle shake effect
- **Glow**: Glowing shadow effect
- **Swing**: Swinging rotation

### Show Tooltip
Enable or disable the tooltip that appears when hovering over the button.

### Tooltip Text
Customize the text shown in the tooltip. Default: "Chat with us on WhatsApp"

### Homepage Only
- **Yes**: Button only appears on the homepage
- **No**: Button appears on all pages

## Customization

### Changing Colors
To customize the button colors, edit the CSS in `whatsapp_float.php`:

```css
background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
```

Replace the hex codes with your brand colors.

### Adding Custom CSS
You can add additional styling by editing the `<style>` section in the module file.

### Adjusting Position
The button is positioned 30px from the bottom and side. To adjust:

```css
.whatsapp-float-wrapper {
    bottom: 30px; /* Change this value */
    right: 30px;  /* Or this one */
}
```

## Troubleshooting

### Button Not Showing
1. Ensure the module is activated in **Setup → Addon Modules**
2. Check that you've entered a valid phone number
3. Clear your browser cache and WHMCS cache
4. Check if "Homepage Only" is enabled and you're on the right page

### Phone Number Not Working
- Remove all special characters (spaces, dashes, plus signs)
- Include country code
- Example: For +1-555-123-4567, enter: 15551234567

### Animation Not Working
- Clear browser cache
- Check if CSS is loading properly
- Try a different animation style

### Mobile Display Issues
The module is fully responsive. If you encounter issues:
- Clear mobile browser cache
- Ensure viewport meta tag is present in your template
- Test on multiple devices

## Browser Compatibility

- ✅ Chrome (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Edge (latest)
- ✅ Mobile browsers (iOS Safari, Chrome Mobile)

## Requirements

- WHMCS v9.0 or higher
- PHP 7.4 or higher
- Modern web browser with CSS3 support

## Support

For issues, questions, or feature requests, please contact the developer.

## Version History

### Version 1.0.0 (February 2026)
- Initial release
- Multiple animation styles
- Responsive design
- Customizable settings
- Tooltip support
- Position and size options

## License

This module is provided as-is for use with WHMCS installations.

## Credits

Developed with ❤️ for WHMCS v9

---

**Enjoy your new WhatsApp floating button! 🎉**
