# Inline SVG Icons for Laravel Blade


<a href="https://github.com/orchidsoftware/blade-icons/actions"><img src="https://github.com/orchidsoftware/blade-icons/workflows/Tests/badge.svg"></a>
<a href="https://github.com/orchidsoftware/blade-icons/actions/workflows/coverage.yml"><img src="https://raw.githubusercontent.com/orchidsoftware/blade-icons/master/.github/badges/coverage.svg" alt="Coverage"></a>
<a href="https://packagist.org/packages/orchid/blade-icons"><img alt="Packagist" src="https://img.shields.io/packagist/dt/orchid/blade-icons.svg"></a>
<a href="https://packagist.org/packages/orchid/blade-icons"><img alt="Packagist Version" src="https://img.shields.io/packagist/v/orchid/blade-icons.svg"></a>


This package for the Laravel framework allows you to use Blade components to insert inline SVG images.

## Installation

This version requires Laravel 12 or 13.

To install this package, run the following command in your command line:

```php
$ composer require orchid/blade-icons
```

## Basic Usage

To register a directory with your files in the service provider, use the following code:

```php
namespace App\Providers;

use Orchid\Icons\IconFinder;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(IconFinder $iconFinder) : void
    {
        $iconFinder->registerIconDirectory('fa', storage_path('app/fontawesome'));
    }
}
```

When calling the directory method with the first argument, we pass the prefix to call our icons and the second argument is the directory where they are located.

After that, we can call the component in our blade templates:

```blade
<x-orchid-icon path="fa.home" />
```

If you use one or two sets of icons that do not repeat, then it is not necessary to specify a prefix in the component:

```blade
<x-orchid-icon path="home" />
```

You can also list some attributes that should be applied to your icon:

```blade
<x-orchid-icon 
    path="home" 
    class="icon-big" 
    width="2em" 
    height="2em" />
```

Static call from a PHP class:

```php
IconComponent::make(
    path: 'fa.home',
    id: 101,
    class: 'red',
);
```

### Missing or Invalid Icons

If an icon file cannot be found, or the file does not contain a valid opening `<svg>` tag, the component renders nothing:

```blade
<x-orchid-icon path="fa.missing" />
```

Only the opening `<svg>` tag is parsed when applying attributes. The rest of the markup, including the closing tag, is rendered as-is and is not validated. Attributes with invalid names are ignored.

Attribute values are escaped once, including attributes bound in Blade. Entities already present in a PHP value are preserved as literal text: passing `a&amp;b` renders `a&amp;amp;b`.

### Icon Caching

Each icon file is read from disk once and cached in memory by `IconFinder`. Both found and missing icons are cached. Registering a new icon directory clears the cache. When running under Laravel Octane, the cache is cleared automatically after every operation through the `OperationTerminated` event, so icon files may change on disk without restarting workers.

You may clear the cache manually in any long-running process:

```php
app(IconFinder::class)->clearCache();
```

### Default Sizes

If you are using icons from the same set, it makes sense to specify a default size value:

```php
namespace App\Providers;

use Orchid\Icons\IconFinder;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(IconFinder $iconFinder): void
    {
        $iconFinder
            ->registerIconDirectory('fa', storage_path('app/fontawesome'))
            ->setSize('54px', '54px');
    }
}
```

If you use different sets, for example, in the public part of the application and in the admin panel, then you can dynamically change the value in the middleware:

```php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Orchid\Icons\IconFinder;

class ExampleMiddleware
{
    public function __construct(
        private IconFinder $iconFinder
    ) {}

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $this->iconFinder->setSize('54px', '54px');

        return $next($request);
    }
}
```

## Upgrading from 4.x

Version 5 requires Laravel 12 or 13. Laravel 10 and 11 are no longer supported, and the `ext-dom` extension is no longer required.

```bash
composer update orchid/blade-icons
```

Review the following behavior changes before upgrading:

- Invalid icon files now render nothing instead of raising an error. Only the opening `<svg>` tag is parsed when attributes are applied; the rest of the markup is rendered as-is. See [Missing or Invalid Icons](#missing-or-invalid-icons).
- Attribute values are escaped once, including attributes bound in Blade. See [Missing or Invalid Icons](#missing-or-invalid-icons) for the escaping rules.
- Icon files are cached in memory for the lifetime of the process. Call `IconFinder::clearCache()` when icon files change in long-running processes; Octane clears the cache automatically after each operation. See [Icon Caching](#icon-caching).
- `IconComponent::render()` now returns the component as an `Htmlable` instead of a closure. Use `IconComponent::make()` when rendering icons from PHP.
