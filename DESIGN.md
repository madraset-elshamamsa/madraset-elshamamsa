---
name: Madraset El Shamamsa
description: Arabic-first Coptic education site with warm, reverent, clear UI.
colors:
  madrasa-dark: "#243a51"
  madrasa-light: "#4673a2"
  section-blue: "#e3f2fd"
  light-grey: "#fafafa"
  divider-grey: "#c6c6c6"
  al7an: "#7e4296"
  taqs: "#6d4c41"
  coptic: "#880e4f"
  tari5: "#636e72"
  wa3za: "#c0392b"
  kotob: "#1b5e20"
  yellow-dark: "#f57f17"
  yellow-light: "#fff9c4"
  cartoon-light: "#fbf1dd"
  cartoon-dark: "#e4a11b"
  dark-bg: "#1a1a1a"
  dark-surface: "#2d2d2d"
  dark-border: "#404040"
  dark-text: "#e0e0e0"
typography:
  display:
    fontFamily: "Cairo, Arial, sans-serif"
    fontWeight: 300
    lineHeight: 1.2
    letterSpacing: "normal"
  headline:
    fontFamily: "Cairo, Arial, sans-serif"
    fontWeight: 400
    lineHeight: 1.3
    letterSpacing: "normal"
  body:
    fontFamily: "Cairo, Arial, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.6
    letterSpacing: "normal"
  label:
    fontFamily: "Cairo, Arial, sans-serif"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "normal"
rounded:
  sm: "4px"
  md: "8px"
  lg: "15px"
  pill: "25px"
  circle: "50%"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "32px"
  section: "2.8rem"
components:
  button-primary:
    backgroundColor: "{colors.madrasa-light}"
    textColor: "#ffffff"
    rounded: "{rounded.sm}"
    padding: "0.5rem 1rem"
  button-primary-hover:
    backgroundColor: "{colors.madrasa-dark}"
    textColor: "#ffffff"
    rounded: "{rounded.sm}"
  card-default:
    backgroundColor: "#ffffff"
    textColor: "{colors.madrasa-dark}"
    rounded: "{rounded.md}"
    padding: "1rem"
  note-primary:
    backgroundColor: "#dfeefd"
    textColor: "{colors.madrasa-dark}"
    rounded: "{rounded.sm}"
    padding: "1rem"
---

# Design System: Madraset El Shamamsa

## 1. Overview

**Creative North Star: "The Clear Church School"**

The interface should feel like a calm Arabic church classroom: structured, welcoming, and reverent. It carries educational content first, with color and components helping users orient themselves across lessons, hymns, rites, history, books, and sermons.

This is not a blank-slate redesign. The current system is built on MDB, Bootstrap-shaped PHP templates, Cairo typography, a blue school identity, and library-specific color cues. Future UI work should refine that system, not replace it with generic SaaS patterns or decorative layouts that distract from study.

**Key Characteristics:**
- Arabic-first and RTL-native.
- Warm, reverent, and clear rather than loud or playful.
- MDB-compatible for legacy surfaces.
- Library colors used as wayfinding, not page-wide decoration.
- Light and dark themes must both preserve contrast and content hierarchy.

## 2. Colors

The palette is anchored by school blue and supported by content-library colors that identify subject areas.

### Primary
- **School Navy** (`madrasa-dark`): Used for headings, strong text, dark buttons, and identity-bearing surfaces.
- **School Blue** (`madrasa-light`): Used for active navigation, primary accents, and default school UI emphasis.

### Secondary
- **Hymns Purple** (`al7an`): Hymn and alhan library identity.
- **Rites Brown** (`taqs`): Rites and liturgy content identity.
- **Coptic Burgundy** (`coptic`): Coptic language content identity.
- **History Slate** (`tari5`): History content identity.
- **Sermon Red** (`wa3za`): Sermons and exhortation content identity.
- **Books Green** (`kotob`): Book and download content identity.

### Tertiary
- **Lesson Gold** (`yellow-dark`) and **Lesson Wash** (`yellow-light`): Warm educational emphasis and highlight states.
- **Cartoon Cream** (`cartoon-light`) and **Cartoon Gold** (`cartoon-dark`): Child-facing or illustrated content accents.

### Neutral
- **Section Blue Wash** (`section-blue`): Quiet section backgrounds.
- **Light Grey** (`light-grey`): Low-emphasis page and card backgrounds.
- **Divider Grey** (`divider-grey`): Section divider lines.
- **Dark Surface** (`dark-surface`), **Dark Border** (`dark-border`), and **Dark Text** (`dark-text`): Dark-mode structural tokens.

### Named Rules

**The Wayfinding Color Rule.** Library colors identify subject areas; they must not become unrelated decoration.

**The Blue Identity Rule.** When a surface needs generic school identity, use School Navy and School Blue before inventing a new accent.

## 3. Typography

