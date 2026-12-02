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
    private const CONJURED = 'Conjured';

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
        if ($this->isConjured($item)) {
            return $this->nextConjuredQuality($item->quality, $newSellIn);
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

    private function isConjured(Item $item): bool
    {
        return str_starts_with($item->name, self::CONJURED);
    }

    private function nextConjuredQuality(int $quality, int $newSellIn): int
    {
        return $this->decreaseQuality($quality, $newSellIn < 0 ? 4 : 2);
    }

    private function nextNormalQuality(int $quality, int $newSellIn): int
    {
        return $this->decreaseQuality($quality, $newSellIn < 0 ? 2 : 1);
    }

    private function nextAgedBrieQuality(int $quality, int $newSellIn): int
    {
        return $this->increaseQuality($quality, $newSellIn < 0 ? 2 : 1);
    }

    private function nextBackstagePassQuality(int $quality, int $sellIn, int $newSellIn): int
    {
        $gained = 1;
        if ($sellIn <= self::BACKSTAGE_DOUBLE_QUALITY_DAYS) {
            $gained = $gained + 1;
        }
        if ($sellIn <= self::BACKSTAGE_TRIPLE_QUALITY_DAYS) {
            $gained = $gained + 1;
        }
        return $newSellIn < 0 ? 0 : $this->increaseQuality($quality, $gained);
    }

    private function increaseQuality(int $quality, int $points): int
    {
        if ($quality >= self::MAX_QUALITY) {
            return $quality;
        }
        return min(self::MAX_QUALITY, $quality + $points);
    }

    private function decreaseQuality(int $quality, int $points): int
    {
        if ($quality <= 0) {
            return $quality;
        }
        return max(0, $quality - $points);
    }
}
