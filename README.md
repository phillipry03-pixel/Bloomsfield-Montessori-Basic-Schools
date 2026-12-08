# Bloomsfield Montessori Basic Schools — Website Source

A refined, responsive, multi-page school website concept built with plain HTML, CSS and JavaScript. It is not deployed and does not require a build system.

## Included pages
- `index.html` — homepage
- `pages/about.html` — school introduction, vision, mission and values
- `pages/academics.html` — learning programmes
- `pages/admissions.html` — admissions information and enquiry form
- `pages/gallery.html` — gallery layout placeholders
- `pages/contact.html` — contact details placeholders and enquiry form

## Run locally
1. Extract the ZIP file.
2. Open the `Bloomsfield-Montessori-Website` folder in VS Code.
3. Open `index.html` in a browser, or use the VS Code Live Server extension.

No npm install or backend is required for this static demo.

## Project structure
```text
Bloomsfield-Montessori-Website/
├── index.html
├── README.md
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── images/
│       ├── crest.svg
│       ├── learning.svg
│       └── classroom.svg
└── pages/
    ├── about.html
    ├── academics.html
    ├── admissions.html
    ├── gallery.html
    └── contact.html
```

## Important customisation notes
- The reference URL was confirmed, but its live page did not expose readable page content to the inspection browser. This project is therefore a polished Bloomsfield-branded recreation, not a verified pixel-for-pixel copy.
- Replace the illustrative SVG artwork and gallery placeholders with school-approved photographs.
- Confirm the school's official address, phone number, email, curriculum, age groups, fees, admissions dates and other factual details before publishing.
- The forms are front-end demonstrations only. They validate required fields and show a confirmation message, but they do not send or store submissions. Connect a secure backend or approved form service to receive enquiries.
- Google Fonts are loaded from Google Fonts when internet access is available; system fallback fonts are included.

## Main design choices
- Refined forest-green, warm-ivory and muted-gold identity
- Editorial serif headings paired with clean sans-serif body text
- Responsive navigation and layouts for mobile, tablet and desktop
- Custom SVG school crest and learning illustrations
- Subtle hover states, clearer spacing, focus styles and reduced-motion support
- Consistent visual treatment across all six pages
