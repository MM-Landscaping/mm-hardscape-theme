# MM Hardscape (WordPress theme)

Custom theme for MM Landscaping & Hardscaping. It works with the MM Core plugin (page types, phone links, breadcrumbs, footer areas, lead tracking), so keep that plugin installed.

## Install once
1. Download this repository as a zip (Code, then Download ZIP) and rename the folder inside to `mm-hardscape`.
2. Appearance, Themes, Add New Theme, Upload Theme, then activate.
3. Click the theme, then **Enable auto-updates**.

## Updates
WordPress checks the `main` branch of this repository. When `Version:` in `style.css` is higher than the installed version, Appearance > Themes shows **Update now**, and with auto-updates on it installs by itself.

## Releasing
1. Raise `Version:` in `style.css` and `MM_THEME_VERSION` in `functions.php` to the same new number.
2. Commit and push to `main`. No tag is needed.

Third-party library in `lib/plugin-update-checker`: Plugin Update Checker by Janis Elsts, MIT license.
