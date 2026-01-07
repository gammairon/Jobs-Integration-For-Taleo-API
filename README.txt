=== Jobs Integration For Taleo API ===
Contributors: @gammairon
Tags: recruiting, jobs from taleo api, careers, hiring
Requires at least: 6.8
Tested up to: 6.8
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Integrate Taleo Business Edition jobs with your WordPress site via REST API. Includes Gutenberg block with filters and sorting.

== Description ==

**Jobs Integration For Taleo API** allows you to display open requisitions from **Taleo Business Edition REST API** directly on your WordPress site.

The plugin connects to the **Requisition & Template Administration API**, fetching open jobs (where `status=Open`) and providing multiple integration options:

* **Gutenberg block** to showcase vacancies with filters and sorting
* **Shortcode** for embedding jobs into any page or template
* **Dynamic job detail page** with full description and **Apply Now** button

### Main features:
* Fetch requisitions from Taleo Business Edition REST API
* Display jobs on your site with a Gutenberg block or shortcode
* Filtering by category, location, and keywords
* Sorting by job title or other fields
* Load more functionality or full list mode
* **Single job detail page** with full description and apply link
* Fully responsive design

Perfect for companies using **Taleo Business Edition** who want to embed careers pages directly in their WordPress website.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/gammairon-jobs-for-taleo/` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to **Settings → Jobs Integration From API** and enter your **Taleo API credentials** (Host URL, Username, Password).
4. Add the Gutenberg block **Taleo List Of Jobs** or use the shortcode `[taleo_jobs]`.
5. Each job automatically has a **dedicated dynamic page** accessible via permalink.

== Frequently Asked Questions ==

= Do I need a Taleo account? =
Yes. You need access to the **Taleo Business Edition REST API** and proper credentials from your company’s HR administrator.

= Does it support requisition templates? =
By default, the plugin loads only **open jobs** (`status=Open`).

= Can I customize the job display? =
Yes. The plugin provides PHP templates you can override in your theme.

Copy one of the following files into your theme to customize the single job view:

* `/page-templates/gtaleo-job-template.php`
* `/gtaleo-job-template.php` (in the theme root)

Inside the template, job data is available in the variable `$args['job']`.
For example:

```php
<h1><?php echo esc_html( $args['job']->title ); ?></h1>
<p><?php echo wp_kses_post( $args['job']->description ); ?></p>
<a href="<?php echo esc_url( $args['job']->applyLink ); ?>" class="btn-apply">Apply Now</a>

= Where can I see a single job page? =
When a visitor clicks on a job, the plugin generates a **dynamic single job page** that shows the full job description and an **Apply Now** button.

== Screenshots ==

1. Gutenberg block in the editor with filter options
2. Job listing frontend view with filters
3. Single job detail page with description and apply button

== Changelog ==

= 1.0.0 =
* Initial release
* Integration with Taleo Requisition API
* Gutenberg block with filters, sorting, and load more
* Shortcode `[taleo_jobs]`
* Dynamic single job detail pages with Apply button

== Upgrade Notice ==

= 1.0.0 =
First stable release. Includes Gutenberg block, shortcode, and single job detail pages.

== A brief Markdown Example ==

Connects directly to Taleo Business Edition REST API

Provides Gutenberg block & shortcode

Generates dynamic job detail pages with description and Apply button

= Shortcode =

The plugin also provides a shortcode:

```php
[taleo_jobs title="" description="" ]
