<?php

namespace InEngine\TableUI\Contracts;

/** Keeps how many rows the viewer wants on a page. Bind your own to keep it with the account. */
interface RemembersPageSize
{
    /** Null when the viewer never chose. */
    public function get(): ?int;

    public function put(int $rows): void;
}
