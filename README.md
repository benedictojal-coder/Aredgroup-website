ARED Group Website

🌐 Live Site: https://aredgroup.com

Overview

This repository contains the source code for the ARED Group corporate website, built from the ground up using vanilla PHP. The site serves as the company’s main digital presence, showcasing its products, marketplace offerings, team, awards, media content, and SME incubation programs.

Architecture & Structure

The website follows a modular PHP structure for maintainability and reuse:

Header (header.php) and Footer (footer.php) are shared across all pages to ensure consistent layout and navigation.

Individual pages are composed by including these shared components, reducing duplication and improving scalability.

Pages & Features

Home Page (index.php)

Hero section with a 3-slide carousel, automatically transitioning every 7 seconds.

Team section displaying founders’ profiles with direct links to their LinkedIn pages.

Awards section with links to external references for each award.

Embedded YouTube videos highlighting company activities and achievements.

Marketplace Page

Displays various products and solutions offered by ARED Group.

Uses reusable, dynamically styled product cards.

Product Pages

shiriki.php

Shiriki Edge page
These pages provide detailed information about individual company products and services.

30-Day SME Trial Funnel

A dedicated landing page designed to onboard and incubate new SMEs into ARED Group programs.

Interactivity & UI

Card components across the site are styled with dynamic hover effects for improved user interaction.

Responsive layouts ensure usability across different screen sizes.

A custom-styled Shiriki Bot, themed to match company branding, provides:

Automated responses about the company and its products

Direct integration with GitHub for reference and transparency

Forms & Communication

Inquiry and partnership forms are placed across multiple sections of the site.

All forms are wired to the company’s main email address, enabling direct communication and lead capture.

Tech Stack

Backend: Vanilla PHP

Frontend: HTML, CSS, JavaScript

Media: Embedded YouTube content

Automation: Custom chatbot integration

Key Engineering Decisions

Chose vanilla PHP for full control, low overhead, and ease of deployment.

Modular layout using shared headers/footers to improve maintainability.

Lightweight JavaScript for animations and UI behavior instead of heavy frameworks.