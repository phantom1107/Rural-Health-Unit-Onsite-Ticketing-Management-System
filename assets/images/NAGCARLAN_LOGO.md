# Nagcarlan Logo Image

## Logo Setup for Login Page

Place your Nagcarlan logo image here as `nagcarlan-logo.png`

### File Details:
- **Filename**: `nagcarlan-logo.png` (or `.jpg`, `.svg`)
- **Location**: `/assets/images/nagcarlan-logo.png`
- **Recommended Size**: 500x500px or higher (square format)
- **Format**: PNG (with transparent background) or JPG
- **File Size**: Optimized for web (under 200KB recommended)

### Current Implementation:
```html
<img src="/RHU%20SYSTEM/assets/images/nagcarlan-logo.png" 
     alt="RHU Nagcarlan Logo" 
     class="logo-image">
```

### Display Size:
- **Desktop**: 220x220px
- **Mobile**: 150x150px
- **Animation**: Floating effect (moves up and down)

### Fallback:
If the logo image doesn't exist, a green gradient circle with a hospital icon will be displayed automatically.

### Customization:

#### Change Logo Size:
```css
.logo-image {
    width: 250px;  /* Adjust as needed */
    height: 250px;
}
```

#### Change Logo Format:
```html
<!-- For SVG -->
<img src="/RHU%20SYSTEM/assets/images/nagcarlan-logo.svg">

<!-- For JPG -->
<img src="/RHU%20SYSTEM/assets/images/nagcarlan-logo.jpg">
```

#### Remove Animation:
```css
.logo-image {
    animation: none;  /* Removes floating effect */
}
```

### Logo Requirements:
- ✅ Clear and recognizable
- ✅ Works on gradient background
- ✅ Square or circular format preferred
- ✅ High resolution for crisp display
- ✅ Transparent background (PNG) recommended

### Tips:
- Use PNG format with transparent background for best results
- Ensure logo is visible on purple/blue gradient background
- If logo has dark colors, consider adding a white glow/shadow
- Test on both desktop and mobile sizes

---

**Note**: The login page will work with or without the logo image. A beautiful fallback icon is provided automatically!
