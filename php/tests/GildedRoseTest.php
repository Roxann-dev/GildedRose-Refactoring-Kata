<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private const AGED_BRIE = 'Aged Brie';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    public function testANormalItemLosesOneQualityPointPerDay(): void
    {
        $items = [new Item('+5 Dexterity Vest', 10, 20)];

        $this->update($items);

        $this->assertSame(9, $items[0]->sellIn);
        $this->assertSame(19, $items[0]->quality);
    }

    public function testANormalItemLosesTwoQualityPointsPerDayAfterItsSellByDate(): void
    {
        $items = [new Item('Elixir of the Mongoose', 0, 10)];

        $this->update($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(8, $items[0]->quality);
    }

    public function testQualityIsNeverNegative(): void
    {
        $items = [new Item('foo', 5, 0)];

        $this->update($items);

        $this->assertSame(4, $items[0]->sellIn);
        $this->assertSame(0, $items[0]->quality);
    }

    public function testAgedBrieGainsOneQualityPointPerDay(): void
    {
        $items = [new Item(self::AGED_BRIE, 2, 0)];

        $this->update($items);

        $this->assertSame(1, $items[0]->sellIn);
        $this->assertSame(1, $items[0]->quality);
    }

    public function testAgedBrieGainsTwoQualityPointsPerDayAfterItsSellByDate(): void
    {
        $items = [new Item(self::AGED_BRIE, 0, 10)];

        $this->update($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(12, $items[0]->quality);
    }

    public function testAgedBrieAfterItsSellByDateIsCappedAtFifty(): void
    {
        $items = [new Item(self::AGED_BRIE, 0, 49)];

        $this->update($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(50, $items[0]->quality);
    }

    public function testQualityNeverExceedsFifty(): void
    {
        $items = [new Item(self::AGED_BRIE, 2, 49)];

        $this->update($items);

        $this->assertSame(1, $items[0]->sellIn);
        $this->assertSame(50, $items[0]->quality);
    }

    public function testSulfurasNeverChanges(): void
    {
        $items = [new Item(self::SULFURAS, 0, 80)];

        $this->update($items);

        $this->assertSame(0, $items[0]->sellIn);
        $this->assertSame(80, $items[0]->quality);
    }

    public function testABackstagePassGainsOneQualityPointMoreThanTenDaysBeforeTheConcert(): void
    {
        $items = [new Item(self::BACKSTAGE_PASSES, 11, 10)];

        $this->update($items);

        $this->assertSame(10, $items[0]->sellIn);
        $this->assertSame(11, $items[0]->quality);
    }

    public function testABackstagePassGainsTwoQualityPointsTenDaysBeforeTheConcert(): void
    {
        $items = [new Item(self::BACKSTAGE_PASSES, 10, 10)];

        $this->update($items);

        $this->assertSame(9, $items[0]->sellIn);
        $this->assertSame(12, $items[0]->quality);
    }

    public function testABackstagePassGainsThreeQualityPointsFiveDaysBeforeTheConcert(): void
    {
        $items = [new Item(self::BACKSTAGE_PASSES, 5, 10)];

        $this->update($items);

        $this->assertSame(4, $items[0]->sellIn);
        $this->assertSame(13, $items[0]->quality);
    }

    public function testABackstagePassDropsToZeroQualityAfterTheConcert(): void
    {
        $items = [new Item(self::BACKSTAGE_PASSES, 0, 10)];

        $this->update($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(0, $items[0]->quality);
    }

    public function testABackstagePassOnTheLastDayBeforeTheConcertStillGainsThreeQualityPoints(): void
    {
        $items = [new Item(self::BACKSTAGE_PASSES, 1, 10)];

        $this->update($items);

        $this->assertSame(0, $items[0]->sellIn);
        $this->assertSame(13, $items[0]->quality);
    }

    public function testABackstagePassAlreadyPastTheConcertKeepsZeroQuality(): void
    {
        $items = [new Item(self::BACKSTAGE_PASSES, -1, 10)];

        $this->update($items);

        $this->assertSame(-2, $items[0]->sellIn);
        $this->assertSame(0, $items[0]->quality);
    }

    public function testAConjuredItemLosesTwoQualityPointsPerDay(): void
    {
        $items = [new Item('Conjured Mana Cake', 3, 6)];

        $this->update($items);

        $this->assertSame(2, $items[0]->sellIn);
        $this->assertSame(4, $items[0]->quality);
    }

    public function testAgedBrieAtMaxQualityStaysAtFifty(): void
    {
        $items = [new Item(self::AGED_BRIE, 2, 50)];

        $this->update($items);

        $this->assertSame(1, $items[0]->sellIn);
        $this->assertSame(50, $items[0]->quality);
    }

    public function testAgedBrieAtMaxQualityStaysAtFiftyAfterItsSellByDate(): void
    {
        $items = [new Item(self::AGED_BRIE, 0, 50)];

        $this->update($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(50, $items[0]->quality);
    }

    public function testABackstagePassQualityIsCappedAtFiftyFiveDaysBeforeTheConcert(): void
    {
        $items = [new Item(self::BACKSTAGE_PASSES, 5, 49)];

        $this->update($items);

        $this->assertSame(4, $items[0]->sellIn);
        $this->assertSame(50, $items[0]->quality);
    }

    public function testABackstagePassGainsTwoQualityPointsSixDaysBeforeTheConcert(): void
    {
        $items = [new Item(self::BACKSTAGE_PASSES, 6, 10)];

        $this->update($items);

        $this->assertSame(5, $items[0]->sellIn);
        $this->assertSame(12, $items[0]->quality);
    }

    public function testAnExpiredItemWithZeroQualityStaysAtZero(): void
    {
        $items = [new Item('foo', 0, 0)];

        $this->update($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(0, $items[0]->quality);
    }

    public function testANormalItemNeverGoesBelowZeroAfterItsSellByDate(): void
    {
        $items = [new Item('foo', 0, 1)];

        $this->update($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(0, $items[0]->quality);
    }

    public function testSulfurasWithAPastSellByDateNeverChanges(): void
    {
        $items = [new Item(self::SULFURAS, -1, 80)];

        $this->update($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(80, $items[0]->quality);
    }

    public function testAConjuredItemLosesFourQualityPointsAfterItsSellByDate(): void
    {
        $items = [new Item('Conjured Mana Cake', 0, 10)];

        $this->update($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(6, $items[0]->quality);
    }

    public function testAConjuredItemQualityNeverGoesBelowZero(): void
    {
        $items = [new Item('Conjured Mana Cake', 5, 1)];

        $this->update($items);

        $this->assertSame(4, $items[0]->sellIn);
        $this->assertSame(0, $items[0]->quality);
    }

    public function testAnExpiredConjuredItemQualityNeverGoesBelowZero(): void
    {
        $items = [new Item('Conjured Mana Cake', 0, 3)];

        $this->update($items);

        $this->assertSame(-1, $items[0]->sellIn);
        $this->assertSame(0, $items[0]->quality);
    }

    public function testAConjuredItemWithNegativeQualityIsLeftUnchanged(): void
    {
        $items = [new Item('Conjured Mana Cake', 5, -1)];

        $this->update($items);

        $this->assertSame(4, $items[0]->sellIn);
        $this->assertSame(-1, $items[0]->quality);
    }

    public function testANormalItemAtMaxQualityLosesOneQualityPoint(): void
    {
        $items = [new Item('Elixir of the Mongoose', 5, 50)];

        $this->update($items);

        $this->assertSame(4, $items[0]->sellIn);
        $this->assertSame(49, $items[0]->quality);
    }

    public function testEveryItemInTheInventoryIsUpdated(): void
    {
        $items = [
            new Item('+5 Dexterity Vest', 10, 20),
            new Item(self::AGED_BRIE, 2, 0),
            new Item(self::SULFURAS, 0, 80),
        ];

        $this->update($items);

        $this->assertSame(9, $items[0]->sellIn);
        $this->assertSame(19, $items[0]->quality);
        $this->assertSame(1, $items[1]->sellIn);
        $this->assertSame(1, $items[1]->quality);
        $this->assertSame(0, $items[2]->sellIn);
        $this->assertSame(80, $items[2]->quality);
    }

    public function testAgedBrieAboveMaxQualityIsLeftUnchanged(): void
    {
        $items = [new Item(self::AGED_BRIE, 2, 51)];

        $this->update($items);

        $this->assertSame(1, $items[0]->sellIn);
        $this->assertSame(51, $items[0]->quality);
    }

    public function testABackstagePassAboveMaxQualityIsLeftUnchanged(): void
    {
        $items = [new Item(self::BACKSTAGE_PASSES, 5, 51)];

        $this->update($items);

        $this->assertSame(4, $items[0]->sellIn);
        $this->assertSame(51, $items[0]->quality);
    }

    public function testANormalItemWithNegativeQualityIsLeftUnchanged(): void
    {
        $items = [new Item('foo', 5, -1)];

        $this->update($items);

        $this->assertSame(4, $items[0]->sellIn);
        $this->assertSame(-1, $items[0]->quality);
    }

    /**
     * @param Item[] $items
     */
    private function update(array $items): void
    {
        (new GildedRose($items))->updateQuality();
    }
}
