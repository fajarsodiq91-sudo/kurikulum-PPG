<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Resolves whether a member list renders as the 3D carousel (default), a card grid, or the table. An explicit
 * `?view=` choice is remembered in the session per list, so returning to the page keeps it.
 */
class ListView
{
    /**
     * @var list<string>
     */
    private const VIEWS = ['carousel', 'grid', 'table'];

    public static function resolve(Request $request, string $list): string
    {
        $key = "list_view.{$list}";
        $requested = $request->query('view');

        if (is_string($requested) && in_array($requested, self::VIEWS, true)) {
            $request->session()->put($key, $requested);

            return $requested;
        }

        $remembered = $request->session()->get($key);

        return in_array($remembered, self::VIEWS, true) ? $remembered : 'carousel';
    }
}
