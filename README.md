# Custom Post Type Press

A WordPress plugin that registers a custom post type for managing press releases.

## Features

- Public post type with archive support
- Block editor (Gutenberg) support via REST API
- Featured image, excerpt, and full editor support
- Custom admin labels and update messages
- Translation ready (German included)

## Post Type Details

| Property | Value |
| --- | --- |
| Post type slug | `press` |
| URL rewrite slug | `press-release` |
| Archive | Enabled |
| Menu icon | `dashicons-media-text` |

## Supports

- Title
- Editor
- Excerpt
- Post thumbnail

## Requirements

- WordPress 5.0+
- PHP 8.0+

## Installation

### Composer

```bash
composer require ralfhortt/custom-post-type-press
```

### Manual

1. Download or clone this repository into `wp-content/plugins/Custom-Post-Type-Press`
2. Run `composer install --no-dev` in the plugin directory
3. Activate the plugin in the WordPress admin

## Development

```bash
composer install
```

The plugin uses [ralfhortt/wp-plugin](https://github.com/Horttcore/wp-plugin) for bootstrapping and [ralfhortt/wp-custom-post-type](https://github.com/Horttcore/wp-custom-post-type) for post type registration.

## Language Support

- English (default)
- German (`de_DE`)

Translation files are located in the `languages/` directory.

## Hooks

This plugin does not expose custom hooks. Post type behavior can be extended using standard WordPress filters such as `register_post_type_args`.

## Changelog

### 1.0.0

- Initial release

## License

MIT

## Author

[Ralf Hortt](https://ralfhortt.dev)
