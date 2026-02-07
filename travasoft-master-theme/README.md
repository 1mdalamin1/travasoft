# Travasoft Master Theme

Master block theme containing all niches and patterns. **Never distribute this theme to clients.**

## Rules

### Master Theme (this folder)
- ✅ **All development happens here**
- ✅ Add new patterns, templates, and assets
- ✅ Edit theme.json design tokens
- ❌ Never install on client sites

### Bundle Themes (bundles/ folder)
- ❌ **Never develop in bundle folders**
- ✅ Only use for testing before deployment
- ✅ Create by copying master and removing other niches

---

## Folder Structure

```
travasoft-master-theme/
├── style.css              # Theme header only
├── theme.json             # Design system (single source of truth)
├── functions.php          # Pattern categories
├── templates/             # Page templates
│   ├── front-page.html
│   ├── page.html
│   ├── single.html
│   ├── archive.html
│   ├── 404.html
│   └── index.html
├── parts/                 # Header/footer parts
│   ├── header-main.html
│   └── footer-default.html
├── patterns/              # Block patterns
│   ├── plumber-*.php      # Plumber niche
│   ├── electrician-*.php  # Electrician niche
│   ├── barber-*.php       # Barber niche
│   └── shared-*.php       # Shared (all niches)
└── assets/
    ├── shared/            # Shared assets (fonts, icons)
    ├── plumber/           # Plumber images
    ├── electrician/       # Electrician images
    └── barber/            # Barber images
```

---

## How to Add a New Niche

1. **Add pattern category** in `functions.php`:
   ```php
   register_block_pattern_category(
       'travasoft-newname',
       array( 'label' => __( 'New Name', 'travasoft-master' ) )
   );
   ```

2. **Create patterns** in `patterns/` folder:
   - `newname-hero.php`
   - `newname-services.php`
   - `newname-pricing.php`
   - Use proper headers (see pattern template below)

3. **Create assets folder**: `assets/newname/images/`

4. **Add bundle placeholder**: `../bundles/travasoft-newname/`

5. **Update BUNDLES.md** with new niche rules

---

## Pattern Template

```php
<?php
/**
 * Title: [Niche] Hero Section
 * Slug: travasoft/niche-hero
 * Categories: travasoft-hero, travasoft-niche
 * Description: Hero section for niche homepage.
 * Keywords: hero, niche
 */
?>
<!-- wp:group {"templateLock":"contentOnly","align":"full",...} -->
<div class="wp-block-group alignfull">
    <!-- Pattern content using theme.json tokens -->
</div>
<!-- /wp:group -->
```

### templateLock Options
- `"contentOnly"` — Users can edit text/images but not add/remove blocks
- `"all"` — Section is completely locked (no editing)

---

## Manual Bundling Process

See `BUNDLES.md` for step-by-step instructions.

**Quick summary:**
1. Copy master theme → bundle folder
2. Remove other niches' patterns/assets
3. Update style.css header
4. Test in WordPress

---

## Design Tokens (theme.json)

All patterns must use theme.json tokens:

### Colors
- `primary` — Main brand (blue)
- `secondary` — Text/dark (near-black)
- `accent` — Call-to-action (red)
- `base` — White
- `surface` — Light gray backgrounds
- `contrast` — Gray text
- `border` — Border color

### Spacing
- `10` = 4px
- `20` = 8px
- `30` = 16px
- `40` = 24px
- `50` = 32px
- `60` = 48px
- `70` = 64px
- `80` = 96px

### Typography
- `small` = 14px
- `medium` = 16px
- `large` = 20px
- `x-large` = 24px
- `xx-large` = 40px
- `hero` = 64px (fluid)

### Custom Tokens
- `borderRadius.small` = 8px
- `borderRadius.medium` = 12px
- `borderRadius.large` = 16px
- `borderRadius.pill` = 9999px

---

## Workflows

### Update Flow
1. Make changes in master theme
2. Test in dev WordPress
3. Bump version in style.css
4. Create bundle(s) using BUNDLES.md process
5. Test bundle in staging
6. Deploy to client

### Bugfix Flow
1. Reproduce bug in bundle or master
2. Fix in master theme
3. Test fix
4. Re-create bundle
5. Deploy

---

## Version Bumping

Edit `style.css` header:
```css
Version: 1.0.1  /* ← increment this */
```

Bundle style.css will get its own version during bundling.
