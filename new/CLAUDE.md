# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project overview

Marketing/brochure website for **NIC Radioinstalaciones** (nicradioinstalaciones.com), built on **CodeIgniter 3** (PHP MVC) with a Bootstrap 2-era HTML template for the front end. Code identifiers and view names are in Spanish (e.g. `inicio`, `contacto`, `funciones`).

> Note: at the time this file was written, every file in the local working copy except `.vscode/sftp.json` was 0 bytes (placeholders, likely from an incomplete SFTP download). The real content lives on the remote server. Before editing, check that the file you're working on actually has content, and download it from the server if it doesn't. Don't overwrite a non-empty remote file with an empty local one.

## Commands

There is no build step, package manager workflow, linter, or test suite configured. `composer.json` is the stock CodeIgniter one and isn't used for app dependencies.

- Run locally: serve the repo root with a PHP-enabled web server, for example `php -S localhost:8000 index.php`. Apache with `mod_rewrite` is the intended target, since the root `.htaccess` removes `index.php` from URLs.
- Deploy: through the VS Code SFTP extension, configured in `.vscode/sftp.json`. It targets AwardSpace (`p9-preview.awardspace.net`, port 221, remote path `/nicradioinstalaciones.com/`) and has `uploadOnSave: false`, so uploads are done by hand.

## Visual theme (redesign of Nov 2026)

- The four views `layout/header.php`, `layout/footer.php`, `nicradioinstalaciones/inicio.php` and `contacto/nicradioinstalaciones.php` were rewritten from scratch, based on the live site's rendered HTML.
- **Assets that are actually loaded:** `bootstrap.css`, `bootstrap-responsive.css`, `flexslider.css`, `fancybox`, jQuery 1.9.1, easing, FlexSlider 2.7, Fancybox 2 and `contactform.js`. The template's `style.css`, the `skins/` themes, slitslider, jcarousel and `custom.js` are no longer loaded.
- **Where the design lives:** all the styling is in `css/nic-theme.css`, using CSS variables built from the logo's red and blue on navy. All the behavior is in `js/nic-theme.js`.
- **Icons:** they're inline SVGs produced by `nic_icon()`, which is defined inside `header.php` behind a `function_exists` guard. Font Awesome 3 and glyphicons aren't used.
- **Client logos and `img/logo_nic.png`:** keep them unchanged, because the owner wants them as they are. Only the container around them may be styled.
- **Contact form:** the markup has to keep the structure `contactform.js` expects: class `form.contactForm`, inputs that are direct children of `.form-group`, a `.validation` element right after each input, and `#sendmessage` / `#errormessage`. Its `action=""` makes the script fall back to `contactform/contactform.php`, which doesn't exist on the server (404), so the form doesn't send anything yet.
- **Testing without PHP installed:** render the views with a portable PHP CLI. Define `BASEPATH`, include header + view + footer, and point the asset URLs at `http://nicradioinstalaciones.com/`. Then take screenshots with headless Chrome.

## Architecture

- `index.php` is the CodeIgniter front controller. `system/` is the unmodified framework core and shouldn't be edited. `user_guide/` is the bundled CI documentation.
- `application/` holds all the app code:
  - `controllers/Nicradioinstalaciones.php` is the single controller serving the site. The default route is set in `application/config/routes.php`.
  - `views/layout/header.php` and `views/layout/footer.php` are the shared page chrome. Controllers load them around a content view.
  - `views/nicradioinstalaciones/inicio.php` is the home page.
  - `views/contacto/nicradioinstalaciones.php` is the contact page or section.
  - `helpers/funciones_helper.php` holds the project's custom helper functions. Check `config/autoload.php` to see whether it's autoloaded.
  - `config/config.php` (base_url and similar) and `config/database.php` hold environment-specific settings.
- Static assets sit at the repo root, outside `application/`, and are referenced directly from views:
  - `css/`, `js/`, `font/`, `img/`, `ico/` hold template assets: Bootstrap 2, jQuery plugins (FlexSlider, cSlider, SlitSlider, Nivo, Fancybox, jCarousel, Quicksand). Site-specific JS goes in `js/custom.js` and CSS overrides in `css/style.css` / `css/overwrite.css`.
  - `skins/*.css` are alternative color themes from the template. Only one is linked at a time.
  - `contactform/contactform.js` is the template's AJAX contact-form script. Its server-side handler is whatever endpoint the form posts to, so check the contact view or controller.
