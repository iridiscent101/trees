<?php

namespace App\Support;

class PublicSiteUrl
{
    /**
     * Resolve the canonical public root address, without a trailing slash.
     *
     * Falls back to the application URL when no public site URL is configured.
     */
    public static function root(): string
    {
        return rtrim(config('app.public_url') ?: config('app.url'), '/');
    }

    /**
     * Build the public profile address for a tree code.
     */
    public static function treeProfile(string $treeCode): string
    {
        return self::root().route('trees.show', $treeCode, false);
    }
}
