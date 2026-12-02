const AGED_BRIE = 'Aged Brie';
const SULFURAS = 'Sulfuras, Hand of Ragnaros';
const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
const MAX_QUALITY = 50;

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
    if (this.isAgedBrie(item)) {
      this.updateAgedBrie(item);
    } else if (this.isBackstagePass(item)) {
      this.updateBackstagePass(item);
    } else if (this.isSulfuras(item)) {
      this.updateSulfuras(item);
    } else {
      this.updateNormalItem(item);
    }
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

  private updateNormalItem(item: Item) {
    if (item.quality > 0) {
      item.quality--;
    }
    item.sellIn--;
    if (item.sellIn < 0 && item.quality > 0) {
      item.quality--;
    }
  }

  private updateAgedBrie(item: Item) {
    if (item.quality < MAX_QUALITY) {
      item.quality++;
    }
    item.sellIn--;
    if (item.sellIn < 0 && item.quality < MAX_QUALITY) {
      item.quality++;
    }
  }

  private updateBackstagePass(item: Item) {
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

  private updateSulfuras(item: Item) {
    // Objet légendaire : ni sa qualité ni sa date de vente ne changent.
  }
}
