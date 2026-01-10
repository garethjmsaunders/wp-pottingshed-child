# wp-pottingshed-child

This repository contains a child theme for the WordPress [Twenty Fifteen](https://en-gb.wordpress.org/themes/twentyfifteen/) theme, used on my personal blog, [View from the Potting Shed blog](https://www.garethjmsaunders.co.uk/).

The purpose of the child theme is **not visual customisation**, but to introduce a small amount of structured, intentional behaviour that supports how I write, organise and surface long-form content over time.

The approach is deliberately:

- lightweight
- self-contained
- based on native WordPress features
- free of third-party plugin dependencies

---

## What this child theme does

### 1. Adds a custom taxonomy for organising posts conceptually

The child theme registers a custom taxonomy called:

- `library_topic`

This taxonomy is used to sub-categorise blog posts within broader categories, such as **Agile** and **Productivity**.

Key characteristics:
- hierarchical (checkbox-based, like categories)
- managed entirely via the WordPress admin UI
- taxonomy terms can have descriptions, which are surfaced on the front end
- no automatic term creation – topics are managed manually for clarity and control

This allows posts to be classified once, at publish time, and then automatically grouped and displayed elsewhere.

---

### 2. Provides purpose-built page templates for content libraries

The child theme includes custom page templates that automatically output posts grouped by `library_topic`.

Currently implemented:

- **Library – Agile**
- **Library – Productivity**

Each template:
- displays introductory page content written in the editor
- outputs posts under fixed, ordered headings that correspond to specific `library_topic` terms
- includes the taxonomy term description beneath each heading
- lists posts automatically based on:
  - WordPress category
  - assigned `library_topic`

This removes the need to manually curate or update “library” pages as new posts are published.

---

### 3. Reduces editorial overhead

With this system in place, the publishing workflow is:

1. Write a post
2. Assign a category (e.g. Agile or Productivity)
3. Assign one library topic (checkbox)
4. Publish

The post automatically:
- appears on the correct library page
- under the correct conceptual heading
- in the correct order

No further maintenance is required.

---

### 4. Implements a minimal, custom cookie consent gate for analytics

The child theme includes a small, custom consent mechanism for **Microsoft Clarity** analytics.

Features:
- analytics scripts do not load until explicit consent is given
- only two choices: accept or decline analytics
- consent is stored locally in the browser
- no third-party cookie banner or CMP plugin
- fully transparent and proportionate for a personal blog

This keeps the site compliant while avoiding unnecessary complexity.

---

## What this theme does *not* do

- It does not alter the visual design of Twenty Fifteen
- It does not introduce a page builder or custom post types
- It does not rely on third-party plugins for core behaviour
- It does not attempt to automate or “outsmart” editorial decisions

The emphasis is on **clarity, longevity, and calm systems**.

---

## Why this approach

This child theme reflects a few guiding principles:

- Prefer native WordPress functionality over plugins
- Encode intent in structure, not process
- Reduce cognitive load for future writing
- Optimise the environment, not the author

The result is a system that quietly looks after itself, allowing focus to stay on thinking and writing rather than site maintenance.

---

## Notes

- This child theme assumes the parent theme **Twenty Fifteen** is installed and active.
- Templates and taxonomy IDs are specific to this site and are not intended as a drop-in framework.
- The code is intentionally explicit and readable, rather than abstracted or generic.

---

## Licence

This project is licensed under the GNU General Public License v3.0.

You are free to use, modify and redistribute this code under the terms of the GPL v3.  
This software is provided “as is”, without warranty of any kind, express or implied.

See the `LICENSE` file for full details.