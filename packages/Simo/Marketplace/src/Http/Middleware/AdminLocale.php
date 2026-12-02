<?php

namespace Simo\Marketplace\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminLocale
{
    /**
     * Locales an admin may pick for their own admin panel.
     */
    public const LOCALES = ['ar', 'fr', 'en'];

    /**
     * Apply the logged-in admin's own language to this request.
     *
     * Registered on the `web` group by MarketplaceServiceProvider, after the
     * session middleware, so the admin is already authenticated when this
     * reads their `locale`. Requests outside the admin URL prefix are left
     * untouched, so the shop keeps its own locale handling. When the admin
     * has not picked one (or the locale column has not been migrated yet),
     * fall back to the channel default locale, then to the app locale.
     *
     * Setting the app locale here also drives `core()->getCurrentLocale()`
     * (it resolves from `app()->getLocale()`), so the admin layout renders
     * with the right `lang` and `dir` (RTL for Arabic).
     */
    public function handle(Request $request, Closure $next)
    {
        if (! $this->isAdminRequest($request)) {
            return $next($request);
        }

        $locale = $this->resolveLocale();

        if ($locale !== null) {
            app()->setLocale($locale);
        }

        return $next($request);
    }

    /**
     * Only admin URLs (the configured admin prefix) get a per-admin locale.
     */
    protected function isAdminRequest(Request $request): bool
    {
        $prefix = trim((string) config('app.admin_url', 'admin'), '/');

        return $request->is($prefix) || $request->is($prefix.'/*');
    }

    /**
     * Resolve the locale for the current request.
     */
    protected function resolveLocale(): ?string
    {
        try {
            $admin = auth()->guard('admin')->user();

            if ($admin && ! empty($admin->locale) && in_array($admin->locale, self::LOCALES, true)) {
                return $admin->locale;
            }
        } catch (\Throwable) {
        }

        try {
            $code = core()->getCurrentChannel()->default_locale->code ?? null;

            if ($code && in_array($code, self::LOCALES, true)) {
                return $code;
            }
        } catch (\Throwable) {
        }

        $fallback = config('app.locale');

        return in_array($fallback, self::LOCALES, true) ? $fallback : null;
    }
}
