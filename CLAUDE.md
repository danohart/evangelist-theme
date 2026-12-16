# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is the **Evangelist Steve Hart Theme**, a simple mobile-first WordPress theme for evangelist professions. It's a traditional WordPress theme with no build tools or package managers—all changes are made directly to template files, CSS, and JavaScript.

## Development Environment

This theme runs in a Local Sites (LocalWP) environment. There are no build commands, npm scripts, or compilation steps. Edit files directly and refresh the browser to see changes.

## Architecture

### Template Structure

The theme follows WordPress's standard template hierarchy:

- **header.php** / **footer.php** / **navigation.php** / **sidebar.php** - Reusable template partials
- **index.php** - Default fallback template (full-width)
- **page.php** - Page template (two-column with sidebar)
- **single.php** - Single post template (full-width with post meta)
- **404.php** - Error page
- **comments.php** - Comments section

### Layout System

Two-column Flexbox layout with mobile-first responsive design:
- Main content: 70% width, Sidebar: 30% width
- Single breakpoint at 780px (mobile)
- On mobile, sidebar moves below content via `flex-direction: column-reverse`

### Styling

All styles are in `style.css` (no preprocessor). Key colors:
- Primary accent: `#c0392b` (red)
- Secondary accent: `#2980b9` (blue)
- Text: `#414141`

### Theme Functions (functions.php)

- `register_sidebar()` - Registers "Right Sidebar" widget area
- `register_my_menus()` - Registers "Main Menu" navigation
- `post_thumbnail_feeds()` - Adds thumbnails to RSS feeds
- `login_logo()` - Custom WordPress login page styling
- Post thumbnail support enabled (150x150px default, 720x300px "pages" size)

### External Dependencies

- jQuery 1.11.1 (loaded from CDN in header.php)
- Google Fonts (Open Sans)
- FontAwesome (included locally in `/fonts/` and `/css/`)

### JavaScript

Custom responsive YouTube embed handling in `js/peoriafirstfriday-theme.js` - maintains video aspect ratios on window resize.
