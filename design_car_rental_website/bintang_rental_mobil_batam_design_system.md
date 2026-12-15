---
name: "Bintang Rental Mobil Batam Design System"
description: "Crisp, modern automotive rental design system pairing high-contrast neutral surfaces with vibrant Bintang Red accents and clean Indonesian-first typography."
---

## Overview

Bintang Rental Mobil Batam is a modern car rental platform serving tourists, business travelers, and local residents across Batam. The design system conveys reliability, transparency, and effortless speed—combining crisp white and cool-slate neutral surfaces with bold Bintang Red (`#C81912` / `#A00003`) calls to action and high-legibility geometric/neo-grotesque typography.

The visual style is **Corporate / Modern**: generous whitespace, clean 12-column grid alignment, subtle tonal layering, and high-resolution vehicle photography as the focal point.

## Colors

The palette preserves the brand's signature Bintang Red and deep charcoal-black from the logo, grounded on crisp neutral surfaces for maximum readability in bright daylight and on mobile screens.

- **Primary (`#A00003`) & Primary Container (`#C81912`):** Used for primary booking CTAs, active filter states, and brand highlights.
- **Surfaces (`#F8F9FF` / `#FFFFFF` / `#F0F3FD`):** Clean, airy neutral tiers that keep vehicle cards and pricing tables scannable.
- **Success / WhatsApp (`#15803D`):** Reserved strictly for unit availability badges ("Tersedia") and direct WhatsApp confirmation actions.
- **Warning (`#B45309`):** Reserved for "Terbatas" availability indicators and star ratings.

```yaml
colors:
  brand-red: "#C81912"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  light:
    primary: "#A00003"
    on-primary: "#FFFFFF"
    primary-container: "#C81912"
    on-primary-container: "#FFFFFF"
    secondary: "#2C3137"
    on-secondary: "#FFFFFF"
    secondary-container: "#EBEEF7"
    on-secondary-container: "#181C22"
    tertiary: "#004AA0"
    on-tertiary: "#FFFFFF"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F8F9FF"
    on-background: "#181C22"
    surface: "#F8F9FF"
    surface-dim: "#D7DAE3"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F0F3FD"
    surface-container: "#EBEEF7"
    surface-container-high: "#E5E8F1"
    surface-container-highest: "#DFE2EB"
    on-surface: "#181C22"
    surface-variant: "#DFE2EB"
    on-surface-variant: "#43474E"
    outline: "#73777F"
    outline-variant: "#C3C6CF"
    inverse-surface: "#181C22"
    inverse-on-surface: "#F0F3FD"
    inverse-primary: "#FFB4A9"
```

## Typography

**Red Hat Text** provides a sharp, geometric presence for headlines and section titles, while **Instrument Sans** delivers clean, open counters for body copy, specs, and form labels. **Spline Sans Mono** is reserved for tabular pricing, license/unit codes, and booking durations.

```yaml
typography:
  display-lg:
    fontFamily: "Red Hat Text"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Red Hat Text"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Red Hat Text"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Red Hat Text"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Red Hat Text"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 11px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.25px
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
```

## Layout & Spacing

Desktop layouts use a centered **Fixed-Max-Width 12-Column Grid** (`max-w-7xl` / `1280px`) with `24px` page margins and `24px` grid gutters. Mobile layouts collapse to a single-column fluid grid with `16px` horizontal padding. All spacing follows an `8px` base unit (`4px` half-step for micro-alignments).

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarchy is established through **Tonal Layering** (`surface` → `surface-container-lowest` `#FFFFFF` cards → `surface-container-low` `#F0F3FD` recessed sections) paired with subtle `1px` `outline-variant` borders and soft ambient shadows (`0 8px 24px -4px rgba(24, 28, 34, 0.08)`) only on floating elements such as the quick-search booking widget, sticky header, and floating WhatsApp CTA.

## Shapes

Cards, search widgets, and interactive containers use clean rounded corners (`12px`–`16px`) for an approachable, modern automotive feel. Buttons and form inputs use `8px` (`DEFAULT`) or `full` (`9999px`) for filter pills and badges.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transitions are crisp and responsive (`150ms`–`250ms`), animating only `transform`, `opacity`, and color properties while respecting `prefers-reduced-motion`. Interactive cards lift subtly (`-translate-y-0.5`) on hover without shifting layout geometry.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Tone of Voice:** Ramah, profesional, dan transparan (friendly, professional, transparent). Copy speaks directly to travelers and Batam locals in natural Indonesian—avoiding stiff bureaucratic phrasing or English buzzwords.
- **Capitalisation:** Sentence case for headings and body copy; Title Case only for proper nouns (Batam, Hang Nadim, Barelang) and vehicle model names (Toyota Avanza, Innova Zenix).
- **Action Labels:** Clear verb-first labels: *"Cek Ketersediaan"*, *"Pesan Sekarang"*, *"Tanya via WhatsApp"*, *"Lihat Detail"*.
- **Numbers & Currency:** Indonesian Rupiah formatted with dot separators (`Rp 350.000 / hari`) and `tabular-nums` alignment.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Accordion** → `@components/accordion.html` — `accordion-single`, `accordion-group`
- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
