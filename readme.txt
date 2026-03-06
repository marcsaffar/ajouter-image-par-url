=== Ajouter Image par URL ===
Contributors: marcsaffar
Tags: media, image, upload, url, sideload
Requires at least: 6.0
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Import a remote image into the WordPress Media Library by pasting its direct URL.

== Description ==

Ajouter Image par URL adds an admin page under **Media > Ajouter Image par URL**.

Features:

* import a remote image into the Media Library;
* secure form handling with a WordPress nonce;
* URL validation and sanitization;
* success and error notices in the admin area;
* image preview after import;
* direct link to edit the imported media item.

== Installation ==

1. Upload the `ajouter-image-par-url` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Go to **Media > Ajouter Image par URL**.
4. Paste the direct URL of an image and submit the form.

== Frequently Asked Questions ==

= Which file formats are supported? =

Supported formats depend on WordPress and on the remote server hosting the image.

= Can I import any URL? =

You must use a direct public URL that points to an image file.

== Changelog ==

= 1.1.0 =
* added a license to the plugin header;
* prefixed global functions;
* added a security nonce;
* validated and sanitized form input;
* added an image preview after import;
* added a WordPress.org-style `readme.txt`.
