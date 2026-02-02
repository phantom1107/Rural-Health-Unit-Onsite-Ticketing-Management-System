# Login Page - Modern Split-Screen Design

## 🎨 Design Overview

A stunning split-screen login page with the Nagcarlan logo on the left and a modern login form on the right.

### Layout Structure:

```
┌─────────────────────────────────────────────────┐
│  LEFT SIDE (Blue)    │    RIGHT SIDE (White)    │
│                      │                           │
│   [Animated Logo]    │    [Login Form]          │
│   RHU Nagcarlan      │    Welcome Back          │
│   Description        │    Email Input           │
│                      │    Password Input        │
│   ✓ Secure Access    │    Remember Me           │
│   ✓ Real-time        │    [Sign In Button]      │
│   ✓ Mobile Friendly  │    Links                 │
│                      │                           │
└─────────────────────────────────────────────────┘
```

## ✨ Key Features

### Left Side - Branding
1. **Animated Logo**
   - 180x180px green gradient circle
   - Hospital icon (white)
   - Floating animation (moves up and down)
   - Glowing effect with blur
   - Rotating gradient background

2. **Brand Text**
   - Large "RHU Nagcarlan" heading
   - Descriptive subtitle
   - White text with shadow

3. **Feature List**
   - 3 key features with icons
   - Glass-morphism icon backgrounds
   - Secure Access, Real-time Updates, Mobile Friendly

4. **Background**
   - Blue gradient (135deg, #2563eb to #1e40af)
   - Animated rotating gradient orb
   - Depth and movement

### Right Side - Login Form
1. **Form Container**
   - White card with rounded corners (24px)
   - Gradient top border (blue, green, purple)
   - Shadow for depth
   - Max-width: 480px

2. **Form Header**
   - "Welcome Back" heading
   - "Sign in to access your account" subtitle

3. **Input Fields**
   - Email and Password inputs
   - Icon on the left (envelope, lock)
   - Custom styling with focus effects
   - Placeholder text
   - Light gray background

4. **Remember Me Checkbox**
   - Custom styled checkbox
   - "Remember me for 30 days" text

5. **Sign In Button**
   - Full width
   - Blue gradient background
   - Ripple effect on hover
   - Lift animation
   - Icon + text

6. **Additional Links**
   - Divider with "or" text
   - "Forgot password?" link
   - "Register here" link

## 🎨 Color Scheme

```css
Primary Blue:    #2563eb
Primary Dark:    #1e40af
Accent Green:    #10b981
Green Dark:      #059669
Purple:          #8b5cf6
Text Dark:       #1e293b
Text Muted:      #64748b
Background:      #f8fafc
Border:          #e2e8f0
White:           #ffffff
```

## 🎭 Animations

### 1. Floating Logo
```css
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}
Duration: 3s, infinite
```

### 2. Rotating Background
```css
@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
Duration: 30s, infinite
```

### 3. Button Ripple
- Expanding circle on hover
- White semi-transparent overlay
- Smooth transition

### 4. Input Focus
- Border color change to blue
- Background change to white
- Box shadow with blue tint

## 📱 Responsive Design

### Desktop (>991px)
- Split-screen layout (50/50)
- Logo: 180x180px
- Full feature list visible
- Form: max-width 480px

### Mobile (<991px)
- Stacked layout (vertical)
- Left side: 40vh height
- Logo: 120px
- Features hidden
- Form: full width with padding

## 🖼️ Background Image

### Location:
`/assets/images/login-bg.jpg`

### Implementation:
```css
.login-container::before {
    background-image: url('/RHU%20SYSTEM/assets/images/login-bg.jpg');
    background-size: cover;
    background-position: center;
    opacity: 0.05;
}
```

### Customization:
- **Opacity**: Adjust from 0.03 to 0.1
- **Image**: Replace with your own
- **Remove**: Comment out background-image line

## 🔧 Functionality

### Form Submission
1. **JavaScript (Primary)**
   - Prevents default form submission
   - Shows loading state
   - Sends AJAX request to API
   - Handles success/error
   - Redirects based on role

2. **PHP Fallback**
   - Server-side processing
   - Session management
   - Error handling
   - Role-based redirect

### Auto-fill Support
- Checks URL parameters
- Pre-fills email and password
- Useful for testing

### Remember Me
- Checkbox for persistent login
- 30-day duration indicated

## 🎯 User Experience

### Visual Feedback
- ✅ Hover effects on all interactive elements
- ✅ Focus states on inputs
- ✅ Loading state on button
- ✅ Error messages with icon
- ✅ Smooth transitions

### Accessibility
- ✅ Proper labels for inputs
- ✅ Keyboard navigation
- ✅ High contrast text
- ✅ Clear error messages
- ✅ Focus indicators

### Performance
- ✅ CSS animations (hardware accelerated)
- ✅ Optimized images
- ✅ Minimal JavaScript
- ✅ Fast load time

## 🚀 Special Features

### 1. Gradient Top Border
- Multi-color gradient (blue, green, purple)
- 6px height
- Adds visual interest

### 2. Glass-morphism
- Feature icons with backdrop blur
- Semi-transparent backgrounds
- Modern aesthetic

### 3. Floating Animation
- Logo gently floats up and down
- Creates dynamic feel
- Draws attention

### 4. Ripple Effect
- Button has expanding ripple on hover
- Provides tactile feedback
- Engaging interaction

### 5. Rotating Orb
- Background gradient rotates slowly
- Adds depth and movement
- Subtle and elegant

## 📋 Customization Guide

### Change Logo Size:
```css
.login-logo {
    width: 200px;  /* Adjust size */
    height: 200px;
}
```

### Change Colors:
```css
/* Left side background */
.login-left {
    background: linear-gradient(135deg, #YOUR_COLOR 0%, #YOUR_COLOR 100%);
}

/* Button color */
.btn-login {
    background: linear-gradient(135deg, #YOUR_COLOR, #YOUR_COLOR);
}
```

### Change Animation Speed:
```css
/* Faster floating */
animation: float 2s ease-in-out infinite;

/* Slower rotation */
animation: rotate 60s linear infinite;
```

### Adjust Form Width:
```css
.login-form-container {
    max-width: 500px;  /* Wider form */
}
```

## ✅ Checklist

- [x] Split-screen layout
- [x] Animated logo on left
- [x] Modern form on right
- [x] Background image support
- [x] Responsive design
- [x] Smooth animations
- [x] Working functionality
- [x] Error handling
- [x] Loading states
- [x] Accessibility features

---

**Result**: A beautiful, modern login page that's both functional and visually stunning! 🎉
