package com.gildedrose;

class GildedRose {
    private static final String AGED_BRIE = "Aged Brie";
    private static final String SULFURAS = "Sulfuras, Hand of Ragnaros";
    private static final String BACKSTAGE_PASSES = "Backstage passes to a TAFKAL80ETC concert";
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

    private int nextNormalQuality(int quality, int newSellIn) {
        int next = quality;
        if (next > 0) {
            next--;
        }
        if (newSellIn < 0 && next > 0) {
            next--;
        }
        return next;
    }

    private int nextAgedBrieQuality(int quality, int newSellIn) {
        int next = quality;
        if (next < MAX_QUALITY) {
            next++;
        }
        if (newSellIn < 0 && next < MAX_QUALITY) {
            next++;
        }
        return next;
    }

    private int nextBackstagePassQuality(int quality, int sellIn, int newSellIn) {
        int next = quality;
        if (next < MAX_QUALITY) {
            next++;
        }
        if (sellIn <= BACKSTAGE_DOUBLE_QUALITY_DAYS && next < MAX_QUALITY) {
            next++;
        }
        if (sellIn <= BACKSTAGE_TRIPLE_QUALITY_DAYS && next < MAX_QUALITY) {
            next++;
        }
        return newSellIn < 0 ? 0 : next;
    }
}
