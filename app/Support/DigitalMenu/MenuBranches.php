<?php

namespace App\Support\DigitalMenu;

use App\Services\Demo\DemoDataService;
use Illuminate\Support\Collection;

/**
 * The QR menu's view of the existing branches. Branches are managed in
 * Admin → Branches (DemoDataService), never here: this only reads them.
 *
 * "Listed" branches are the ones guests can pick: open or paused. A paused branch
 * takes no pre-orders but still serves guests in person, so its menu stays up.
 */
final class MenuBranches
{
    public const HIDDEN_STATUSES = ['closed'];

    public function __construct(private DemoDataService $data) {}

    /** Every branch, keyed by branch key. */
    public function all(): Collection
    {
        $now = $this->data->now();

        return collect($this->data->branches())->map(fn (array $b, string $key) => $this->present($b, $key, $now));
    }

    /** Branches shown to guests (not closed). */
    public function listed(): Collection
    {
        return $this->all()->reject(fn (array $b) => in_array($b['status'], self::HIDDEN_STATUSES, true));
    }

    public function find(?string $key): ?array
    {
        return $key === null ? null : $this->all()->get($key);
    }

    public function findListed(?string $key): ?array
    {
        return $key === null ? null : $this->listed()->get($key);
    }

    public function keys(): array
    {
        return $this->all()->keys()->all();
    }

    /** A branch photo from the site's image set: $pick is the width index (-1: the largest). */
    private static function photo(?string $image, int $pick): ?string
    {
        $widths = $image ? config("koba.images.$image")[2] ?? null : null;
        if (! $widths) {
            return null;
        }
        $width = $pick < 0 ? end($widths) : ($widths[$pick] ?? end($widths));

        return asset("images/koba/$image-$width.webp");
    }

    private function present(array $b, string $key, $now): array
    {
        $hours = $b['hours'][$now->isWeekend() ? 'weekend' : 'weekday'] ?? null;

        return [
            'key' => $key,
            'name' => $b['name'],
            'short' => $b['short'] ?? $b['name'],
            'area' => $b['area'] ?? null,
            'phone' => $b['phone'] ?? null,
            'maps' => $b['maps'] ?? null,
            'mood' => $b['mood'] ?? null,
            // [lat, lng] for "nearest to you" on the picker (the same coordinates the café locator uses).
            'coords' => $b['coords'] ?? null,
            'status' => $b['status'] ?? 'open',
            'image' => self::photo($b['image'] ?? null, 1),
            'photo' => self::photo($b['image'] ?? null, -1),
            'today' => $hours ? sprintf('%02d:00 – %02d:00', $hours[0], $hours[1]) : null,
            'url' => route('qr-menu.branch', $key),
        ];
    }
}
