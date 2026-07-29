# Shrikant Short Links

A lightweight, self-hosted, and high-performance redirect and short link manager for WordPress. Create branded custom URLs, track click analytics, set up password protections, configure A/B testing splits, and bulk generate short URLs.

## Features

- **Branded Short URLs**: Generate custom short URLs using unique random hash slugs or custom titles.
- **Redirection Rules**: Supports standard `301` (Permanent) and `302` (Temporary) redirects.
- **Detailed Analytics**: Track real-time visitor counts, geolocation (countries), referrers, device/platforms, browser types, and operating systems.
- **Advanced Options**:
  - **A/B Split Redirection**: Split incoming traffic between multiple target links based on percentages.
  - **Password Protection**: Secure short links with passwords using a native secure lock-screen template.
  - **Expiry Limits**: Set expiration dates or max click limits on active redirects.
  - **UTM Campaign Builder**: Automatically append UTM parameters (Source, Medium, Campaign, Term, Content) to target links.
- **Bulk Generator**: Batch generate short URLs for any public WordPress post type (Posts, Pages, etc.) in seconds.
- **Direct CSV Export**: Export redirect analytics and click stream logs in CSV format within specific date ranges.

## Installation

1. Upload the `shrikant-short-links` directory to the `/wp-content/plugins/` directory of your WordPress site.
2. Activate the plugin through the 'Plugins' menu in WordPress Admin.
3. Access 'Short Links' in your WordPress admin dashboard to start creating links.

Upon activation, the plugin automatically creates the necessary custom database tables (`wp_shrikant_short_links` and `wp_shrikant_redirect_logs`) to store short URL maps and click-stream analytics. An admin submenu named **Short Links** is added to your dashboard sidebar, where you can instantly create links, view real-time logs, configure target URL rules, split redirections, or use the bulk generator.

## Screenshots

1. **Dashboard Overview**: Showing the list of created short links.
2. **Short Link Creator**: Creating or editing a short link with advanced redirection rules, UTM campaign builder, split testing, and password protection settings.
3. **Analytics Dashboard**: Showing real-time click timelines, geographical locations, referrers, browsers, and devices breakdown.
4. **Redirect Logs**: Showing detailed click-stream events with IP address, browser, OS, and timestamp.
5. **Bulk Generator**: Quickly create short links for custom post types in batches.
6. **CSV Data Export**: Export data logs with date-range filters.
7. **Password Page**: Secure screen users see when visiting a locked link.
8. **Settings Panel**: Configure IP anonymization (GDPR) and logs pruning period settings.

## External API & Privacy Disclosure

This plugin queries the public geographical lookup service **ip-api.com** (`http://ip-api.com/json/`) to map visitor IP addresses to countries for redirect logs and dashboard charts. 
- No personal data is stored externally.
- [ip-api.com Terms and Privacy Policy](https://ip-api.com/docs/legal)

## License

This project is licensed under the GPL v2 or later.
