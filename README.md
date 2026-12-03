# Alt Blog Kit

A designed, accessible blog for Statamic 6, built to be handed to a client who runs it day to day.

The kit's templates, styles, blueprints and content are copied into your site when you install it, and from then on they are yours. Its logic (the feed, structured data, related posts, the table of contents, social images and the control panel guide) lives in the companion addon `alt-design/alt-blog`, which updates with `composer update` like any other addon.

## Requirements

* Statamic 6
* Laravel 12 or 13
* PHP 8.3 or later
* Node 20 or later, to build the front end

## Installing

With the [Statamic CLI](https://github.com/statamic/cli) (`composer global require statamic/cli`):

```bash
statamic new my-blog alt-design/alt-blog-kit
```

Or, in an existing Statamic 6 site:

```bash
php please starter-kit:install alt-design/alt-blog-kit
```

Until the kit is listed on the Statamic Marketplace, the installer asks whether to install an unlisted starter kit. Answer yes.

Then build the front end:

```bash
npm install
npm run build
```

When the install finishes it prints the setup steps for the options you chose. Every site needs Laravel's scheduler running on the server (the `schedule:run` cron job), because that is what publishes scheduled posts and clears the static cache when they go live.

## What gets installed

Always:

| Addon | What it does |
| -- | -- |
| Alt Blog (`alt-design/alt-blog`) | The kit's own logic. |
| Alt SEO | Meta and social tags. |
| Alt Sitemap | The XML sitemap. |
| Alt Redirect | Redirects, so renamed posts keep working. |
| Alt Cookies | Cookie consent, so analytics wait for the visitor's choice. |

You are asked about each of these:

| Option | What it does |
| -- | -- |
| Demo content | A sample publication with posts, authors, categories and tags. Leave it out for a clean site; the Home, Blog, Privacy and Accessibility statement pages are installed either way. |
| Alt Akismet | Checks form submissions for spam. Needs an Akismet API key. |
| RiffRaff | Holds spam form submissions for review. Needs a RiffRaff account. |
| Alt Inbound | Blocks or allows visitors by IP address. |
| Alt Admin Bar | A front end toolbar for signed-in super users. |
| Alt Google 2FA | Two-factor sign in to the control panel. |
| Alt Password Protect | A password on individual pages. |
| Alt Live Editor | Editing content by clicking it in Live Preview. |

## Updating

Run `composer update` to pick up fixes to the companion addon and the other Alt addons.

Template and style changes cannot reach a site that already has the kit, because those files were copied in and may have been changed since. Each release in [CHANGELOG.md](CHANGELOG.md) lists its template changes file by file, so you can apply the ones you want by hand.

Fixes go into the latest release, for the Statamic versions it supports. When the kit moves to a new Statamic major version, the previous release stays available but stops getting fixes.

## Security

Please report security issues privately, as [SECURITY.md](SECURITY.md) describes, rather than opening an issue.

## Licence

The kit is open source under the [MIT licence](LICENSE).
