# Workshop 6 study guide

## Goal

Improve the Training Institute Management System with responsive Tailwind CSS styling while retaining its routes, forms, validation and search interactions.

## Tailwind and Vite

`resources/css/app.css` imports Tailwind CSS v4 and includes source paths for Laravel pagination and compiled views. `vite.config.js` integrates Tailwind with Vite. The shared Blade layout uses `@vite` to load the CSS and JavaScript entry points.

Install dependencies with `npm install`, then run `npm run dev` alongside `php artisan serve`. For a production build, run `npm run build`.

## Shared layout

`resources/views/components/layouts/app.blade.php` supplies the shared page structure. Its flex column and expanding main area keep the footer at the bottom on short pages. The navigation uses a dark background, highlights the active route and wraps its links on small screens. The footer and success alert have consistent spacing and colors.

## Forms and authentication

The shared field styles provide full-width inputs, labels and visible focus states. Course and student create and edit forms sit in white panels. Login and registration use matching panels and links between the two pages. Validation and old input handling remain in Laravel and the Blade templates.

## Listings and detail pages

Student and course lists have a heading, an add action and a table. The table container scrolls horizontally on narrow screens. Search continues to update the table using the existing JavaScript and student pagination controls. Detail pages display record information and actions with responsive spacing.

## Mobile-first design

Unprefixed Tailwind utilities apply at all widths. Variants such as `sm:` and `md:` add changes at wider breakpoints. For example, `flex-col md:flex-row` stacks navigation on small screens and places it in a row on medium screens. `overflow-x-auto` lets a wide table scroll within its panel.

## Review checklist

1. Open login and registration and check valid and invalid submissions.
2. Sign in and create, edit, view and delete a student and a course.
3. Search both listings and use student pagination.
4. Check navigation, form widths and table scrolling at mobile, tablet and desktop widths.
5. Capture screenshots at those sizes for the workshop report.

## Responsive screenshots

The `workshop6-screenshots` folder contains full-page captures at 390 px, 768 px and 1440 px. The screenshots use sample records in a temporary database. The create, edit and detail routes use the `course` and `student` view directories.
