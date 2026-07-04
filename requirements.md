I want to build a modern, fast, and easy-to-maintain website for a Kalaripayattu academy in Thiruvananthapuram (Trivandrum), Kerala, India.

The primary goal is simplicity. The website should be maintainable by almost any web developer in the future, without requiring knowledge of React, Angular, or other complex frontend frameworks.

Technology Stack

Use:

HTML5
CSS3
Vanilla JavaScript (ES6 modules)
No frontend framework
Minimal dependencies
PHP only if a backend is required (contact form, admin login, etc.)
MySQL for any database needs
Bootstrap 5 (or simple custom CSS if Bootstrap isn't needed)
Font Awesome icons
Google Fonts

Do not use:

React
Angular
Vue
Next.js
Nuxt
Tailwind CSS
TypeScript
Node.js (unless absolutely required for development tooling)
Complex build systems

The project should run by simply copying the files to any standard Apache/PHP hosting service.

Design Goals

The design should be:

Modern
Elegant
Inspired by Kerala heritage
Mobile-first
Fast loading
SEO friendly
Accessible
Easy to customize

Color palette:

Maroon
Gold
Dark Brown
White
Earthy Kerala tones

Use subtle animations and avoid excessive effects.

Website Pages
Home
About the Academy
About the Gurukkal
Kalaripayattu History
Programs / Classes
Timetable
Gallery
Events
Blog / Articles
Testimonials
FAQ
Contact
Features
Responsive navigation
Hero banner
Image gallery with lightbox
Contact form
Google Maps integration
WhatsApp button
Social media links
Scroll-to-top button
Sticky navigation
Basic search (optional)
Newsletter signup (placeholder)
Sitemap
Privacy Policy
Terms & Conditions
404 page
Content Management

The website should be easy to update.

Store repeated content in separate PHP include files or JSON files where appropriate.

Examples:

Header
Footer
Navigation
Programs
Testimonials
Gallery
Contact details

Avoid duplicating code.

Folder Structure

Use a clean structure like:

/
│── index.php
│── about.php
│── classes.php
│── gallery.php
│── events.php
│── blog.php
│── contact.php
│── faq.php
│── privacy.php
│── terms.php
│
├── assets/
│   ├── css/
│   ├── js/
│   ├── images/
│   ├── fonts/
│   └── icons/
│
├── includes/
│   ├── header.php
│   ├── navbar.php
│   ├── footer.php
│   └── config.php
│
├── data/
│   ├── programs.json
│   ├── testimonials.json
│   ├── gallery.json
│   └── events.json
│
├── uploads/
│
└── admin/ (future)
Future Ready

Structure the project so these features can be added later without major changes:

Student portal
Attendance
Fee management
Certificate verification
Event registration
Online classes
Merchandise
Donations
Admin dashboard
Multi-language support (English and Malayalam)
Performance

Aim for:

Lighthouse score above 90
Optimized images
Minified CSS and JavaScript
Lazy-loaded images
Semantic HTML
WCAG AA accessibility
Code Quality
Clear comments
Simple PHP
Simple JavaScript
Reusable functions
No unnecessary libraries
No over-engineering

The code should be understandable by a junior web developer.

Development Process

Build the project incrementally:

Create the project structure.
Build the layout (header, footer, navigation).
Build the Home page.
Build the remaining pages.
Add responsiveness.
Add animations.
Optimize SEO and performance.
Refactor and document.
