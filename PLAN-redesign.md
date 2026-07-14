# Redesign Dashboard Layout & Pages with Dark Mode Colors

## Goal
Redesign the dashboard layout, dashboard page, tasks page, and categories page, and fix dark mode color issues across the application.

## Current State Analysis

### Theming System
- **Tailwind v4** with `@import 'tailwindcss'` and `@variant dark`
- Full Material Design 3 color token system in `resources/css/app.css`
- Dark mode toggled via `.dark` class on `<html>` (managed by `useDarkMode.js` composable)
- CSS custom properties (`--color-primary`, `--color-surface`, etc.) mapped to Tailwind utilities via `@theme` block
- `ThemeToggle.vue` component uses `useDarkMode` composable

### Dark Mode Issues Found
1. **PriorityBadge.vue** — uses hardcoded Tailwind colors (`bg-amber-50 text-amber-700`, `bg-green-50 text-green-700`) that don't adapt to dark mode
2. **Tasks/Index.vue** — status filter buttons use hardcoded colors (`bg-blue-500/10`, `bg-amber-500/10`, `bg-green-500/10`)
3. **Tasks/Index.vue** — status options active states use hardcoded colors (`bg-blue-500/10 border-blue-500/30 text-blue-600`)
4. **Tasks/Index.vue** — status icon classes use hardcoded colors (`text-blue-500`, `text-amber-500`, `text-green-500`)
5. **Tasks/Index.vue** — subtask completion check uses `text-green-500` hardcoded
6. **app.css** — `--color-success`, `--color-warning`, `--color-info` defined only in `:root`, not in `.dark`

### Layout Structure
- `Authenticated.vue`: sidebar (w-60, fixed), sticky header, bottom mobile nav, user dropdown
- `AuthLayout.vue`: split screen with form left, hero right (uses CSS var() references)

## Plan

### Step 1: Fix Dark Mode Colors in `resources/css/app.css`
Add dark mode variants for success/warning/info colors in the `.dark` block:
```css
.dark {
    /* existing... */
    --color-success: #66bb6a;  /* lighter green for dark bg */
    --color-warning: #ffa726;  /* lighter orange for dark bg */
    --color-info: #42a5f5;     /* lighter blue for dark bg */
}
```

### Step 2: Fix `PriorityBadge.vue` — Replace Hardcoded Colors
Replace hardcoded `bg-amber-50 text-amber-700` and `bg-green-50 text-green-700` with CSS custom property-based classes that adapt to dark mode. Use `bg-warning/15 text-warning` and `bg-success/15 text-success` (or similar token-based approach).

### Step 3: Fix `Tasks/Index.vue` — Status Colors
- Replace hardcoded status filter button colors with CSS custom property-based classes
- Replace hardcoded status option active classes
- Replace hardcoded status icon classes
- Replace hardcoded subtask completion color
- Use `--color-success`, `--color-warning`, `--color-info` tokens consistently

### Step 4: Redesign Dashboard Layout (`Authenticated.vue`)
- Refine sidebar styling (shadows, transitions, active state improvements)
- Polish header (better spacing, subtle background blur)
- Improve mobile bottom nav (better active indicators, smoother transitions)
- Ensure all colors use token-based classes for dark mode compatibility

### Step 5: Redesign Dashboard Page (`Dashboard.vue`)
- Refresh stat card design (subtle gradients, better hover effects)
- Improve progress bar styling
- Polish recent tasks list (better spacing, refined hover states)
- Polish categories list section
- Ensure all colors adapt to dark mode

### Step 6: Redesign Tasks Page (`Tasks/Index.vue`)
- Refresh status filter buttons design
- Improve expandable task card styling
- Better status selector in expanded panel
- Refined subtask list styling
- Ensure all colors adapt to dark mode

### Step 7: Redesign Categories Page (`Categories/Index.vue`)
- Refresh CategoryStats styling
- Improve CategoryCard grid layout
- Polish search and empty states
- Ensure all colors adapt to dark mode

## Files to Modify
1. `resources/css/app.css` — Add dark mode color tokens for success/warning/info
2. `resources/js/Components/PriorityBadge.vue` — Fix hardcoded colors
3. `resources/js/Pages/Tasks/Index.vue` — Fix hardcoded colors + redesign
4. `resources/js/Layouts/Authenticated.vue` — Layout redesign
5. `resources/js/Pages/Dashboard.vue` — Dashboard redesign
6. `resources/js/Pages/Categories/Index.vue` — Categories redesign
7. `resources/js/Components/CategoryCard.vue` — May need color fixes
8. `resources/js/Components/CategoryStats.vue` — May need color fixes

## Verification
1. Start dev server: `cd \\wsl.localhost\Ubuntu\home\ali\to-do && php artisan serve` (or via Docker)
2. Visit `http://localhost/dashboard` — verify layout, stat cards, progress bar, recent tasks, categories
3. Visit `http://localhost/tasks` — verify search, status filters, task cards, expand/collapse
4. Visit `http://localhost/categories` — verify search, stats, category cards grid
5. Toggle dark mode on each page — verify all colors adapt correctly
6. Check mobile responsive view (bottom nav, sidebar hidden)
