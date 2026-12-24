<?php

namespace InEngine\TableUI\Support;

use InEngine\TableUI\Contracts\RemembersPageSize;

/** The default: remembered until the session ends. */
final class SessionPageSize implements RemembersPageSize
{
    private const string KEY = 'tableui.page_size';

    public function get(): ?int
    {
        $rows = session()->get(self::KEY);

        return is_int($rows) ? $rows : null;
    }

    public function put(int $rows): void
    {
        session()->put(self::KEY, $rows);
    }
}
