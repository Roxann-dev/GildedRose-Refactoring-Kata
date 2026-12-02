<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
    private const MAX_QUALITY = 50;
    private const BACKSTAGE_DOUBLE_QUALITY_DAYS = 10;
    private const BACKSTAGE_TRIPLE_QUALITY_DAYS = 5;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        if ($this->isSulfuras($item)) {
            return;
        }

        $newSellIn = $item->sellIn - 1;
        $newQuality = $this->nextQuality($item, $newSellIn);
        $item->sellIn = $newSellIn;
        $item->quality = $newQuality;
    }

    private function nextQuality(Item $item, int $newSellIn): int
    {
        if ($this->isAgedBrie($item)) {
            return $this->nextAgedBrieQuality($item->quality, $newSellIn);
        }
        if ($this->isBackstagePass($item)) {
            return $this->nextBackstagePassQuality($item->quality, $item->sellIn, $newSellIn);
        }
        return $this->nextNormalQuality($item->quality, $newSellIn);
    }

    private function isAgedBrie(Item $item): bool
    {
        return $item->name === self::AGED_BRIE;
    }

    private function isBackstagePass(Item $item): bool
    {
        return $item->name === self::BACKSTAGE_PASSES;
    }

    private function isSulfuras(Item $item): bool
    {
        return $item->name === self::SULFURAS;
    }

    private function nextNormalQuality(int $quality, int $newSellIn): int
    {
        $next = $quality;
        if ($next > 0) {
            $next = $next - 1;
        }
        if ($newSellIn < 0 && $next > 0) {
            $next = $next - 1;
        }
        return $next;
    }

    private function nextAgedBrieQuality(int $quality, int $newSellIn): int
    {
        $next = $quality;
        if ($next < self::MAX_QUALITY) {
            $next = $next + 1;
        }
        if ($newSellIn < 0 && $next < self::MAX_QUALITY) {
            $next = $next + 1;
        }
        return $next;
    }

    private function nextBackstagePassQuality(int $quality, int $sellIn, int $newSellIn): int
    {
        $next = $quality;
        if ($next < self::MAX_QUALITY) {
            $next = $next + 1;
        }
        if ($sellIn <= self::BACKSTAGE_DOUBLE_QUALITY_DAYS && $next < self::MAX_QUALITY) {
            $next = $next + 1;
        }
        if ($sellIn <= self::BACKSTAGE_TRIPLE_QUALITY_DAYS && $next < self::MAX_QUALITY) {
            $next = $next + 1;
        }
        return $newSellIn < 0 ? 0 : $next;
    }
}
