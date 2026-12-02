const AGED_BRIE = 'Aged Brie';
const SULFURAS = 'Sulfuras, Hand of Ragnaros';
const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
const MAX_QUALITY = 50;
const BACKSTAGE_DOUBLE_QUALITY_DAYS = 10;
const BACKSTAGE_TRIPLE_QUALITY_DAYS = 5;
const CONJURED = 'Conjured';

export class Item {
  name: string;
  sellIn: number;
  quality: number;

  constructor(name, sellIn, quality) {
    this.name = name;
    this.sellIn = sellIn;
    this.quality = quality;
  }
}

export class GildedRose {
  items: Array<Item>;

  constructor(items = [] as Array<Item>) {
    this.items = items;
  }

  updateQuality() {
    for (const item of this.items) {
      this.updateItem(item);
    }

    return this.items;
  }

  private updateItem(item: Item) {
    if (this.isSulfuras(item)) {
      return;
    }
    const newSellIn = item.sellIn - 1;
    const newQuality = this.nextQuality(item, newSellIn);
    item.sellIn = newSellIn;
    item.quality = newQuality;
  }

  private nextQuality(item: Item, newSellIn: number) {
    if (this.isAgedBrie(item)) {
      return this.nextAgedBrieQuality(item.quality, newSellIn);
    }
    if (this.isBackstagePass(item)) {
      return this.nextBackstagePassQuality(item.quality, item.sellIn, newSellIn);
    }
    if (this.isConjured(item)) {
      return this.nextConjuredQuality(item.quality, newSellIn);
    }
    return this.nextNormalQuality(item.quality, newSellIn);
  }

  private isAgedBrie(item: Item) {
    return item.name === AGED_BRIE;
  }

  private isBackstagePass(item: Item) {
    return item.name === BACKSTAGE_PASSES;
  }

  private isSulfuras(item: Item) {
    return item.name === SULFURAS;
  }

  private isConjured(item: Item) {
    return item.name.startsWith(CONJURED);
  }

  private nextConjuredQuality(quality: number, newSellIn: number) {
    return this.decreaseQuality(quality, newSellIn < 0 ? 4 : 2);
  }

  private nextNormalQuality(quality: number, newSellIn: number) {
    return this.decreaseQuality(quality, newSellIn < 0 ? 2 : 1);
  }

  private nextAgedBrieQuality(quality: number, newSellIn: number) {
    return this.increaseQuality(quality, newSellIn < 0 ? 2 : 1);
  }

  private nextBackstagePassQuality(quality: number, sellIn: number, newSellIn: number) {
    let gained = 1;
    if (sellIn <= BACKSTAGE_DOUBLE_QUALITY_DAYS) {
      gained++;
    }
    if (sellIn <= BACKSTAGE_TRIPLE_QUALITY_DAYS) {
      gained++;
    }
    return newSellIn < 0 ? 0 : this.increaseQuality(quality, gained);
  }

  private increaseQuality(quality: number, points: number) {
    if (quality >= MAX_QUALITY) {
      return quality;
    }
    return Math.min(MAX_QUALITY, quality + points);
  }

  private decreaseQuality(quality: number, points: number) {
    if (quality <= 0) {
      return quality;
    }
    return Math.max(0, quality - points);
  }
}
