<?php

namespace App\Http\Controllers\Admin\DigitalMenu;

use App\Http\Controllers\Controller;
use App\Models\RestaurantSetting;
use App\Support\DigitalMenu\MenuBranches;
use App\Support\DigitalMenu\MenuQrCode;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * QR digital menu codes. Each holds a permanent address only, never menu content,
 * so none needs reprinting when items, prices or categories change:
 *   - the general code opens the location picker (/qr-menu),
 *   - a branch code opens that branch's menu directly (/qr-menu/branch/{key}).
 * Download and print take ?branch={key}; without it they give the general code.
 */
class QrCodeController extends Controller
{
    public function __construct(private MenuBranches $branches) {}

    public function show(): View
    {
        $url = MenuQrCode::url();

        return view('admin.digital-menu.qr', [
            'url' => $url,
            'svg' => MenuQrCode::svg($url),
            'isLocal' => MenuQrCode::isLocal($url),
            'settings' => RestaurantSetting::current(),
            'filename' => $this->filename(),
            'branches' => $this->branches->all()->map(fn (array $b) => [
                ...$b,
                'svg' => MenuQrCode::svg($b['url']),
                'filename' => $this->filename($b),
            ]),
        ]);
    }

    public function svg(Request $request): Response
    {
        $branch = $this->branch($request);

        return response(MenuQrCode::svgDocument($branch['url'] ?? null), 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="'.$this->filename($branch).'.svg"',
        ]);
    }

    /** A table card to print: logo, name, "Scan to view our menu" and the code. */
    public function print(Request $request): View
    {
        $branch = $this->branch($request);
        $url = $branch['url'] ?? MenuQrCode::url();

        return view('admin.digital-menu.qr-print', [
            'url' => $url,
            'svg' => MenuQrCode::svg($url),
            'settings' => RestaurantSetting::current(),
            'branch' => $branch,
        ]);
    }

    /** The branch named in ?branch=, or null for the general code. */
    private function branch(Request $request): ?array
    {
        $key = $request->query('branch');

        return $key === null ? null : ($this->branches->find((string) $key) ?? abort(404));
    }

    private function filename(?array $branch = null): string
    {
        $name = Str::slug(RestaurantSetting::current()->restaurant_name ?: 'menu');

        return $branch ? $name.'-'.Str::slug($branch['short']).'-menu-qr' : $name.'-menu-qr';
    }
}
