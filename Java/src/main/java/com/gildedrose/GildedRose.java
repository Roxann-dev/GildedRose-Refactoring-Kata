package com.gildedrose;

class GildedRose {
    private static final String AGED_BRIE = "Aged Brie";
    private static final String SULFURAS = "Sulfuras, Hand of Ragnaros";
    private static final String BACKSTAGE_PASSES = "Backstage passes to a TAFKAL80ETC concert";
    private static final String CONJURED = "Conjured";
    private static final int MAX_QUALITY = 50;
    private static final int BACKSTAGE_DOUBLE_QUALITY_DAYS = 10;
    private static final int BACKSTAGE_TRIPLE_QUALITY_DAYS = 5;

    Item[] items;

    public GildedRose(Item[] items) {
        this.items = items;
    }

    public void updateQuality() {
        for (Item item : items) {
            updateItem(item);
        }
    }

    private void updateItem(Item item) {
        if (isSulfuras(item)) {
            return;
        }
        int newSellIn = item.sellIn - 1;
        int newQuality = nextQuality(item, newSellIn);
        item.sellIn = newSellIn;
        item.quality = newQuality;
    }

    private int nextQuality(Item item, int newSellIn) {
        if (isAgedBrie(item)) {
            return nextAgedBrieQuality(item.quality, newSellIn);
        }
        if (isBackstagePass(item)) {
            return nextBackstagePassQuality(item.quality, item.sellIn, newSellIn);
        }
        if (isConjured(item)) {
            return nextConjuredQuality(item.quality, newSellIn);
        }
        return nextNormalQuality(item.quality, newSellIn);
    }

    private boolean isAgedBrie(Item item) {
        return item.name.equals(AGED_BRIE);
    }

    private boolean isBackstagePass(Item item) {
        return item.name.equals(BACKSTAGE_PASSES);
    }

    private boolean isSulfuras(Item item) {
        return item.name.equals(SULFURAS);
    }

    private boolean isConjured(Item item) {
        return item.name.startsWith(CONJURED);
    }

    private int nextNormalQuality(int quality, int newSellIn) {
        return decreaseQuality(quality, newSellIn < 0 ? 2 : 1);
    }

    private int nextAgedBrieQuality(int quality, int newSellIn) {
        return increaseQuality(quality, newSellIn < 0 ? 2 : 1);
    }

    private int nextConjuredQuality(int quality, int newSellIn) {
        return decreaseQuality(quality, newSellIn < 0 ? 4 : 2);
    }

    private int nextBackstagePassQuality(int quality, int sellIn, int newSellIn) {
        int gained = 1;
        if (sellIn <= BACKSTAGE_DOUBLE_QUALITY_DAYS) {
            gained++;
        }
        if (sellIn <= BACKSTAGE_TRIPLE_QUALITY_DAYS) {
            gained++;
        }
        return newSellIn < 0 ? 0 : increaseQuality(quality, gained);
    }

    private int increaseQuality(int quality, int points) {
        if (quality >= MAX_QUALITY) {
            return quality;
        }
        return Math.min(MAX_QUALITY, quality + points);
    }

    private int decreaseQuality(int quality, int points) {
        if (quality <= 0) {
            return quality;
        }
        return Math.max(0, quality - points);
    }
}
