=== APG GDPR texts for forms ===
Contributors: artprojectgroup
Tags: woocommerce, gdpr, contact form 7
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
WC requires at least: 5.6
WC tested up to: 11.2.1
License: GNU General Public License v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Add GDPR texts for WordPress and WooCommerce forms.

== Description ==
**APG GDPR texts for forms** add the legal texts to adapt WordPress and WooCommerce to the GDPR.

= Features =
* Fully customizable texts.
* Includes the shortcode [privacy_policy] to add the link to the privacy page configured in the WordPress Privacy settings.
* You can customize the privacy page if you don’t have it configured in WordPress Privacy settings.
* Includes the shortcode [apg_rgpd] to be able to add the texts in any form.
* Add legal texts in the WordPress comment form.
* Fully compatible with Contact Form 7.
* Fully compatible with WooCommerce.
* Fully compatible with the Checkout block of the WordPress block editor.
* Fully compatible with WPML.
* Adds the legal texts in the WooCommerce registration form.
* Adds the legal texts in the WooCommerce product rating form.
* Adds the legal texts in the WooCommerce checkout form.
* Adds a button to delete the account in the WooCommerce Account Details form.
* Validates the privacy acceptance on the server and records it in the WooCommerce order.
* Customizable appearance of the information block: sizes, colour and spacing.
* Contextual help inside the plugin, in the *Help* tab of the settings screen, with one panel per block and a link to the full documentation.

