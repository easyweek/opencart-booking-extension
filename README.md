# EasyWeek Booking for OpenCart

OpenCart 4 extension that adds [EasyWeek](https://easyweek.io/business) online appointment booking to your store: a floating "Book now" button on every storefront page, and a module that shows the booking form inside a page, over the full height of the screen, or as a link that opens it. Clients book a service, a specialist and a free time without leaving your store.

![The EasyWeek booking form opened on top of a website page](https://userstatic.com/f/34655d89-8c98-4e88-a628-434a0ff1e104.png)

- **OpenCart Marketplace:** [EasyWeek Online Appointment Booking](https://www.opencart.com/index.php?route=marketplace/extension/info&extension_id=50988)
- **Download:** `easyweek_booking.ocmod.zip` from the [releases of this repository](https://github.com/easyweek/opencart-booking-extension/releases), then Extensions › Installer
- **Widget reference:** [Booking widget for developers](https://support.easyweek.io/hc/en-us/articles/19318693889076)
- **Other ways to add the widget:** [easyweek/widget-example-integration](https://github.com/easyweek/widget-example-integration)

## Install

1. In the admin open Extensions › Installer, click **Upload** and choose `easyweek_booking.ocmod.zip`. Click **Install** in the row of EasyWeek Booking. Keep the file name: OpenCart takes the extension code from it.
2. Open Extensions › Extensions, choose the type **Other** and click **Install** (the green plus) in the row of EasyWeek Booking, then **Edit** (the pencil).
3. Copy your booking link from your EasyWeek account: [Integrations and Apps › Booking Widget](https://my.easyweek.io/apps/widget). It looks like `https://booking.easyweek.io/your-company`.
4. Paste the link in **Booking link** and click **Save**.

The floating "Book now" button now shows in the corner of every storefront page. A click opens the booking form on top of the page. Admin pages stay untouched.

## Settings

Extensions › Extensions › Other › EasyWeek Booking:

| Setting | What it does |
| --- | --- |
| Booking link | Your EasyWeek booking link. It must start with `https://`. While it is empty the extension adds nothing to the storefront |
| Floating button | Show the booking button in the corner of every page |
| Button text | The label of the button, "Book now" after the install. It cannot be empty |
| Show the text next to the icon | Show the label next to the round icon |
| Button position | Bottom right or bottom left |
| Button colour | A hex colour such as `#58B44B`; empty keeps the EasyWeek green |
| Status | The usual OpenCart switch. Disabled: the extension adds nothing to the storefront from these settings |

A value that is not valid is not saved: OpenCart marks the field and shows what to correct under it, for example "The booking link must start with https://, for example https://booking.easyweek.io/your-company." The settings apply to every store of a multistore installation.

With the floating button switched off, widget.js still loads on every page, so a booking form module of the type "link" and any element with the class `easyweek-booking-button` keep opening the form on top of the page.

## Booking form inside a page

1. Extensions › Extensions › **Modules**: click **Install** in the row of **EasyWeek booking form**, then the plus button to add a module.
2. Fill in the options below and save. Add as many modules as you need, each with its own options.
3. Design › Layouts: open a layout (Home, Information, Product, ...), add the module to a position such as Content Top or Content Bottom and save.

| Option | What it does |
| --- | --- |
| Module Name | The name you see in the module list and in Design › Layouts |
| Show as | Booking form inside the page (default), booking form over the full height of the screen, or a link that opens the booking form |
| Booking link | Empty uses the link from the settings. A deeper [booking link](https://support.easyweek.io/hc/en-us/articles/19318693889076) opens a location, a service, a specialist, a gift card or a membership straight away |
| Width, Height | The size of the form inside the page in pixels, 550 by 600 by default |
| Link text | The text of the link, "Book now" by default. A link to the saved booking link opens the form on top of the page; a link with a booking link of its own is a plain link to that booking page |
| Form title | The title screen readers announce, "Online booking" by default |
| Status | The usual OpenCart switch of a module |

A module without a booking link of its own and without a saved link in the settings shows nothing to visitors; its form in the admin says so. OpenCart keeps the admin sign-in apart from the storefront, so the storefront itself shows no notice. A module whose saved options are not valid shows nothing either and writes the reason to System › Maintenance › Error Logs.

Any element with the class `easyweek-booking-button` opens the booking form, for example a link in a menu or in the text of an information page.

In OpenCart 4.0 the row of the module itself in the module list says "Disabled"; that row only adds modules, and each booking form below it has its own status.

## Content Security Policy

OpenCart sends no Content Security Policy. If your hosting or a security extension adds one, allow the host of your booking link (`booking.easyweek.io` for most companies) for scripts and frames. When analytics tools are connected to the booking form in your EasyWeek account (Google Analytics, Google Tag Manager, Meta Pixel, Cookiebot), `widget.js` loads their scripts on your pages; allow those hosts as well.

## Requirements

- OpenCart 4.0.2.0 or later: 4.0.2.x and 4.1.0.x, with the PHP version that release needs (PHP 8.0 or later for 4.0.2.x, PHP 8.1 or later for 4.1.0.x). OpenCart 3 and 4.0.0.0 to 4.0.1.x are not supported
- The default theme or a theme that keeps `</body>` in its `common/footer` template and prints the footer scripts of OpenCart
- An [EasyWeek account](https://easyweek.io/business/free): online booking is part of every plan, the free one included

Tested on OpenCart 4.1.0.4 with PHP 8.4.27 and on OpenCart 4.0.2.3 with PHP 8.2.35, both with MariaDB 11.8.10, Apache 2.4 and the default theme: install through Extensions › Installer, settings and their validation, the floating button, every type of the booking form module on layouts, uninstall of both extensions. The German admin texts were checked on 4.1.0.4.

## Uninstall

1. Extensions › Extensions › Other: **Uninstall** EasyWeek Booking. OpenCart deletes the settings; the extension removes its event, so the storefront gets no widget any more.
2. Extensions › Extensions › Modules: **Uninstall** EasyWeek booking form. OpenCart deletes the booking form modules and their places in the layouts.
3. Extensions › Installer: **Uninstall**, then **Delete** in the row of EasyWeek Booking to remove the files.

## Privacy

The extension stores only its settings and the options of its modules. It sets no cookie and collects no data in your store. The booking form and `widget.js` load in the browser of the visitor from EasyWeek, the host of your booking link (`booking.easyweek.io` for most companies). The extension does not copy or proxy `widget.js`. When the address of a page carries campaign parameters (UTM tags, gclid), the widget script keeps them in the local storage of the visitor's browser under the key `ew_tracking` and passes them to the booking form, so that you see where a booking came from. Terms and policies: [easyweek.io/business/terms-and-policies](https://easyweek.io/business/terms-and-policies), privacy: [easyweek.io/business/privacy](https://easyweek.io/business/privacy).

## About EasyWeek

EasyWeek is online booking and business management software for service businesses: beauty salons, barbershops, nail and lash studios, massage and spa, clinics, fitness and yoga studios, schools and rentals. More than 50,000 users run their bookings, clients, payments and reminders in it. All features: [github.com/easyweek](https://github.com/easyweek) and [easyweek.io/business/features](https://easyweek.io/business/features). Support: [support.easyweek.io](https://support.easyweek.io).

## Development

```bash
OPENCART_DIR=/path/to/opencart-4.1.0.4 tools/check.sh   # php -l, the php-cs-fixer rules of OpenCart, PHPStan level 8, no long dashes
./build.sh                                              # dist/easyweek_booking.ocmod.zip
```

`OPENCART_DIR` is an unpacked release zip of OpenCart 4.1 from [github.com/opencart/opencart/releases](https://github.com/opencart/opencart/releases): it ships `.php-cs-fixer.php`, `tools/php-cs-fixer.phar`, `tools/phpstan.phar` and the PHPStan extension of OpenCart. The extension sources are in `easyweek_booking/`, the English and German texts in `easyweek_booking/admin/language/`. Texts for the OpenCart Marketplace are in `catalog/`. Notes for coding agents: [AGENTS.md](AGENTS.md).

## More from EasyWeek on GitHub

- [easyweek/widget-example-integration](https://github.com/easyweek/widget-example-integration): every way to install the widget, with a live demo
- [easyweek/wordpress-booking-plugin](https://github.com/easyweek/wordpress-booking-plugin): WordPress plugin with a shortcode and a floating button
- [easyweek/magento-booking-module](https://github.com/easyweek/magento-booking-module): Magento 2 module with a floating button and a CMS widget
- [easyweek/craft-booking-plugin](https://github.com/easyweek/craft-booking-plugin): Craft CMS plugin with a floating button and a booking form for Twig templates
- [easyweek/booking-widget-react](https://github.com/easyweek/booking-widget-react): React and Next.js
- [easyweek/easyweek-mcp](https://github.com/easyweek/easyweek-mcp): connect EasyWeek to Claude, ChatGPT and Cursor
- [easyweek/agent-skills](https://github.com/easyweek/agent-skills): skills for Claude Code, Cursor and Codex

## License

[GPL-3.0-or-later](LICENSE), the license of OpenCart itself. Copyright EasyWeek GmbH. EasyWeek is a registered trademark of EasyWeek GmbH.
