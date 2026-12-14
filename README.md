# NVS Forge Learning Child

A minimal WordPress child theme for [NVS Forge Learning](https://github.com/nvsforge/nvs-forge-learning). Keep custom styles, PHP functions, and template overrides in this theme so you can update the parent without overwriting your changes.

[Theme overview](https://nvsforge.com/themes/nvs-forge-learning-child/) · [Documentation](https://nvsforge.com/documentation/learning-child/) · [Support](https://nvsforge.com/support/)

![NVS Forge Learning Child preview](screenshot.png)

## Requirements

- WordPress 6.2 or later
- PHP 7.4 or later
- NVS Forge Learning installed in the directory `wp-content/themes/nvs-forge-learning/`

## Installation

1. Install the [parent theme](https://nvsforge.com/themes/nvs-forge-learning/) first. Keep it installed while the child theme is active.
2. Download the [child theme ZIP](https://nvsforge.com/themes/nvs-forge-learning-child/).
3. In WordPress, open **Appearance → Themes → Add New Theme → Upload Theme**.
4. Select the child theme ZIP and click **Install Now**.
5. Activate **NVS Forge Learning Child**. Check your menus, widgets, and Customizer settings after switching themes.

If WordPress reports a missing parent, check that the parent folder is named `nvs-forge-learning`. A GitHub source archive may add a branch name or version suffix.

## Customization

| File | How to use it |
| --- | --- |
| [style.css](style.css) | Add CSS below the existing comment. Keep the theme header and Template field intact. |
| [functions.php](functions.php) | Add custom functions below the stylesheet loader. Give your functions unique names to avoid conflicts with the parent. |

To override a template such as `footer.php`, copy it from the parent into the same relative location in the child theme and edit that copy. Review your overrides when the parent templates change.

Back up your customized child theme before replacing it. Installing a fresh copy of the child theme can overwrite edits you made inside it.

## License

Copyright © 2026 [NVS Forge](https://nvsforge.com/). Licensed under the [GNU General Public License v3.0 or later](LICENSE) (`GPL-3.0-or-later`).