= Translations =
* Español ([**Art Project Group**](https://artprojectgroup.com/)).
* English ([**Art Project Group**](https://artprojectgroup.com/)).

= Technical support =
**Art Project Group** offers [**Technical support**](https://artprojectgroup.com/shop/technical-support) to configure or install ***APG GDPR texts for forms***.

= Origin =
**APG GDPR texts for forms** has been programmed to meet our own needs and those of our customers when implementing the GDPR on their websites.

= More information =
On our official website you can learn more about [**APG GDPR texts for forms**](https://artprojectgroup.com/wordpress-plugins/apg-gdpr-texts-for-forms).

You can also read the [full documentation](https://artprojectgroup.com/documentation/apg-gdpr-texts-for-forms), with every setting explained one by one.

Or try it right now in the [live demo](https://demos.artprojectgroup.com/apg-gdpr-texts-for-forms/): a complete WordPress that opens in your own browser, with the plugin already installed and set up.

= Comments =
Don’t forget to leave us your comment on:

* [APG GDPR texts for forms](https://artprojectgroup.com/wordpress-plugins/apg-gdpr-texts-for-forms) on Art Project Group.
* [Art Project Group](https://www.facebook.com/artprojectgroup) on Facebook.
* [@artprojectgroup](https://x.com/artprojectgroup) on X.

= More plugins =
Remember that you can find more [plugins for WordPress](https://artprojectgroup.com/wordpress-plugins) and more [plugins for WooCommerce](https://artprojectgroup.com/woocommerce-plugins) on [Art Project Group](https://artprojectgroup.com) and our profile on [WordPress](https://profiles.wordpress.org/artprojectgroup/).

== Installation ==
1. You can:
 * Upload the folder `apg-gdpr-texts-for-forms` to the directory `/wp-content/plugins/` via FTP. 
 * Upload the full ZIP file via *Plugins -> Add New -> Upload* in the Administration Panel of your WordPress installation.
 * Search **APG GDPR texts for forms** in the search engine available on *Plugins -> Add New* and press *Install Now* button.
2. Activate the plugin through the *Plugins* menu in the WordPress Administration Panel.
3. Ready, now you can enjoy it, and if you like it and find it useful, make a [*donation*](https://artprojectgroup.com/shop/donation).

== Frequently asked questions ==
= Is configuration needed? =
The configuration is very simple since you will only have to customize the predefined texts that the plugin comes with.

== Screenshots ==
1. Screenshot of APG GDPR texts for forms.
2. Screenshot of WooCommerce Checkout form (description hidden).
3. Screenshot of WooCommerce Checkout form.
4. Screenshot of WordPress comment form.
5. Screenshot of WooCommerce registration form.
6. Screenshot of WooCommerce Account Details form.
7. Screenshot of WooCommerce product review form.

== Changelog ==
= 1.2.1 =
* The links to the website, the documentation, the donation and the support now open in the language of whoever is looking at the screen.
= 1.2.0 =
* New contextual help on the settings screen, with one panel per block and a link to the full documentation.
* Fixed: the information block never opened at the checkout, because it was opened and closed by the same click.

= 1.1.0 =
* Added style options for the GDPR information block: header size, text size, colour and top spacing, each measure in the unit you prefer (%, px, em, rem...), with a preview of the CSS that gets injected.
* The injected CSS is now built from those options, and the settings kept from previous versions are read as before, so the block looks exactly the same until you change something.
* Removed the code editor left over in the settings page, which initialized itself on a field that no longer existed.
* Tested up to WordPress 7.2 and WooCommerce 11.1.2.
= 1.0.0 =
* The privacy acceptance is now required and recorded in the order on the Checkout block, which until now placed orders without it. The new `apg_rgpd_valida_checkout_bloques` filter turns off that server-side check for stores taking express payments.
* Fixed the settings form emptying the fields it does not display, such as the Privacy Policy page once WordPress has one configured.
* Fixed the WooCommerce registration discarding its own errors when the privacy checkbox was not accepted.
* Fixed the GDPR texts being able to output HTML on the Checkout block when saved containing HTML entities.
* Fixed the comment privacy validation being skipped through a request parameter.
* Fixed the `class` attribute of the `[apg_rgpd]` shortcode allowing HTML to be injected into the page, which any user able to write content could exploit.
* Deleting the account now requires an active session, and the new `apg_rgpd_reasignar_contenido` filter reassigns the user content instead of deleting it.
* The configuration notice is now only shown to users who can configure the plugin.
* Declared the minimum PHP version required by the plugin.
* Minor fixes: duplicated closing label tag, leftover transient after uninstalling, administration assets loaded only on the plugin screens, a deprecation notice on PHP 8.1 or later on a new installation, and the `[apg_rgpd]` shortcode losing its purposes line when `type` had an unknown value.
= 0.9.0 =
* Added option to show or hide the GDPR information block. When disabled, only the acceptance checkbox is displayed, without text, CSS or JavaScript.
* Fixed Select2 initialization in the settings page: uses SelectWoo when WooCommerce is active, the WordPress bundled Select2 when available, or the locally bundled Select2 4.0.13 as a last resort.
= 0.8.1 =
* Fixed a conflict with wpDiscuz by skipping APG GDPR comment-field injection and validation when wpDiscuz agreement fields are used.
= 0.8.0 =
* Minor bug fixes.
= 0.7.0 =
* Minor bug fixes.
= 0.6.0 =
* Minor bug fixes.
* Added an option to select the Privacy Policy page or a custom link if no configuration exists in WordPress.
= 0.5.0 =
* Added full compatibility with WPML.
= 0.4.0 =
* Minor bug fixes.
= 0.3.0 =
* Minor bug fixes.
= 0.2.0.1 =
* Replacement of the [rgpd] shortcode with [apg_rgpd].
= 0.2.0 =
* Minor bug fixes.
* Updated Spanish translation.
= 0.1.0 =
* Initial version.

== Upgrade Notice ==
= 1.2.0 =
* Fixes the information block not opening at the checkout, and adds contextual help to the settings screen.

= 1.1.0 =
* The appearance of the information block can now be configured from the settings page. Your current look is kept unless you change it.

== Translations ==
* *English*: by [**Art Project Group**](https://artprojectgroup.com/) (default language).
* *Español*: por [**Art Project Group**](https://artprojectgroup.com/).

== Support ==
Since **APG GDPR texts for forms** is totally free, **Art Project Group** only provides payment [**Technical Support**](https://artprojectgroup.com/shop/technical-support) service. In no case does **Art Project Group** provide any kind of free technical support.

== Donation ==
Did you like and find **APG GDPR texts for forms** useful on your website? We would appreciate a [small donation](https://artprojectgroup.com/shop/donation) that will help us to continue improving this plugin and create more plugins totally free for the entire WordPress community.

== Thanks ==
* To all of you who use it.
* To all of you who help to improve it.
* To all of you who encourage us with your comments.

Thank you all so much!

== External Services ==
This plugin connects to the WordPress.org Plugins API to fetch plugin information.

It sends the plugin slug when requesting data.

More info: https://wordpress.org/about/privacy/

This plugin bundles the Select2 library (version 4.0.13) locally and uses it in the administration panel only when WooCommerce is not active and WordPress does not provide its own copy. No external requests are made to load this library.
