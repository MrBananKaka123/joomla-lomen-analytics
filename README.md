# Lomen Analytics for Joomla

Adds [Lomen Analytics](https://lomenanalytics.com/?utm_source=joomla&utm_medium=directory&utm_campaign=launch-directories) to a Joomla site. We make Lomen, a hosted web analytics tool that sets no cookies.

Works with Joomla 5.4 and 6. Tested on Joomla 5.4.12 with PHP 8.1, and on Joomla 6.2.2 with PHP 8.3 and 8.5.

## Install

1. Download `plg_system_lomenanalytics-1.0.0.zip` from the [latest release](https://github.com/MrBananKaka123/joomla-lomen-analytics/releases/latest).
2. In Joomla, go to System, Install, Extensions, and upload the file.
3. Go to System, Manage, Plugins, and open "System - Lomen Analytics".
4. Enter your site ID, set the status to Enabled, and save.

The site ID is the `data-site-id` value in the snippet you get when you add your site in Lomen. You can also paste the whole snippet. Nothing is loaded until it is set.

Joomla shows new versions under System, Update, Extensions.

## What it does

- Adds one deferred script tag to the `<head>` of your public pages. Your template stays as it is.
- Leaves the administrator, feeds, error pages, pop-ups and print views alone.
- Your server sends nothing. The visitor's browser loads the script from `lomenanalytics.com` and reports the visit there.

The script sets no cookies, stores nothing in the visitor's browser, and IP addresses are never stored. Whether you must ask for consent for analytics depends on the rules where you operate. This plugin doesn't connect to a consent banner.

If you use Joomla's page cache, clear it after you change the settings.

## Content-Security-Policy

Allow `https://lomenanalytics.com` in `script-src` and `connect-src`. If you use the nonce setting in Joomla's HTTP Headers plugin, the script gets the nonce and only `connect-src` is needed. Don't add an `integrity` hash: Lomen updates the script now and then, and browsers would then block it.

## Good to know

You need a Lomen account. Lomen is a hosted service and not open source. It's free during the public beta, and paid plans will follow.

## License

This extension is published under the GNU General Public License version 2 or later, with no added restrictions. See [LICENSE](LICENSE).

Lomen is not affiliated with or endorsed by the Joomla! Project or Open Source Matters.
