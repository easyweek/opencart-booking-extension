# OpenCart Marketplace listing: EasyWeek Booking

Published 2026-12-01: https://www.opencart.com/index.php?route=marketplace/extension/info&extension_id=50988 (extension id 50988, account `easyweek`).

Texts for the extension page on opencart.com (Account › My Extensions › Add Extension, later Edit). All texts are English.

What the form takes (checked in the account on 2026-12-01):

- Description and Documentation are BBCode, not HTML or Markdown: `[b]`, `[i]`, `[list]` with `[*]` items, `[list=1]`, `[url=...]text[/url]`, `[img]`. Convert the texts below before pasting.
- Category `Modules`, License `Free`, Publish `Yes`.
- Image 260 x 152 (marketplace thumbnail), Banner 710 x 380 (extension page), any number of additional images. The site converts them to JPEG.
- Download: the zip plus a name and the compatible versions as checkboxes. The original file name is kept for the download, so upload `easyweek_booking.ocmod.zip` under that name.
- A free extension is listed at once, without a seller account and without a review step. The seller application (payout details) is only for paid extensions.

Seller rules shown in the account that matter for this listing: a free extension must be usable out of the box and contain no pay-to-use links; no links to a developer's own extension marketplace in the code or on the listing; the code must be open, not encrypted; support is expected as long as the extension is listed. For this reason the published description has no link to the EasyWeek pricing page.

## What to enter and upload

| Field | Value |
| --- | --- |
| Name | EasyWeek Online Appointment Booking |
| Package | `dist/easyweek_booking.ocmod.zip`, built by `./build.sh`. The file name must stay `easyweek_booking.ocmod.zip`: the installer of OpenCart takes the extension code from it. `install.json` is at the root of the zip, next to `admin/`, `catalog/` and `system/` |
| Version | 1.0.1, the `version` of `install.json` |
| Compatibility | 4.0.2.0, 4.0.2.1, 4.0.2.2, 4.0.2.3, 4.1.0.0, 4.1.0.1, 4.1.0.2, 4.1.0.3, 4.1.0.4. Tested on 4.0.2.3 and 4.1.0.4 |
| Price | Free |
| License | GPL-3.0-or-later in the repository; the form only asks Free or Paid |
| Category | Modules |
| Tags | see below |
| Demo | none |
| Documentation | https://github.com/easyweek/opencart-booking-extension#readme |
| Support | https://support.easyweek.io |
| Images | Thumbnail 260 x 152, banner 710 x 380, three cards 1600 x 900 and the settings page. Sources: Media library, tags `easyweek, plugins, opencart` |

Screenshots to take:

1. Storefront: the floating "Book now" button on the home page
2. Storefront: the booking form opened on top of a page
3. Storefront: the booking form inside the home page through the module
4. Admin: Extensions › Extensions › Other › EasyWeek Booking, the settings page
5. Admin: the EasyWeek booking form module and Design › Layouts with the module in Content Top

## Short description

Online appointment booking for your OpenCart store: a floating Book now button on every page and a booking form module for your layouts. Clients pick a service, a specialist and a free time without leaving your store.

## Long description

**[EasyWeek](https://easyweek.io/business)** is online booking and business management software for service businesses: beauty salons, barbershops, nail and lash studios, massage and spa, clinics, fitness and yoga studios, schools and rentals. More than 50,000 users run their bookings, clients, payments and reminders in it.

EasyWeek Online Appointment Booking adds the EasyWeek booking form to your OpenCart store. A floating "Book now" button stands in the corner of every storefront page, and a click opens the booking form on top of the page. With the module "EasyWeek booking form" the form can also stand inside any layout, fill the whole height of the screen, or open from a link. Clients pick a service, a specialist and a free time without leaving the store, and every booking lands in your EasyWeek calendar.

**The extension is free. It needs an EasyWeek account: online booking is part of every EasyWeek plan, the free one included.**

### Features

- Floating booking button on every storefront page, with your own text, the bottom right or bottom left corner and your own colour
- Module "EasyWeek booking form" with as many modules as you need, placed through Design › Layouts: the form inside the page, the form over the full height of the screen, or a link that opens the form
- Deep links: a module can open a location, a service, a specialist, a gift card or a membership straight away
- Any element with the class easyweek-booking-button opens the booking form, for example a link in your menu
- The booking link, the button text and the colour are checked when you save, and the error shows at the field
- Works through an OpenCart event: no changes to core files and no OCMOD modifications
- English and German admin texts included

### Account

To use the extension you need an EasyWeek account. The account is not created during the installation. Create one on the [sign-up page](https://easyweek.io/business/free). Online booking is part of every EasyWeek plan, the free one included.

### Privacy

The extension stores only its settings in the store. The booking form and the widget script load in the browser of the visitor from EasyWeek, the host of your booking link. When the address of a page carries campaign parameters (UTM tags, gclid), the widget script keeps them in the local storage of the visitor's browser under the key ew_tracking and passes them to the booking form, so that you see where a booking came from.

### Links

- EasyWeek for business: [easyweek.io/business](https://easyweek.io/business)
- Help center: [support.easyweek.io](https://support.easyweek.io)
- Source code and documentation: [github.com/easyweek/opencart-booking-extension](https://github.com/easyweek/opencart-booking-extension)

## Tags

booking, appointment, appointment booking, online booking, scheduling, booking widget, salon, beauty, spa, calendar

## Release notes

Version 1.0.0, first release:

- Floating booking button on every storefront page
- Module "EasyWeek booking form" for layouts: inside the page, full height of the screen, or a link
- Settings with validation of the booking link, the button text and the colour
- English and German admin texts

## Upload notes

- Build the zip with `./build.sh` from a clean checkout; it contains only `install.json`, `admin/`, `catalog/` and `system/`.
- A new version needs a higher `version` in `install.json` and a new git tag.
- The extension calls no external service from the server. The browser of the visitor loads `widget.js` and the booking form from the host of the booking link.
- The long description names no other EasyWeek products.
