=== MonCash Payment Gateway Plugin for WooCommerce ===

Contributors: davidjeudy
Tags: woocommerce, payments, moncash, haiti, htg, digicel, wordpress
Requires at least: 4.5
Tested up to: 6.7.1
Stable tag: 2.0.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Add MonCash payment gateway to your WooCommerce store and start accepting payments with Digicel MonCash.

== Description ==

This is a MonCash payment gateway for WooCommerce.

MonCash is Digicel's mobile money service in Haiti. This plugin allows Haitian merchants to accept payments from customers using their MonCash accounts directly on their WooCommerce stores.

To get started with MonCash, visit [MonCash website](https://mymoncashpay.com/) to create your merchant account.

MonCash WooCommerce Payment Gateway allows you to accept payment on your WooCommerce store using MonCash wallets.

With this MonCash WooCommerce Payment Gateway plugin, you will be able to accept payments in:

* **HTG (Haitian Gourde)**

== Note ==

This plugin is meant to be used by merchants in Haiti.

== Plugin Features ==

* **Accept payment** via MonCash wallet
* **Seamless integration** into the WooCommerce checkout page
* **Modern architecture** with WooCommerce Blocks support
* **Secure transactions** with proper encryption
* **Multi-environment support** (Sandbox and Production)

== Installation ==

= Automatic Installation =
1. Login to your WordPress Dashboard.
2. Click on "Plugins > Add New" from the left menu.
3. In the search box type **MonCash Payment Gateway for WooCommerce**.
4. Click on **Install Now** on **MonCash Payment Gateway for WooCommerce** to install the plugin on your site.
5. Confirm the installation.
6. Activate the plugin.
7. Click on "WooCommerce > Settings" from the left menu and click the **"Payments"** tab.
8. Click on the **MonCash** link from the available Checkout Options
9. Configure your **MonCash** settings accordingly.

= Manual Installation =
1. Download the plugin zip file.
2. Login to your WordPress Admin. Click on "Plugins > Add New" from the left menu.
3. Click on the "Upload" option, then click "Choose File" to select the zip file you downloaded. Click "OK" and "Install Now" to complete the installation.
4. Activate the plugin.
5. Click on "WooCommerce > Settings" from the left menu and click the **"Payments"** tab.
6. Click on the **MonCash** link from the available Checkout Options
7. Configure your **MonCash** settings accordingly.

== Configure the plugin ==

To configure the plugin, go to **WooCommerce > Settings** from the left hand menu, then click **Checkout** from the top tab. You will see **MonCash** as part of the available Checkout Options. Click on it to configure the payment gateway.

* **Enable/Disable** - check the box to enable MonCash Payment Gateway.
* **Title** - allows you to determine what your customers will see this payment option as on the checkout page.
* **Description** - controls the message that appears under the payment fields on the checkout page.
* **Environment** - Select Sandbox for testing or Production for live transactions.
* **Secret Key** - Enter your Secret Key provided by MonCash.
* **Business Key** - Enter your Business Key provided by MonCash.
* Click on **Save Changes** for the changes you made to be effected.

== Frequently Asked Questions ==

= What Do I Need To Use The Plugin? =

1. You need to have WooCommerce plugin installed and activated on your WordPress site.
2. You need to open a MonCash merchant account on [MonCash](https://mymoncashpay.com/)
3. Your store currency should be set to HTG (Haitian Gourde)

= Which currencies does this plugin support? =

Currently, this plugin only supports HTG (Haitian Gourde) as MonCash operates primarily in Haiti.

= Is this plugin secure? =

Yes, this plugin uses modern security practices and encryption methods to ensure secure transactions.

== Screenshots ==

1. MonCash Payment Gateway settings page
2. MonCash payment option on checkout page
3. MonCash payment processing

== Changelog ==

= 2.0.0 =
* Complete rewrite with modern architecture
* Added WooCommerce Blocks support
* Improved security with modern encryption
* Better error handling and user experience
* Removed obsolete dependencies
* Added webpack build system
* Updated to support latest WooCommerce versions

= 1.0.0 =
* Initial version

== Upgrade Notice ==

= 2.0.0 =
Major update with modern architecture, improved security, and WooCommerce Blocks support. Please test in staging environment before updating production sites.