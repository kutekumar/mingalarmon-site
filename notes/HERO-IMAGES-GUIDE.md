# Hero Background Images Guide

## Required Images

You need to add two hero background images to the `assets/` folder:

### 1. hero-light.png
**For Light Mode**
- **Location**: `mingalarmon/assets/hero-light.png`
- **Recommended Size**: 1920x1080px (Full HD) or higher
- **Style**: Elegant, professional, subtle
- **Color Palette**: 
  - Gold tones: #C29A54, #D4AF78
  - Soft whites and light grays
  - Champagne accents
- **Content Ideas**:
  - Abstract geometric patterns
  - Soft gradient overlays
  - Minimalist business-themed imagery
  - Elegant lines and shapes
  - Tech/digital elements (subtle)

### 2. hero-dark.png
**For Dark Mode**
- **Location**: `mingalarmon/assets/hero-dark.png`
- **Recommended Size**: 1920x1080px (Full HD) or higher
- **Style**: Elegant, professional, subtle
- **Color Palette**:
  - Dark navy/charcoal: #1a1a2e, #2d2d3a
  - Gold accents: #C29A54, #D4AF78
  - Deep grays and blacks
- **Content Ideas**:
  - Similar to light version but with dark background
  - Gold/champagne highlights
  - Subtle glowing effects
  - Dark elegance theme

## Design Tips

1. **Keep it Subtle**: Images will be displayed at 12-15% opacity
2. **High Quality**: Use professional, high-resolution images
3. **Optimize**: Compress images to keep file size under 500KB
4. **Test Both Themes**: Ensure images look good in both modes
5. **Avoid Text**: Don't include text in the images
6. **Center Focus**: Important elements should be in the center
7. **Blur-friendly**: Images work well with subtle blur effects

## Free Stock Photo Resources

- **Unsplash**: https://unsplash.com/
- **Pexels**: https://pexels.com/
- **Pixabay**: https://pixabay.com/

Search terms:
- "abstract gold background"
- "elegant business background"
- "luxury technology"
- "geometric patterns gold"
- "minimalist professional background"

## AI Generation Prompts

If using AI image generators (Midjourney, DALL-E, etc.):

**Light Mode Prompt**:
```
Elegant abstract background with soft gold and champagne tones, geometric patterns, 
professional business aesthetic, minimalist design, light background, subtle gradients, 
luxury feel, 16:9 aspect ratio, high quality
```

**Dark Mode Prompt**:
```
Elegant abstract background with dark navy and charcoal tones, gold accents, 
geometric patterns, professional business aesthetic, minimalist design, 
dark background, subtle glowing effects, luxury feel, 16:9 aspect ratio, high quality
```

## Quick Placeholder Solution

If you need a quick solution, you can:
1. Use a solid color or gradient
2. Create simple geometric patterns in Figma/Canva
3. Use CSS gradients only (remove background-image references)

## Current Implementation

The images are set up in `css/styles.css`:
```css
.hero-bg-image {
    background-image: url('../assets/hero-light.png');
    opacity: 0.15;
}

.dark .hero-bg-image {
    background-image: url('../assets/hero-dark.png');
    opacity: 0.12;
}
```

If images are not available, the gradient overlay will still provide an elegant background.

---

**Note**: Once you add the images, the website will automatically use them. No code changes needed!
