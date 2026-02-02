# Login Background Image

## Background Image Setup

Place your custom login background image here as `login-bg.jpg`

### File Details:
- **Filename**: `login-bg.jpg` (or update the CSS in `views/login.php`)
- **Location**: `/assets/images/login-bg.jpg`
- **Recommended Size**: 1920x1080px or higher
- **Format**: JPG or PNG
- **File Size**: Optimized for web (under 500KB recommended)

### Current Implementation:
The background image is set with very low opacity (0.05) to create a subtle texture without interfering with the login form readability.

```css
.login-container::before {
    background-image: url('/RHU%20SYSTEM/assets/images/login-bg.jpg');
    opacity: 0.05;
}
```

### Customization Options:

#### Change Opacity:
```css
/* More visible background */
opacity: 0.1;

/* Less visible background */
opacity: 0.03;
```

#### Change Image:
```css
/* Use a different image */
background-image: url('/RHU%20SYSTEM/assets/images/your-image.jpg');
```

#### Remove Background:
```css
/* Comment out or remove the background-image line */
/* background-image: url('/RHU%20SYSTEM/assets/images/login-bg.jpg'); */
```

### Suggested Image Types:
- Medical/healthcare related imagery
- Clinic interior photos
- Abstract medical patterns
- Nagcarlan landmarks
- Community health activities
- Subtle textures or patterns

### Free Stock Photo Resources:
- **Unsplash**: unsplash.com
- **Pexels**: pexels.com
- **Pixabay**: pixabay.com

**Search terms**: "medical", "healthcare", "clinic", "hospital", "abstract medical", "health pattern"

---

**Note**: The image is optional. The login page looks great even without a background image!