**Display Font:** Cairo, with Arial and sans-serif fallback  
**Body Font:** Cairo, with Arial and sans-serif fallback  
**Label/Mono Font:** Cairo unless a technical context requires monospace

**Character:** The typography is readable, Arabic-first, and educational. It should avoid dramatic Latin-first display choices unless a specific page has a separate approved brand direction.

### Hierarchy
- **Display** (300 weight, generous line-height): Page titles, major section headings, and reverent hero moments.
- **Headline** (400 weight): Section headings, card titles, and content group labels.
- **Title** (400-700 weight): Component headings, tabs, and active navigation labels.
- **Body** (400 weight, 1rem base): Arabic reading text. Keep long prose in `.text-readable`-style widths around 65-75 characters where possible.
- **Label** (700 weight): Buttons, badges, important form labels, and compact navigation states.

### Named Rules

**The Arabic Readability Rule.** Never choose typography, tight spacing, or clipped containers that make Arabic harder to read on mobile.

**The No-Mojibake Rule.** Arabic, Coptic, and transliterated content must be stored and rendered as real UTF-8 text.

## 4. Elevation

The site primarily uses MDB's material-style elevation and Bootstrap cards, with custom surfaces kept restrained. Depth should clarify grouping or interactive state, not create decorative glass panels. Dark mode should rely more on tonal layering and borders than heavy shadows.

### Shadow Vocabulary
- **MDB default elevation:** Use existing MDB card, modal, dropdown, and button shadows before introducing custom shadows.
- **Chatbot panel shadow** (`0 0 128px 0 rgba(0,0,0,0.1), 0 32px 64px -48px rgba(0,0,0,0.5)`): Reserved for floating assistant surfaces, not normal content cards.
- **Dark prominent shadow** (`0 1rem 2.5rem rgba(0,0,0,0.4)`): Reserved for dark-mode emphasis surfaces that must lift above the page.

### Named Rules

**The Content-First Elevation Rule.** Educational content cards should feel stable and readable; avoid dramatic floating-card treatments unless the component is truly transient or modal.

## 5. Components

### Buttons
- **Shape:** MDB-compatible small radius by default (`4px`), with pill or rounded variants only where existing MDB classes already use them.
- **Primary:** School Blue or School Navy with white text.
- **Hover / Focus:** Darken toward School Navy and preserve visible focus. Do not remove keyboard focus outlines without replacing them with an accessible treatment.
- **Secondary / Ghost:** Use MDB/Bootstrap variants first, then scoped custom styles only when a page needs a clear visual reason.

### Chips
- **Style:** Use badges or pills for compact category labels.
- **State:** Active or selected chips should use the relevant library color or School Blue; inactive chips should stay neutral and readable.

### Cards / Containers
- **Corner Style:** Default Bootstrap/MDB radii, normally around `4px` to `8px`.
- **Background:** White or Light Grey in light mode; Dark Surface in dark mode.
- **Shadow Strategy:** MDB elevation where already established; otherwise prefer borders and spacing.
- **Border:** Dark mode needs explicit `dark-border` separation.
- **Internal Padding:** Use Bootstrap spacing rhythm; avoid nested cards.

### Inputs / Fields
- **Style:** MDB `form-outline` and Bootstrap form controls are the default patterns.
- **Focus:** Use School Blue focus borders or MDB focus states.
- **Error / Disabled:** Preserve semantic error colors and make disabled states legible in both themes.

### Navigation
- **Style:** The shared navbar and pills/tabs are MDB-compatible and RTL-aware. Active nav states use School Blue; hover states may shift toward School Navy.
- **Mobile:** Keep collapse/offcanvas behavior predictable and large enough for touch.

### Section Dividers
- **Style:** `.divider-new` is the established major-title divider. It should frame important headings, not appear before every minor subsection.

## 6. Do's and Don'ts

### Do:
- **Do** preserve Arabic-first RTL layout and test mobile widths before calling UI work complete.
- **Do** reuse MDB, Bootstrap, `shamamsa-mef-common.css`, and `shamamsa-dark-theme.css` patterns before adding new one-off systems.
- **Do** use content-library colors for wayfinding across hymns, rites, Coptic, history, sermons, and books.
- **Do** keep text contrast at WCAG AA where practical in both light and dark themes.
- **Do** prefer calm hierarchy, readable prose widths, and clear scan paths for lessons and articles.

### Don't:
- **Don't** use generic SaaS landing-page patterns that make the school feel like a startup product.
- **Don't** add decorative UI that competes with Arabic lesson content, hymns, or church imagery.
- **Don't** make Western-only typography or layout choices that treat Arabic and RTL as an afterthought.
- **Don't** use overly playful children's UI that weakens reverence or makes liturgical content feel casual.
- **Don't** create dense institutional pages that feel archival, bureaucratic, or hard for families to scan.
- **Don't** introduce a new color palette when School Navy, School Blue, or the library colors already fit the job.
