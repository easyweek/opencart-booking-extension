# AGENTS.md: EasyWeek Booking OpenCart extension

## Adding EasyWeek booking to an OpenCart store

1. Ask the user for their booking link (EasyWeek account › Integrations and Apps › Booking Widget), for example `https://booking.easyweek.io/their-company`. Never invent a company name.
2. Install the package: Extensions › Installer, upload `easyweek_booking.ocmod.zip` (keep the file name, OpenCart takes the extension code from it) and click Install. The store needs OpenCart 4.0.2.0 or later.
3. Extensions › Extensions › Other: Install EasyWeek Booking, then Edit: paste the link in Booking link, keep Status enabled, Save. The form refuses a link that does not start with `https://`. The settings are stored with the code `other_easyweek_booking` (keys `other_easyweek_booking_url`, `_floating_button`, `_button_text`, `_show_text`, `_position`, `_button_background`, `_status`).
4. For a booking form inside a page: Extensions › Extensions › Modules, Install EasyWeek booking form, add a module with the plus button (Show as: inside the page, full height of the screen, or a link), then place it in Design › Layouts.
5. Do not paste the widget script into the theme as well: the extension already loads it once per page.

Check: one floating button on the storefront, a click opens the booking form, nothing is added to admin pages, no entries from the extension in System › Maintenance › Error Logs.

## Working on this repository

- `easyweek_booking/` is the content of the package: `install.json`, `admin/`, `catalog/`, `system/`. `build.sh` zips it to `dist/easyweek_booking.ocmod.zip`; the installer of OpenCart unpacks it to `extension/easyweek_booking/`.
- Two extensions share the package. `admin/controller/other/easyweek_booking.php` is the settings page (type Other); its `install()` writes the defaults and registers the event `easyweek_booking`, its `uninstall()` removes the event (OpenCart deletes the settings). `admin/controller/module/easyweek_booking_form.php` is the module with instances (type Module), code `easyweek_booking.easyweek_booking_form`.
- Storefront: the event `catalog/view/common/footer/after` calls `catalog/controller/other/easyweek_booking.php` (`footer`), which puts `widget.js` and the start call before `</body>`. `catalog/controller/module/easyweek_booking_form.php` renders a module; a frame without a saved link adds the loader through `$this->document->addScript(..., 'footer')`, which also keeps it once per page.
- `system/library/widget.php` (`Opencart\System\Library\Extension\EasyweekBooking\Widget`) holds the shared rules: booking link check, loader address on the host of the link, the classes `easyweek-booking-button` and `easyweek-booking-link`, colour and size checks.
- `system/config/easyweek_booking.php` declares the documented defaults. No fallbacks: a missing or invalid value is never replaced at runtime; the storefront then leaves the feature out and writes the reason to the error log of OpenCart.
- Never set `module_easyweek_booking_form_status`: with it OpenCart would also render the module without options on every layout that holds one of its instances.
- Every visible string comes from the language files in `admin/language/en-gb` and `admin/language/de-de`; add a new key to both. The storefront shows only texts the merchant typed in.
- OpenCart escapes request values and renders Twig without autoescape. Option values are stored as typed (`html_entity_decode` on save) and escaped in the templates with `|e`; the module name keeps the escaped form because OpenCart prints it as it is. The start call is encoded with `JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT`.
- The code must run on PHP 8.0 (OpenCart 4.0.2.x): no enums, no readonly properties, no `never`. Routes use `.` as the method separator, as OpenCart 4.0.2.0 and later do.
- Do not copy `widget.js` into the package and do not proxy it.
- Checks: `OPENCART_DIR=/path/to/opencart-4.1.0.4 tools/check.sh` (php -l, the php-cs-fixer rules of OpenCart, PHPStan level 8 with the PHPStan extension of OpenCart, no long dashes in texts).
- Check on a local shop with OpenCart 4.1 and 4.0.2.3: install through Extensions › Installer, never by copying files, so the extension paths are registered.
- Texts for the OpenCart Marketplace are in `catalog/`.
