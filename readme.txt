=== TiboFatura – Turkish Invoice Details for WooCommerce ===
Contributors: webtibo
Tags: woocommerce, invoice, e-arsiv, e-fatura, turkey
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Requires Plugins: woocommerce
Stable tag: 1.0.18
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Turkish invoice fields for WooCommerce: Turkish ID / tax number validation, invoice status and link on orders, proforma and invoice email.

== Description ==

* Individual / company invoice fields at checkout; Turkish ID and tax number are validated.
* Invoice status, invoice number and invoice link on every order; invoice column in the order list.
* Printable proforma invoice for each order.
* "Your invoice is ready" email and invoice link in My Account.
* Invoice details (type, company, tax office, tax number) in the WooCommerce order emails; the Turkish ID number is masked for customers.
* e-Archive helper: short rules in the settings, 11111111111 for unknown individual buyers, and an optional order total above which the Turkish ID number is required.
* Tools tab: settings backup and restore (JSON), invoice records export (CSV / JSON) and a log with a level setting (also written to WooCommerce → Status → Logs, source "tibofatura").

The plugin makes no external requests.

**Pro add-on**

An optional Pro add-on is available separately at https://webtibo.com/eklentiler/tibofatura/. It adds automatic e-Archive / e-Invoice through your own Paraşüt or Nilvera account, e-Invoice taxpayer detection, the official PDF emailed to the customer, an accountant CSV export with a VAT breakdown, bulk actions in the order list (issue, export, print proformas, mark as issued) and a monthly report emailed to your accountant.

Deleting the plugin removes only its settings and log. Invoice details saved on orders (status, number, link, date) are kept, because they are legal records.

== Changelog ==

= 1.0.18 =
* Moved to the Pro add-on: accountant CSV export with the VAT breakdown, and the order list bulk actions (export invoice details, print proformas, mark invoice as issued). Your data and settings are kept.
* Invoice records (CSV / JSON) can still be exported from the Tools tab.

= 1.0.17 =
* The plugin no longer changes the look or order of the WordPress admin menu; its styles and scripts load only on its own screens.
* Scripts and styles are shipped as readable source.
* Script data uses a plugin-specific name.

= 1.0.16 =
* Admin menu: removed the notch shown on hover.

= 1.0.15 =
* New: WebTibo component kit in the admin: Ctrl+K command palette, collapsible sidebar, optional interface sounds (off by default), in-page confirm dialogs and toast notices.
* New: progress runners, history cards and sortable tables on the plugin screens.
* Mobile layout fixes and thinner note box borders.

= 1.0.14 =
* New: panel light/dark/auto theme switch.
* Dark mode contrast fixes, new animated line-icon logos and admin menu polish.

= 1.0.13 =
* Admin menu: new WebTibo menu design with clearer section labels, counters and a clearly marked selected item.

= 1.0.12 =
* New: a "WebTibo" screen, linked at the bottom of the plugin's sidebar, lists our other plugins, themes and services. Nothing is installed automatically; WordPress.org plugins open in WordPress's own installer.
* New: invoice details in the order emails (Turkish ID number masked in customer emails).
* New: e-Archive helper in the settings and an optional order total above which individual buyers must enter their Turkish ID number; a typed 11111111111 counts as empty.
* New: accountant CSV now has base and VAT columns per VAT rate and a totals row.
* Admin menu: the WebTibo group is one block again, with a tinted panel, "WEBTIBO" and "Plugin" labels with a thin line, and it can be collapsed (click the header or the label; keyboard accessible, remembered, opens automatically on WebTibo pages).

= 1.0.11 =
* Fix: fatal error when WebTibo plugins of different versions are active together.

= 1.0.10 =
* Admin menu: each plugin is its own menu item again, grouped under a "WebTibo" header right below Dashboard (alphabetical, works in the folded menu and every admin colour scheme); the old shared WebTibo parent menu and its Overview page are gone.
* Admin screens restyled in the WebTibo look: ink, paper and a single red accent, no gradients, halftone logo mark, dark mode and spring motion.
= 1.0.9 =
* Safer upgrade from old versions: only this plugin's own data is moved.
* Flat admin colours, description wording.

= 1.0.8 =
* TiboFatura now lives under the shared WebTibo admin menu.

= 1.0.7 =
* New Tools tab: settings backup and restore, invoice records export (CSV / JSON) and a log (last 200 entries, passwords and keys hidden).
* New: log level setting; failed "invoice is ready" emails are logged.
* Uninstall keeps the invoice details on orders and now also removes the log.

= 1.0.6 =
* Plugins screen links unified: Get started, Settings and Go Pro under the name; Documentation, Support in the details row.

= 1.0.5 =
* Full plugin name and WordPress.org readiness tweaks.

= 1.0.4 =
* New: accountant CSV export by date range and invoice status (Overview tab).
* New: order list bulk actions: export invoice details (CSV), print proformas, mark invoice as issued.

= 1.0.3 =
* Admin interface CSS classes now use the plugin's own prefix.

= 1.0.2 =
* Review compatibility checks; no functional changes.

= 1.0.1 =
* Prefixed all functions, options, hooks, handles, checkout fields and order meta keys with the plugin slug (existing data is migrated automatically); escaped output; removed load_plugin_textdomain.

= 1.0.0 =
* First release.
