# Bundle Creation Checklist

Manual process for creating niche-specific theme bundles from master theme.

---

## Bundle: Plumber

**Theme Name:** Travasoft Plumber  
**Text Domain:** travasoft-plumber

### Patterns to Keep
- [x] `plumber-*.php` — All plumber patterns
- [x] `shared-*.php` — All shared patterns
- [ ] `electrician-*.php` — DELETE
- [ ] `barber-*.php` — DELETE

### Assets to Keep
- [x] `assets/shared/` — Keep entire folder
- [x] `assets/plumber/` — Keep entire folder
- [ ] `assets/electrician/` — DELETE
- [ ] `assets/barber/` — DELETE

### Parts to Keep
- [x] `header-main.html`
- [x] `footer-default.html`

### style.css Header Update
```css
Theme Name: Travasoft Plumber
Text Domain: travasoft-plumber
Description: Professional plumber block theme.
Version: 1.0.0
```

---

## Bundle: Electrician

**Theme Name:** Travasoft Electrician  
**Text Domain:** travasoft-electrician

### Patterns to Keep
- [x] `electrician-*.php` — All electrician patterns
- [x] `shared-*.php` — All shared patterns
- [ ] `plumber-*.php` — DELETE
- [ ] `barber-*.php` — DELETE

### Assets to Keep
- [x] `assets/shared/` — Keep entire folder
- [x] `assets/electrician/` — Keep entire folder
- [ ] `assets/plumber/` — DELETE
- [ ] `assets/barber/` — DELETE

### Parts to Keep
- [x] `header-main.html`
- [x] `footer-default.html`

### style.css Header Update
```css
Theme Name: Travasoft Electrician
Text Domain: travasoft-electrician
Description: Professional electrician block theme.
Version: 1.0.0
```

---

## Bundle: Barber

**Theme Name:** Travasoft Barber  
**Text Domain:** travasoft-barber

### Patterns to Keep
- [x] `barber-*.php` — All barber patterns
- [x] `shared-*.php` — All shared patterns
- [ ] `plumber-*.php` — DELETE
- [ ] `electrician-*.php` — DELETE

### Assets to Keep
- [x] `assets/shared/` — Keep entire folder
- [x] `assets/barber/` — Keep entire folder
- [ ] `assets/plumber/` — DELETE
- [ ] `assets/electrician/` — DELETE

### Parts to Keep
- [x] `header-main.html` OR `header-barber.html` (when created)
- [x] `footer-default.html` OR `footer-barber.html` (when created)

### style.css Header Update
```css
Theme Name: Travasoft Barber
Text Domain: travasoft-barber
Description: Professional barber block theme.
Version: 1.0.0
```

---

## Step-by-Step Bundling Process

### 1. Prepare
```
[ ] Confirm master theme is tested and stable
[ ] Note current version number
```

### 2. Copy Master to Bundle
```
[ ] Navigate to: wp-content/themes/
[ ] Copy entire travasoft-master-theme folder
[ ] Rename to: travasoft-<niche> (e.g., travasoft-plumber)
```

### 3. Delete Other Niches' Patterns
```
[ ] Go to: travasoft-<niche>/patterns/
[ ] Delete all patterns NOT matching:
    - <niche>-*.php
    - shared-*.php
```

### 4. Delete Other Niches' Assets
```
[ ] Go to: travasoft-<niche>/assets/
[ ] Keep only:
    - shared/
    - <niche>/
[ ] Delete all other niche folders
```

### 5. Update style.css Header
```
[ ] Open: travasoft-<niche>/style.css
[ ] Update Theme Name: Travasoft <Niche>
[ ] Update Text Domain: travasoft-<niche>
[ ] Update Description
[ ] Set Version number
```

### 6. Update Templates (if needed)
```
[ ] Check front-page.html uses correct patterns
[ ] Verify pattern slugs exist in bundle
```

### 7. Delete README/BUNDLES.md from Bundle
```
[ ] Remove README.md (client doesn't need it)
[ ] Remove BUNDLES.md (client doesn't need it)
```

### 8. Test Bundle
```
[ ] Install bundle in test WordPress site
[ ] Activate theme
[ ] Check Appearance → Patterns (only niche + shared visible)
[ ] Create a page using patterns
[ ] Test front-page template
[ ] Check console for errors
```

### 9. Package for Deployment
```
[ ] Zip the bundle folder
[ ] Name: travasoft-<niche>-v<version>.zip
[ ] Store in safe location
```

---

## Verification Checklist

Before deploying a bundle:

```
[ ] Theme activates without errors
[ ] Only correct patterns appear in inserter
[ ] All pattern images load correctly
[ ] No missing assets in console
[ ] Header/footer display correctly
[ ] Front page template works
[ ] Mobile responsive
```
