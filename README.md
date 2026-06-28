# Bellman NG — WordPress Theme

Custom WordPress news theme built as a portfolio assessment for Guardian Nigeria. No page builder, no ACF, no build step.

---

## Screenshots


| Screen | File |
|--------|------|
| Homepage — light mode | `screenshots/homepage-light.png` |
| Homepage — dark mode | `screenshots/homepage-dark.png` |
| Article page — sidebar visible | `screenshots/article-sidebar.png` |
| MENU drawer open | `screenshots/menu-drawer.png` |
| Mobile view (375px) | `screenshots/mobile.png` |
| Live blog post | `screenshots/live-blog.png` |

---

## Design System

The visual language pulls from two references:

- **Bloomberg** — grid density, red accent, data-forward masthead
- **The Atlantic** — reading typography, whitespace, editorial hierarchy

### Type

| Role | Typeface |
|------|----------|
| Headlines | Playfair Display (serif, 700–800) |
| Body copy | Lora (serif, 400 / italic 400) |
| UI / labels | Inter (sans-serif, 400–700) |

### Palette

| Token | Light | Dark |
|-------|-------|------|
| `--color-bg` | `#f8f7f4` | `#0f1e2e` |
| `--color-navy` | `#0d1b2a` | — |
| `--color-red` | `#c1121f` | `#c1121f` |
| `--color-text` | `#1c1c1c` | `#e8e6e1` |

All values live in `assets/css/variables.css` as CSS custom properties. Dark mode overrides are scoped to `[data-theme="dark"]` so no styles are duplicated.

---

## Features

### Breaking News Ticker

A horizontally-scrolling red bar at the top of every page. Posts marked **Breaking News** (via the meta box checkbox) appear here. The ticker duplicates its content in JavaScript so the CSS `translateX` animation loops without a visible gap.

---

### Masthead & Search

Logo anchors left — the first element eyes reach on a left-to-right reading pattern. The right cluster holds the current date, a dark mode toggle, and a search trigger.

The search panel (`#site-search`) slides down below the masthead rather than overlaying content. It uses a custom `searchform.php` (class `.bellman-search-form`) to avoid a class-name conflict with WordPress's default `<form class="search-form">` output.

---

### Primary Navigation

Sticky `position: sticky; top: 0` — stays in view as the reader scrolls. Links are navy/white with a red bottom border accent. Dropdown submenus are supported via `:hover` on `li` elements.

On mobile (< 767px) the inline menu hides; all navigation is handled by the MENU drawer.

---

### MENU Drawer (All-Sections)

A Guardian-style full-width category drawer triggered by the always-visible **MENU** button in the nav bar. It:

- Lists every non-empty category in alphabetical order (queried via `get_categories()`)
- Animates open/close with `max-height` transition (no layout shift)
- Closes on Escape key, outside click, or second MENU press
- Works at all breakpoints — desktop and mobile

---

### Dark Mode

A sun/moon toggle in the masthead switches the palette. The chosen preference is saved to `localStorage` and restored with an inline `<script>` in `<head>` — before any stylesheets load — so there is no flash of unstyled content on page load.

Dark mode remaps the full CSS custom property set rather than overriding individual rules. `--color-white` is remapped to the dark card surface (`#162534`), so any element using `color: var(--color-white)` for text on a coloured background receives an explicit `color: #ffffff` pin in the dark mode block.

---

### Article Page

#### Two-Column Layout

Standard articles render in a CSS grid: `minmax(0, 1fr) 300px`. The sidebar column is `position: sticky` so the MPU ads and Most Read list travel with the reader.

On screens narrower than 1024px the grid collapses to a single column and the sidebar stacks below the article body.

#### Sidebar Content

1. **MPU Ad** (300 × 250) — placeholder via `template-parts/ad-slot.php`; swap in any ad tag
2. **Most Read** — numbered 01–05 list ordered by `comment_count` via `WP_Query`, each showing its category pill and headline
3. **Second MPU Ad** — below the Most Read block

