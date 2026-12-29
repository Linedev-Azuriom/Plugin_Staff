# Changelog

## 1.5.1
- Optimised settings page: lighter card, site logos.
- A small ServeurListe notice, which can be dismissed for good. It stays hidden if your vote sites already include ServeurListe.

## 1.5.0

### New administration
- One page, two tabs: **Team** and **Display**.
- Add and edit a member in a side panel, without leaving the page.
- Roles are clickable chips, and can be created from the member panel.
- Links in one click (Discord, X, YouTube, Twitch…) with an icon picker. Links can be reordered before saving.
- Roles filter the team and are managed in the same place.
- **Live preview**: your real page, on desktop, tablet and phone, before saving.
- Options that have no effect on the chosen style are hidden.
- A warning tells you when members without a role would not appear.
- Member photos can be removed.

- Member cards take the colour of their first role.
- A notice tells you when your theme shows the team in its own style.

### Fixed
- Photos are always cropped to their frame, never stretched, whatever the theme.
- Display settings now apply in themes that build their own staff page (black and white, 5 per row, alignment).
- The black and white effect had no effect on the page. It works again, and is off by default: turn it on in **Display**.
- 5 members per row showed 6.
- The page content was shifted to the left.
- Carousel: dots covered the links, and a member alone in a role was shown three times.
- Images inserted in a description were lost.
- The Staff menu was hidden from admins who only had the staff permission.
- Editing a member could change a link belonging to another member.
- The administration no longer waits for the Azuriom Market on each visit.

### Changed
- For theme authors: the `staff::styles.*` views are self-contained (settings, CSS and JS included). The `.glide_staff` class is now `.staff-carousel`, and the `effect` setting is now `grayscale`.
- The layout follows the space available, so it also works in a narrow column. Carousel photos are taller.
- Descriptions can be up to 5,000 characters long (255 before).

## 1.4.1
- Translations and display settings.

## 1.4.0
- Full admin UI redesign with Bootstrap 5.3 (no custom CSS dependencies)
- 6 display styles with live preview in settings
- Tabbed admin interface (Staff / Tags / Settings in one page)
- Role-grouped view with drag-and-drop preserved order
- Configurable avatar size (90–320 px) with responsive `min()` CSS
- Automatic responsive columns (lg: configured / md: 2 / xs: 1)
- Tags and Staff now sorted by position in all grouped views
- Glide.js fix for Tags — Slider (multiple carousels on same page)
- Removed unused routes (tags index/create standalone pages)
