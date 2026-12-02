package com.gildedrose;

class GildedRose {
    private static final String AGED_BRIE = "Aged Brie";
    private static final String SULFURAS = "Sulfuras, Hand of Ragnaros";
    private static final String BACKSTAGE_PASSES = "Backstage passes to a TAFKAL80ETC concert";
    private static final int MAX_QUALITY = 50;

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
        if (isAgedBrie(item)) {
            updateAgedBrie(item);
        } else if (isBackstagePass(item)) {
            updateBackstagePass(item);
        } else if (isSulfuras(item)) {
            updateSulfuras(item);
        } else {
            updateNormalItem(item);
        }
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

    private void updateNormalItem(Item item) {
        if (item.quality > 0) {
            item.quality--;
        }
        item.sellIn--;
        if (item.sellIn < 0 && item.quality > 0) {
            item.quality--;
        }
    }

    private void updateAgedBrie(Item item) {
        if (item.quality < MAX_QUALITY) {
            item.quality++;
        }
        item.sellIn--;
        if (item.sellIn < 0 && item.quality < MAX_QUALITY) {
            item.quality++;
        }
    }

    private void updateBackstagePass(Item item) {
        if (item.quality < MAX_QUALITY) {
            item.quality++;
        }
        if (item.sellIn < 11 && item.quality < MAX_QUALITY) {
            item.quality++;
        }
        if (item.sellIn < 6 && item.quality < MAX_QUALITY) {
            item.quality++;
        }
        item.sellIn--;
        if (item.sellIn < 0) {
            item.quality = 0;
        }
    }

    private void updateSulfuras(Item item) {
        // Objet légendaire : ni sa qualité ni sa date de vente ne changent.
    }
}
