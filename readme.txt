=== Notification Review for Gravity Forms ===
Contributors: rgbivens
Tags: gravity forms, notifications, email, form management, admin
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.4.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds a "Notification Review" submenu item under Forms to display a table of all Gravity Forms notifications on your website.

== Description ==

**Notification Review for Gravity Forms** solves a common problem: when you have many forms sending notifications to many different people, it can be difficult to get a clear picture of who is receiving what.

This plugin adds a **Notification Review** submenu item under the Gravity Forms menu that displays a searchable, filterable table of every notification across all your forms — including Send To, From Name, From Email, Reply To, BCC, and Subject.

= Features =

* Centralized table of every Gravity Forms notification across all forms
* Filter by form status (Active / Inactive / All)
* Filter by individual form
* Filter by notification status (Active / Inactive / All)
* Search by email address or subject
* Sortable columns (Form ID, Form Title, Notification Name)
* Column visibility toggles via the Screen Options tab
* Direct edit links to each notification in Gravity Forms
* Reset Filters button to return to the default view

= Use Cases =

* Auditing notifications before off-boarding a staff member — find every notification going to their email address in seconds
* Verifying delivery addresses after a domain migration
* Quickly spotting inactive or misconfigured notifications across a large form library
* Compliance review — confirm who receives sensitive form data

== Installation ==

1. Upload the `notification-review-for-gravity-forms` folder to `/wp-content/plugins/`
2. Activate the plugin through the Plugins menu in WordPress
3. Gravity Forms must be installed and active
4. Navigate to **Forms → Notification Review** to view and filter your notifications

== Frequently Asked Questions ==

= What is this plugin for? =

This plugin provides a centralized table to review all Gravity Forms notifications, including Send To, From Name, From Email, Reply To, BCC, and Subject fields, with options to filter by form status, form title, and notification status, and to search by email address or subject.

= How do I use it? =

After activating the plugin, go to the Forms menu in the WordPress admin and select **Notification Review**. Use the dropdowns to filter by form status, form, or notification status. Use the search box to find notifications by email address or subject. Click a Form Title or Notification Name to edit directly in Gravity Forms.

= Does this require anything besides Gravity Forms? =

No. This plugin only requires Gravity Forms to be installed and active. No other add-ons or dependencies are needed.

== Screenshots ==

1. Default view of the Notification Review table showing all notifications across all active forms.
2. Filtering notifications by a keyword such as "New."
3. Viewing all notifications for a single selected form.

== Changelog ==

= 1.4.1 =
* Bugfix: clicking a column heading to sort did nothing unless a filter or search had been used first. Sorting now works from the default view.
* Bugfix: sorting by Form ID now sorts numerically (9 before 10) instead of as text. Form Title and Notification Name sorting is now case-insensitive.
* Tested up to WordPress 7.2.

= 1.4 =
* Rebranded plugin, bringing it into the LunrPro line of plugins. Check out www.lunr.pro for more info.
* Updated license to GPL-2.0+

= 1.3 =
* Added dropdown filter to display Active, Inactive, or All Notifications.
* Added column visibility toggles under the Screen Options tab.

= 1.2 =
* Fixed incorrect call to `$form['notifications']` causing the notifications table to return no results.

= 1.1 =
* Updated plugin name and function references for consistency.

= 1.0 =
* Initial release with table display, email search, form status filter (Active / Inactive / All), and Edit links for Gravity Forms notifications.

== Upgrade Notice ==

= 1.3 =
Adds notification status filtering and Screen Options column toggles.
