<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
    private const MAX_QUALITY = 50;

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
        if ($this->isAgedBrie($item)) {
            $this->updateAgedBrie($item);
        } elseif ($this->isBackstagePass($item)) {
            $this->updateBackstagePass($item);
        } elseif ($this->isSulfuras($item)) {
            $this->updateSulfuras($item);
        } else {
            $this->updateNormalItem($item);
        }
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

    private function updateNormalItem(Item $item): void
    {
        if ($item->quality > 0) {
            $item->quality = $item->quality - 1;
        }
        $item->sellIn = $item->sellIn - 1;
        if ($item->sellIn < 0 && $item->quality > 0) {
            $item->quality = $item->quality - 1;
        }
    }

    private function updateAgedBrie(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
        $item->sellIn = $item->sellIn - 1;
        if ($item->sellIn < 0 && $item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
    }

    private function updateBackstagePass(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
        if ($item->sellIn < 11 && $item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
        if ($item->sellIn < 6 && $item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
        $item->sellIn = $item->sellIn - 1;
        if ($item->sellIn < 0) {
            $item->quality = 0;
        }
    }

    private function updateSulfuras(Item $item): void
    {
        // Objet légendaire : ni sa qualité ni sa date de vente ne changent.
    }
}
