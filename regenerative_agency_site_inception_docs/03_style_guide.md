# 03 — Style Guide

## Design Direction
The design should feel like a premium, practical, modern growth agency.

It should not look like a random portfolio. It should look like a professional system that helps clients trust the brand quickly.

## Visual Personality
- Modern
- Clean
- Confident
- Warm
- Premium
- Practical
- Conversion-focused
- African-market aware
- Not too corporate
- Not childish
- Not chaotic

## Design Choice
Use a **premium dark-and-light hybrid design**:

- Dark hero sections for authority
- Light content sections for readability
- Orange highlights for energy and memorability
- Cream/soft gray backgrounds for warmth
- Strong cards for services, packages, and products
- Real project mockups for trust

## Color Palette

### Core Colors

| Token | Hex | Usage |
|---|---:|---|
| `primary` | `#ff5f00` | Main CTA, highlights, active states |
| `dark` | `#171717` | Hero background, footer, premium sections |
| `light` | `#DEDEDE` | Light neutral sections |
| `gray-dark` | `#4D4D4D` | Body text, secondary text |
| `white` | `#FFFFFF` | Main backgrounds, text on dark |
| `cream` | `#F7F4EF` | Warm background sections |
| `black-soft` | `#0E0E0E` | Deep text/contrast |
| `border` | `#E8E3DC` | Card borders and dividers |

### Supporting Colors

| Token | Hex | Usage |
|---|---:|---|
| `success` | `#166534` | Success messages |
| `success-soft` | `#DCFCE7` | Success backgrounds |
| `warning` | `#F59E0B` | Warnings and highlights |
| `warning-soft` | `#FEF3C7` | Warning backgrounds |
| `danger` | `#DC2626` | Errors |
| `info` | `#2563EB` | Informational notes |

## Color Usage Rules

### Use Orange For
- Primary buttons
- Active navigation states
- Important numbers
- Icons inside service cards
- Hover accents
- Form focus rings
- Highlighted phrases

### Use Dark For
- Hero background
- Footer
- CTA sections
- Premium offer panels
- Strong contrast sections

### Use Cream/Light For
- Case studies
- Blog cards
- Resource sections
- Testimonials
- Form backgrounds

### Avoid
- Too many bright colors
- Low contrast orange text on white
- Pure black everywhere
- Large blocks of orange background
- Using color only to communicate meaning

## Typography

### Recommended Pairing
- Headings: **Sora**
- Body: **Inter**

### Fallback Stack
```css
--font-heading: "Sora", "Inter", system-ui, sans-serif;
--font-body: "Inter", system-ui, sans-serif;
```

## Type Scale

| Element | Desktop | Mobile |
|---|---:|---:|
| Hero headline | 56–72px | 40–48px |
| Page title | 48–56px | 36–42px |
| Section heading | 36–44px | 30–36px |
| Card heading | 22–28px | 20–24px |
| Body large | 18–20px | 17–18px |
| Body | 16px | 16px |
| Small text | 14px | 14px |
| Micro text | 12px | 12px |

## Typography Rules
- Use bold headings with clear hierarchy.
- Keep paragraphs short.
- Use body text line-height of 1.6–1.75.
- Avoid long centered paragraphs.
- Use sentence case for most headings.
- CTA buttons should use clear action verbs.

## Spacing System

Use an 8-point spacing system.

| Token | Value |
|---|---:|
| `space-1` | 4px |
| `space-2` | 8px |
| `space-3` | 12px |
| `space-4` | 16px |
| `space-6` | 24px |
| `space-8` | 32px |
| `space-12` | 48px |
| `space-16` | 64px |
| `space-24` | 96px |

## Layout Rules

### Maximum Width
- Main content: 1200px
- Reading content: 760px
- Wide sections: 1440px

### Section Padding
- Desktop vertical padding: 80–120px
- Mobile vertical padding: 56–72px

### Grid Rules
- Services: 3-column grid on desktop, 1-column on mobile
- Case studies: 2 or 3-column grid
- Products: 3 or 4-column grid
- Pricing: 3-column grid
- Blog: 3-column grid

## Border Radius

| Element | Radius |
|---|---:|
| Buttons | 12px |
| Cards | 20px |
| Large panels | 28px |
| Images/mockups | 24px |
| Inputs | 12px |

## Shadows

Use soft shadows only.

```css
--shadow-soft: 0 10px 30px rgba(0,0,0,0.08);
--shadow-card: 0 12px 40px rgba(0,0,0,0.10);
--shadow-premium: 0 24px 80px rgba(0,0,0,0.18);
```

Avoid harsh shadows.

## Buttons

### Primary Button
- Background: `#ff5f00`
- Text: white
- Border: none
- Radius: 12px
- Padding: 14px 22px
- Hover: slightly darker orange
- Label examples:
  - Book a Free Strategy Call
  - Start Your Project
  - Request a Quote

### Secondary Button
- Background: transparent or white
- Border: 1px solid border color
- Text: dark
- Hover: light cream background
- Label examples:
  - View Our Work
  - Explore Packages
  - See Case Studies

### WhatsApp Button
- Can use green accent, but should not overpower the brand.
- Use for mobile sticky CTA and contact sections.

## Cards

### Service Card
Must include:
- Icon
- Service/system name
- Short outcome statement
- 3–5 deliverables
- CTA

### Package Card
Must include:
- Package name
- Best for
- Deliverables
- Starting price or quote label
- CTA
- Optional badge: Popular / Best for Schools / Fast Launch

### Case Study Card
Must include:
- Client type
- Problem
- Solution
- Result
- Visual preview
- CTA

### Product Card
Must include:
- Product mockup
- Title
- Category
- Price
- Short description
- CTA

## Imagery

### Use
- Real project mockups
- Website screenshots
- Poster mockups
- Brand guideline previews
- School campaign visuals
- Clean workspace/productivity visuals
- Human images only when authentic

### Avoid
- Generic stock images
- Overly staged corporate photos
- Random 3D illustrations
- Too many abstract graphics
- Images that do not support conversion

## Icon Style
- Line icons or simple filled icons
- Consistent stroke width
- Rounded and modern
- Use icons only to support scanning
- Avoid cartoonish icon packs

## Motion
Use subtle motion:
- Fade in
- Slide up
- Soft hover lift
- Button hover transition
- Card image zoom on hover

Avoid:
- Excessive animations
- Parallax overload
- Auto-moving carousels that hide information
- Slow decorative loaders

## Components Required

### Public Components
- Header
- Mobile menu
- Hero section
- Service cards
- Package cards
- Case study cards
- Product cards
- Testimonial cards
- Logo strip
- FAQ accordion
- CTA section
- Contact form
- Newsletter form
- Blog card
- Resource download card
- Pricing card
- Footer

### Admin Components
- Dashboard stat cards
- Lead status badges
- Order table
- Product editor
- Case study editor
- Page section editor
- File upload component
- Testimonial manager
- Form submission viewer

## Accessibility Rules
- Maintain strong contrast.
- Buttons must be keyboard-focusable.
- Form inputs must have labels.
- Images must have alt text.
- Do not rely on color alone.
- Use readable font sizes.
- Avoid tiny gray text.

## Homepage Visual Direction
The homepage should start with a dark hero:

- Dark background
- White headline
- Orange highlight phrase
- Two CTAs
- Right-side mockup collage
- Trust badges or service categories under CTA

Example hero visual:
A layered mockup showing:
- Logo design
- Website page
- Social media poster
- Lead dashboard
- AI assistant card

This communicates the full system.
