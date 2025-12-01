=== Notification Review for Gravity Forms ===
Contributors: rgbivens
Tags: gravity forms, notifications, email, form management, admin
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.3
License: GPLv2
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds a "Notification Review" submenu item under Forms to display a table of all Gravity Forms notifications on your website.

== Description ==
Notification Review for Gravity Forms adds a "Notifications Review" submenu item under Forms to display a table of all form notifications, including Send To, From Name, From Email, Reply To, BCC, and Subject, with filtering by form status and search by email or subject. This can be a very helpful plugin when you have a lot of forms with notifications going to many different people. One use case might be checking to see what notifications are being sent to an individual that is no longer in their position.

== Installation ==

1. Upload the plugin files to the /wp-content/plugins/ directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Ensure Gravity Forms is installed and active, as this plugin requires it to function.
4. Navigate to the "Forms" menu in the WordPress admin, and click "Notification Review" to view and filter form notifications.

== Frequently Asked Questions ==
= What is this plugin for? =
This plugin provides a centralized table to review all Gravity Forms notifications, including Send To, From Name, From Email, Reply To, BCC, and Subject fields, with options to filter by form status (Active or Inactive) and search by email address or subject.

= How do I use it? =
After activating the plugin, go to the "Forms" menu in the WordPress admin and select "Notification Review." Use the dropdown to filter by Active, Inactive, or All Forms, and use the search box to find notifications by email address or subject. Click the "Form Title" to edit the form or "Edit" links to modify notifications directly in Gravity Forms.

== Screenshots ==
1. This is the default view of the notifications review table.
2. This is an example showing filtering the notifications by the keyword "New."
3. This is an example showing all notifications of a single form.

== Changelog ==
= 1.3 =
- New features: (1) Added dropdown filter to display Active, Inactive, or All Notifications (2) Added column visibility toggles under "Screen Options" tab to show/hide all columns in the table.

= 1.2 =
- Fixed incorrect call to $form['notifications'] causing the table of notifications to not return anything

= 1.1 =
- Updating plugin name and function references to match

= 1.0 =
- Initial release with table display, email search, status filter (Active/Inactive/All), and Edit links for Gravity Forms notifications.

== Upgrade Notice == 