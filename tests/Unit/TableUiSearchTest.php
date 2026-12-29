<?php

declare(strict_types=1);

use InEngine\TableUI\Support\TableUiSearch;

it('finds every word in any order, whatever the case and accents', function (string $query, bool $found): void {
    expect(TableUiSearch::matches($query, TableUiSearch::normalize("José  Müller\nStaff")))->toBe($found);
})->with([
    ['', true], ['   ', true], ['jose', true], ['JOSÉ', true], ['staff mull', true], ['müller', true],
    ['jose teacher', false], ['josef', false], ['😀', false],
]);

it('finds phone numbers however they are typed', function (string $query, bool $found): void {
    expect(TableUiSearch::matches($query, TableUiSearch::normalize('(312) 746-7247'), ['3127467247']))->toBe($found);
})->with([['312-746', true], ['312.746.7247', true], ['+1 312 746 7247', true], ['746 7247', true], ['312-999', false], ['(312)', true]]);
