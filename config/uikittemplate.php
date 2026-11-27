<?php

return [
    'headerServices' => [
        \IlBronza\CRUD\ResourceFilters\ResourceFilters::class,
    ],
	// 'theme' => env('APP_UIKITTHEME', 'own'),

	'version' => '1.0.1',

	'logo' => env('APP_LOGO'),

	'palette' => [
		'economici' => [
			'gruppo' => '#bfdbfe',
			'titolo' => '#dbeafe',
			'cella' => '#eff6ff',
		],
	],

	// Locale codes available for selection; must match the translation directories.
	// Default and fallback languages use Laravel's app.locale and app.fallback_locale.
	'availableLanguages' => ['it', 'en'],

	'head' => [
		// Null preserves the legacy favicon.path setting, falling back to /favicon.png.
		// Icons accept a path string or ['path' => ..., 'type' => ..., 'sizes' => ...].
		'favicon' => null,
		'touchIcon' => null,
		'themeColor' => null,
		// Public brand name used for Open Graph site_name and Organization JSON-LD.
		'siteName' => null,
		// Optional Organization JSON-LD extras; name/url come from siteName and the public home URL.
		'organization' => [
			'logo' => null,
			'sameAs' => [],
		],
		// Null uses the current absolute URL without query parameters.
		'canonical' => null,
		// Null prefixes the canonical path with each available language; [] disables links.
		'hrefLinks' => null,
		// Locale used for automatic hreflang="x-default"; null falls back to app.base_locale then app.locale.
		'xDefaultLocale' => null,
	],

	// Browser indicators for pages without CRUD priority.
	'concurrentUriAppearance' => [
		'enabled' => true,
		// Null generates a yellow warning PNG in the browser; accepts the same icon format as head.favicon.
		'warningFavicon' => null,
		'warningThemeColor' => '#facc15',
	],

	// Restrict web requests to administrators and superadmins during maintenance.
	'onlyAdmin' => env('APP_UIKIT_ONLY_ADMIN', false),

	// Authentication paths or route names which must remain reachable.
	'onlyAdminExcept' => [
		'login',
		'login.store',
		'logout',
		'login/ldap',
		'two-factor-challenge',
		'two-factor.login',
		'two-factor.login.store',
		'auth/redirect',
		'auth/callback',
	],

	// Controls the footer event log used by CRUD broadcast updates.
	// When disabled, the component and its browser listeners are not rendered.
	'show_broadcast_updates' => env('APP_UIKIT_SHOW_BROADCAST_UPDATES', true),

//	'theme' => env('APP_UIKITTHEME', 'yoosomething'),
//  'theme' => env('APP_UIKITTHEME', 'flow'),
//	'theme' => env('APP_UIKITTHEME', 'designescapes'),
//	'theme' => env('APP_UIKITTHEME', 'makai'),
//	'theme' => env('APP_UIKITTHEME', 'vision'),
//	'theme' => env('APP_UIKITTHEME', 'vibe'),
	'theme' => env('APP_UIKITTHEME', 'max'),

	'pdf' => [
		'theme' => env('APP_UIKITTHEME', 'yoosomething')
	]

];
