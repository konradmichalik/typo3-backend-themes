<div align="center">

![Extension icon](Resources/Public/Icons/Extension.png)

# TYPO3 extension `typo3_backend_themes`

[![Latest Stable Version](https://typo3-badges.dev/badge/typo3_backend_themes/version/shields.svg)](https://extensions.typo3.org/extension/typo3_backend_themes)
[![Supported TYPO3 versions](https://typo3-badges.dev/badge/typo3_backend_themes/typo3/shields.svg)](https://extensions.typo3.org/extension/typo3_backend_themes)
[![Supported PHP Versions](https://img.shields.io/packagist/dependency-v/konradmichalik/typo3-backend-themes/php?logo=php)](https://packagist.org/packages/konradmichalik/typo3-backend-themes)
[![Coverage](https://coveralls.io/repos/github/konradmichalik/typo3-backend-themes/badge.svg?branch=main)](https://coveralls.io/github/konradmichalik/typo3-backend-themes)
[![CGL](https://img.shields.io/github/actions/workflow/status/konradmichalik/typo3-backend-themes/cgl.yml?label=cgl&logo=github)](https://github.com/konradmichalik/typo3-backend-themes/actions/workflows/cgl.yml)
[![Tests](https://img.shields.io/github/actions/workflow/status/konradmichalik/typo3-backend-themes/tests.yml?label=tests&logo=github)](https://github.com/konradmichalik/typo3-backend-themes/actions/workflows/tests.yml)
[![License](https://poser.pugx.org/konradmichalik/typo3-backend-themes/license)](LICENSE.md)

</div>

TYPO3 extension to create custom backend color themes. Define primary and secondary colors, configure dark mode overrides, and let backend users choose their preferred theme.

![screencast.gif](docs/images/screencast.gif)

Use this extension to subtly establish your project or client branding in the TYPO3 backend. For example, apply corporate colors to the sidebar, header and icons so editors immediately recognize which installation they are working in.

## ✨ Features

- Custom color themes as database records with live preview
- Dark mode support with optional overrides
- WCAG contrast warning in the preview to avoid unreadable color combinations
- User Settings integration alongside TYPO3 default themes
- Live theme switching: the backend re-colors instantly after a theme change, no full page reload
- Admin-defined default theme recommendation
- Curated starter themes shipped out of the box

> [!WARNING]
> This is an experimental extension. TYPO3 v14 introduced the [Fresh theme](https://docs.typo3.org/c/typo3/cms-core/main/en-us/Changelog/14.0/Feature-108240-IntroduceFreshTheme.html) and the backend theming approach based on CSS custom properties and design tokens is expected to evolve further in upcoming TYPO3 core releases. This extension builds on top of that system and serves as an example of how adaptable the TYPO3 backend already is. It may require adjustments as the core API matures.

## 🔥 Installation

### Requirements

- TYPO3 14.3.14+
- PHP 8.2, 8.3, 8.4, 8.5, or 8.6

### Composer

[![Packagist](https://img.shields.io/packagist/v/konradmichalik/typo3-backend-themes?label=version&logo=packagist)](https://packagist.org/packages/konradmichalik/typo3-backend-themes)
[![Packagist Downloads](https://img.shields.io/packagist/dt/konradmichalik/typo3-backend-themes?color=brightgreen)](https://packagist.org/packages/konradmichalik/typo3-backend-themes)

```bash
composer require konradmichalik/typo3-backend-themes
```

### TER

[![TER downloads](https://typo3-badges.dev/badge/typo3_backend_themes/downloads/shields.svg)](https://extensions.typo3.org/extension/typo3_backend_themes)

Download the zip file from [TYPO3 extension repository (TER)](https://extensions.typo3.org/extension/typo3_backend_themes).

## 🚀 Quick start

Import the curated starter themes with the extension setup (Composer mode; in classic mode, the first activation of the extension imports them):

```bash
vendor/bin/typo3 extension:setup
```

The theme dropdown under **User Settings → Appearance → Theme** then offers **Corporate Blue**, **Nature Green**, **Warm Sunset**, **Ocean Teal**, **Royal Purple**, **Slate Neutral**, **Amber Gold**, **Ruby Red** and **Indigo Midnight**, each with subtly distinct header and sidebar shades plus dark mode overrides.

> [!TIP]
> The starter themes are meant as a starting point. Feel free to adjust them to your needs or delete them entirely.

## ⚙️ Configuration

### Creating Themes

1. Open the **List** module at **root level** (pid=0)
1. Create a new **Backend Theme** record
1. Set a **title** and choose a **primary color**
1. Save. The live preview shows light and dark mode side by side

![Theme record with live preview](docs/images/theme-record-preview.jpg)

> [!TIP]
> Check **Default Theme** to mark it as the admin-recommended theme. It will appear at the top of the user dropdown with "(Default)" suffix.

### Extension Settings

Under **Admin Tools → Settings → Extension Configuration → typo3_backend_themes**:

| Setting | Type | Default | Description |
|---------|------|---------|-------------|
| `hideDefaultThemes` (Hide default TYPO3 themes) | boolean | `0` | Removes Fresh, Modern and Classic from the theme dropdown. Only custom themes remain selectable. |

### User Settings

Users select their theme under **User Settings → Appearance → Theme**:

![Theme dropdown in User Settings](docs/images/user-settings-dropdown.jpg)

Standard TYPO3 themes continue to work as before, unless the extension setting "Hide default TYPO3 themes" is enabled. Custom themes apply color overrides via CSS custom properties.

> [!NOTE]
> Switching your theme in User Settings applies instantly: the backend re-colors without a full page reload. Only after editing the colors of a theme **record** a reload is needed to see the change reflected in the backend chrome.

## 🧑‍💻 Contributing

Please have a look at [`CONTRIBUTING.md`](CONTRIBUTING.md).

## ⭐ License

This project is licensed under [GNU General Public License 2.0 (or later)](LICENSE.md).
