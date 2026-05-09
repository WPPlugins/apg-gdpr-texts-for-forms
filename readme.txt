=== APG GDPR texts for forms ===
Contributors: artprojectgroup
Tags: woocommerce, gdpr, contact form 7
Requires at least: 5.0
Tested up to: 7.0
Stable tag: 0.9.0
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
WC requires at least: 5.6
WC tested up to: 10.8.0
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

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

= Translations =
* Español ([**Art Project Group**](https://artprojectgroup.es/)).
* English ([**Art Project Group**](https://artprojectgroup.es/)).

= Technical support =
**Art Project Group** offers [**Technical support**](https://artprojectgroup.es/tienda/ticket-de-soporte) to configure or install ***APG GDPR texts for forms***.

= Origin =
**APG GDPR texts for forms** has been programmed to meet our own needs and those of our customers when implementing the GDPR on their websites.

= More information =
On our official website you can learn more about [**APG GDPR texts for forms**](https://artprojectgroup.es/plugins-para-wordpress/apg-textos-rgpd-para-formularios).

= Comments =
Don’t forget to leave us your comment on:

* [APG GDPR texts for forms](https://artprojectgroup.es/plugins-para-wordpress/apg-gdpr-texts-for-forms) on Art Project Group.
* [Art Project Group](https://www.facebook.com/artprojectgroup) on Facebook.
* [@artprojectgroup](https://x.com/artprojectgroup) on X.

= More plugins =
Remember that you can find more [plugins for WordPress](https://artprojectgroup.es/plugins-para-wordpress) and more [plugins for WooCommerce](https://artprojectgroup.es/plugins-para-woocommerce) on [Art Project Group](https://artprojectgroup.es) and our profile on [WordPress](https://profiles.wordpress.org/artprojectgroup/).

== Installation ==
1. You can:
 * Upload the folder `apg-gdpr-texts-for-forms` to the directory `/wp-content/plugins/` via FTP. 
 * Upload the full ZIP file via *Plugins -> Add New -> Upload* in the Administration Panel of your WordPress installation.
 * Search **APG GDPR texts for forms** in the search engine available on *Plugins -> Add New* and press *Install Now* button.
2. Activate the plugin through the *Plugins* menu in the WordPress Administration Panel.
3. Ready, now you can enjoy it, and if you like it and find it useful, make a [*donation*](https://artprojectgroup.es/tienda/donacion).

== Frequently asked questions ==
= Configuration is needed? =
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
= 0.9.0 =
* Added option to show or hide the GDPR information block. When disabled, only the acceptance checkbox is displayed, without text, CSS or JavaScript.
* Fixed Select2 initialization in the settings page: uses SelectWoo when WooCommerce is active, the WordPress bundled Select2 when available, or the locally bundled Select2 4.0.13 as a last resort.

== Translations ==
* *English*: by [**Art Project Group**](https://artprojectgroup.es/) (default language).
* *Español*: por [**Art Project Group**](https://artprojectgroup.es/).

== Support ==
Since **APG GDPR texts for forms** is totally free, **Art Project Group** only provides payment [**Technical Support**](https://artprojectgroup.es/tienda/ticket-de-soporte) service. In any case **Art Project Group** provide any kind of free technical support.

== Donation ==
Did you liked and you have proved useful **APG GDPR texts for forms** on your website? We would appreciate a [small donation](https://artprojectgroup.es/tienda/donacion) that will help us to continue improving this plugin and create more plugins totally free for the entire WordPress community.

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
