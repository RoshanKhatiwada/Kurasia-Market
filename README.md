# Kurasia Market — Japanese WordPress Theme

A Japanese-first craft market theme, redesigned from an earlier custom WordPress project. The visual design combines forest green, warm ivory and vermilion with original vector illustrations.

## Features
- Responsive homepage and mobile navigation
- Searchable exhibitor directory and category filtering
- Custom exhibitor post type, categories and featured images
- Customizer settings for event and booth information
- Application form with input validation, review step and optional private WordPress submissions
- Standalone portfolio preview (separate ZIP)

## Install
1. In WordPress, go to **Appearance → Themes → Add New → Upload Theme** and upload `kurasia-market-theme.zip`.
2. Activate Kurasia Market. The theme creates the Exhibitors and Apply pages if those slugs are not already used. Alternatively, create pages manually and assign **List of store openers** and **Application for Company** templates.
3. Use **Appearance → Customize → Craft Market / 開催情報** to change the archived event and booth details. Set the site language to Japanese if desired. The homepage is provided by `front-page.php`.
4. Add real exhibitors in **出店者 / Exhibitors**, assign a category, upload a featured image and publish. The directory shows published exhibitors, or labelled fictional examples if no exhibitors exist and sample display is enabled.

## Application workflow
Demo mode is enabled by default. The review screen does not send or retain inputs. The optional WordPress live form can be enabled in the Customizer; only administrators with `manage_options` can review private applications in **出店申込 / Applications**. Create and publish a separate exhibitor record manually after reviewing an application. A nonce, honeypot, basic repeat-email throttling, input validation and output escaping are included. No password, birth date, gender or home address is collected. No public uploads or vendor account/visitor registration system is included. Product images are added by an administrator to published exhibitor records. No email is sent.

This is a portfolio theme, not a production booking system. Review privacy, retention, accessibility, abuse prevention, and permissions before enabling live submissions. Historical event details are retained as an archive, and the vendor examples and default booth size/count are illustrative. Original Images directory was not supplied; replacement vector artwork is bundled. Original `custom_post` records are not migrated or deleted. Back up the previous theme and database, and audit/remove any legacy plaintext passwords securely before deploying.

## Author
Roshan Khatiwada · [GitHub](https://github.com/RoshanKhatiwada)
