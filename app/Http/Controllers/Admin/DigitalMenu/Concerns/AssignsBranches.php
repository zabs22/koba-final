<?php

namespace App\Http\Controllers\Admin\DigitalMenu\Concerns;

use App\Support\DigitalMenu\MenuBranches;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The "Branches" checkboxes on the item and category forms (partials/branch-checkboxes). */
trait AssignsBranches
{
    /** The ticked branch keys, or null when the form had no branch checkboxes. */
    protected function requestedBranches(Request $request): ?array
    {
        if (! $request->has('branches_sent')) {
            return null;
        }

        $keys = app(MenuBranches::class)->keys();
        $data = $request->validate([
            'branches' => ['nullable', 'array'],
            'branches.*' => ['string', Rule::in($keys)],
        ]);

        return array_values(array_unique($data['branches'] ?? []));
    }
}