#### In-Article Ad

An ad block is injected automatically after the 3rd closing `</p>` tag via a `the_content` filter in `inc/template-tags.php`. Layout-agnostic — works regardless of how the editor formats the content.

#### In-Article Newsletter

A newsletter signup block is injected after the 7th paragraph using the same mechanism. The injection point and block template are fully decoupled.

#### Reading Progress Bar

A thin red bar at the top of the viewport fills as the reader scrolls through the article body.

#### Estimated Reading Time

Calculated as `ceil(word_count / 200)` — 200 wpm is the standard average adult reading speed. Minimum reported value is 1 minute.

#### Audio Reader

A play/pause button in the article header uses the Web Speech API to read the article aloud. Falls back gracefully when the API isn't available.

#### Sticky Article Bar

When the article headline scrolls out of view, a slim bar appears at the top of the viewport showing the truncated headline and share actions. Implemented with `IntersectionObserver`.

#### Share Buttons

Native share targets: Twitter/X, Facebook, LinkedIn, and copy-link. The copy-link button updates its label to "Copied!" for 2 seconds via JS.

#### Author Bio

Pulls the author's avatar, display name, biographical info, and any Twitter / LinkedIn URLs stored in their user profile (`get_user_meta`).

#### Related Articles

A 3-column card grid of the 3 most recent published posts sharing the current article's primary category (excluding the current post). No plugin — a single `WP_Query` call in `single.php`.

---

### Live Blog

A complete timestamped live blog system built without any plugin.

**How entries are stored:** as a JSON array in post meta (`bellman_live_entries`). Each entry has: `id`, `time`, `title`, `content`, `key_moment` flag, `author`.

**Admin meta box** (WP Admin → Edit Post):
- Enable Live Blog checkbox — switches the post to live blog layout
- Currently Live checkbox — shows a red LIVE badge and activates auto-refresh
- Add New Entry form (time, headline, content, key moment flag)
- Preview list of existing entries, newest first

**REST endpoint:** `GET /wp-json/bellman/v1/live-entries/{post_id}` returns the full entries array plus `is_active` and `last_modified`. Used by the front-end auto-refresh script.

**Auto-refresh:** when a post has `bellman_live_blog_active = 1`, `assets/js/live-blog.js` polls the REST endpoint every 60 seconds and prepends new entries without a full page reload.

---

### Custom Post Meta

Every post has three extra fields managed by a native WP meta box (no ACF):

| Field | Key | Usage |
|-------|-----|-------|
| Article Deck | `bellman_deck` | Short subtitle below the headline |
| Breaking News | `bellman_breaking` | Surfaces the post in the ticker |
| Sponsored Content | `bellman_sponsored` | Displays a "Sponsored" label |

---

### SEO

Handled entirely in `inc/seo.php` — zero plugin dependency:

- Open Graph tags (`og:title`, `og:description`, `og:image`, `og:type`)
- Twitter Card (`summary_large_image`)
- Canonical URL
- JSON-LD `NewsArticle` schema with `headline`, `datePublished`, `dateModified`, `author`, `image`, `publisher`
- WordPress version number stripped from `<head>` and RSS feeds

---

### Security

Implemented in `inc/security.php` plus throughout the codebase:

