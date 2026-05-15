<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class SchoolHoliday extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'tanggal_mulai',
        'tanggal_selesai',
        'kategori',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_active' => 'boolean',
    ];

    private static ?Collection $activeHolidayCache = null;

    protected static function booted(): void
    {
        static::saved(function (): void {
            self::$activeHolidayCache = null;
        });

        static::deleted(function (): void {
            self::$activeHolidayCache = null;
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function coversDate(CarbonInterface $date): bool
    {
        $targetDate = $date->toDateString();
        $startDate = $this->tanggal_mulai?->toDateString();
        $endDate = ($this->tanggal_selesai ?? $this->tanggal_mulai)?->toDateString();

        if (! $startDate || ! $endDate) {
            return false;
        }

        return $targetDate >= $startDate && $targetDate <= $endDate;
    }

    public static function holidayOnDate(CarbonInterface|string $date): ?self
    {
        $targetDate = $date instanceof CarbonInterface
            ? Carbon::instance($date->toDateTime())
            : Carbon::parse($date, config('app.timezone'));

        return self::activeHolidayItems()->first(
            fn (self $holiday): bool => $holiday->coversDate($targetDate)
        );
    }

    public static function isHolidayDate(CarbonInterface|string $date): bool
    {
        return self::holidayOnDate($date) instanceof self;
    }

    private static function activeHolidayItems(): Collection
    {
        if (self::$activeHolidayCache instanceof Collection) {
            return self::$activeHolidayCache;
        }

        self::$activeHolidayCache = self::query()
            ->active()
            ->orderBy('tanggal_mulai')
            ->orderBy('tanggal_selesai')
            ->get();

        return self::$activeHolidayCache;
    }
}

