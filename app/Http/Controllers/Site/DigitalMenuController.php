<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\RestaurantSetting;
use App\Support\DigitalMenu\BranchMenu;
use App\Support\DigitalMenu\MenuBranches;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * The QR digital menu: what guests see after scanning a code.
 *   /qr-menu                  general code: choose a branch
 *   /qr-menu/branch/{branch}  branch code: that branch's menu, directly
 * Public and display only: no cart, no ordering.
 */
class DigitalMenuController extends Controller
{
    public function __construct(private MenuBranches $branches) {}

    public function index(): View
    {
        return view('site.qr-menu-branches', [
            'settings' => RestaurantSetting::current(),
            'branches' => $this->branches->listed()->values(),
            'missing' => false,
        ]);
    }

    public function show(string $branch): View|Response
    {
        $info = $this->branches->findListed($branch);

        // Unknown or closed: the picker, so a guest holding an old code can still find a menu.
        if (! $info) {
            return response()->view('site.qr-menu-branches', [
                'settings' => RestaurantSetting::current(),
                'branches' => $this->branches->listed()->values(),
                'missing' => true,
            ], 404);
        }

        $categories = BranchMenu::categories($info['key']);

        return view('site.qr-menu', [
            'settings' => RestaurantSetting::current(),
            'branch' => $info,
            'hasOthers' => $this->branches->listed()->count() > 1,
            'categories' => $categories,
            'featured' => $categories->flatMap->items->filter->is_featured->values(),
        ]);
    }
}
