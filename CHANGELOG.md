# Changelog

All notable changes to the Alt Blog Kit are listed here. Versions follow [semantic versioning](https://semver.org).

The kit's templates, styles and blueprints are copied into a site once, so a new release does not change them in sites that already have the kit. Each release lists its template changes file by file under **Template changes**, with enough detail to make the same change by hand. Fixes to the kit's logic arrive through `composer update` in the companion addon, `alt-design/alt-blog`, and are listed in its own changelog.

## Unreleased

## v1.0.2 (3 December 2026)

### Changed

* The control panel dashboard uses the companion addon's widgets, so fixes to them now arrive through `composer update`. The welcome panel also gains a link to the editor's guide.

### Template changes

Sites built from v1.0.0 or v1.0.1 keep the old widgets until they make these changes. Both need `alt-design/alt-blog` 1.0.0 or later, which the kit already requires.

* `config/statamic/cp.php`: replace the four entries in `widgets` with:

  ```php
  'widgets' => [
      ['type' => 'blog_welcome', 'width' => 100],
      ['type' => 'blog_posts', 'status' => 'draft', 'width' => 50],
      ['type' => 'blog_posts', 'status' => 'scheduled', 'width' => 50],
      ['type' => 'blog_posts', 'status' => 'published', 'width' => 100],
  ],
  ```

* `resources/views/_cp/welcome.blade.php` and `resources/views/_cp/posts.blade.php`: delete both. Keep `resources/views/_cp/colour-theme-preview.blade.php`, which the colour theme setting still uses.

## v1.0.1 (3 December 2026)

### Added

* The MIT licence, now that the kit repository is public.
* Install instructions for the Statamic CLI in the README.

### Template changes

None.

## v1.0.0 (3 December 2026)

### Added

* The first release of the kit: templates, styles and theme tokens, blueprints and fieldsets, control panel preferences, and the base pages.
* Install options for demo content and the optional Alt addons, with setup steps printed after install.

### Template changes

None. This is the first release.