- XML-RPC disabled
- `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` headers
- REST API user enumeration blocked
- All output escaped with the appropriate WordPress function (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`)
- Nonces on all form submissions and meta saves — verified directly via `wp_verify_nonce( wp_unslash( $_POST['nonce'] ) )` without prior sanitisation (sanitising a nonce corrupts its hash)
- Admin meta box JS uses an `escHtml()` helper before any `innerHTML` assignment

---

### Accessibility

- Skip-to-content link (`:focus` visible)
- All interactive elements have `aria-label` or visible label
- MENU drawer and search panel use `aria-expanded` / `aria-hidden` toggled by JS
- Keyboard: Escape closes any open drawer or search panel and returns focus to the trigger
- Color contrast meets WCAG AA in both light and dark modes

---

### Responsive Design

| Breakpoint | Behaviour |
|------------|-----------|
| < 480px | Date and masthead divider hidden; search full-width |
| < 767px | Inline nav hidden; all navigation via MENU drawer |
| < 1024px | Article sidebar stacks below body; 3-col grids collapse to 2 |
| < 600px | 2-col grids collapse to 1 |

---

## Ad Slots

All placements route through `template-parts/ad-slot.php`. To go live:

1. Open `template-parts/ad-slot.php`
2. Replace the placeholder `<div class="ad-slot ...">` with your ad network script
3. The `$slot_id` variable identifies which placement is rendering (`leaderboard`, `mpu`, `in-article`)

---

## File Structure

```
bellman-ng/
├── style.css                  Theme registration
├── functions.php              Bootstraps inc/ — keep thin
├── front-page.php             Homepage
├── single.php                 Article page (standard + live blog)
├── category.php               Category archive
├── author.php                 Author archive
├── header.php                 Ticker · masthead · nav · MENU drawer
├── footer.php                 Footer nav · newsletter · copyright
├── searchform.php             Custom search form (avoids class conflict)
├── assets/
│   ├── css/
│   │   ├── variables.css      Design tokens + dark mode overrides
│   │   ├── reset.css
│   │   ├── typography.css
│   │   ├── layout.css         Grid systems · single-layout · containers
│   │   ├── header.css         Masthead · nav · drawer · search · toggle
│   │   ├── components.css     Cards · buttons · newsletter · sidebar blocks
│   │   ├── article.css        Article-specific styles
│   │   ├── responsive.css     Breakpoint overrides
│   │   └── admin.css          WP Admin meta box styles
│   ├── js/
│   │   ├── main.js            Theme interactions (dark mode · drawer · search · ticker)
│   │   ├── reading-progress.js
│   │   ├── audio-reader.js
│   │   └── live-blog.js       REST polling + DOM injection
│   └── images/logo.svg
├── template-parts/
│   ├── content-card.php       Standard article card
│   ├── content-featured.php   Hero card
│   ├── content-single.php     Article body
│   ├── breaking-news.php      Ticker bar
│   ├── ad-slot.php            Ad placement wrapper
│   ├── newsletter-signup.php  Newsletter block (default + inline variants)
│   └── author-bio.php
└── inc/
    ├── theme-setup.php        Theme supports · menus · image sizes
    ├── enqueue.php            Front-end + admin asset loading
    ├── widgets.php            Sidebar registration
    ├── custom-meta.php        Article deck · breaking · sponsored meta boxes
    ├── template-tags.php      Reading time · breadcrumb · category pill · ad injection
    ├── live-blog.php          Live blog meta box · REST endpoint · save handler
    ├── seo.php                Open Graph · JSON-LD · canonical
    └── security.php           Hardening filters
```

---

## Requirements

- WordPress 6.0+
- PHP 8.0+

No page builder. No ACF. No npm. No build step.

---

## Setup

1. Install [Local by Flywheel](https://localwp.com) and create a site named `bellman-ng` (domain: `bellman-ng.local`)
2. Clone the theme into the themes directory:
   ```bash
   cd ~/Local\ Sites/bellman-ng/app/public/wp-content/themes/
   git clone https://github.com/kimfarida/bellman-ng.git bellman-ng
   ```
3. WP Admin → Appearance → Themes → **Activate Bellman NG**
4. WP Admin → Appearance → Menus → Create a menu, add category links, assign to **Primary Navigation**
5. WP Admin → Settings → Reading → set homepage to a static page
6. Import dummy content: WP Admin → Tools → Import → WordPress → upload `dummy-content.xml`

---

## Repository

[https://github.com/kimfarida/bellman-ng](https://github.com/kimfarida/bellman-ng)
