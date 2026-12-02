import { Item, GildedRose } from '@/gilded-rose';

const AGED_BRIE = 'Aged Brie';
const SULFURAS = 'Sulfuras, Hand of Ragnaros';
const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

function update(items: Item[]) {
  return new GildedRose(items).updateQuality();
}

describe('Gilded Rose', () => {
  it('a normal item loses one quality point per day', () => {
    const items = update([new Item('+5 Dexterity Vest', 10, 20)]);

    expect(items[0].sellIn).toBe(9);
    expect(items[0].quality).toBe(19);
  });

  it('a normal item loses two quality points per day after its sell by date', () => {
    const items = update([new Item('Elixir of the Mongoose', 0, 10)]);

    expect(items[0].sellIn).toBe(-1);
    expect(items[0].quality).toBe(8);
  });

  it('quality is never negative', () => {
    const items = update([new Item('foo', 5, 0)]);

    expect(items[0].sellIn).toBe(4);
    expect(items[0].quality).toBe(0);
  });

  it('aged brie gains one quality point per day', () => {
    const items = update([new Item(AGED_BRIE, 2, 0)]);

    expect(items[0].sellIn).toBe(1);
    expect(items[0].quality).toBe(1);
  });

  it('aged brie gains two quality points per day after its sell by date', () => {
    const items = update([new Item(AGED_BRIE, 0, 10)]);

    expect(items[0].sellIn).toBe(-1);
    expect(items[0].quality).toBe(12);
  });

  it('aged brie after its sell by date is capped at fifty', () => {
    const items = update([new Item(AGED_BRIE, 0, 49)]);

    expect(items[0].sellIn).toBe(-1);
    expect(items[0].quality).toBe(50);
  });

  it('quality never exceeds fifty', () => {
    const items = update([new Item(AGED_BRIE, 2, 49)]);

    expect(items[0].sellIn).toBe(1);
    expect(items[0].quality).toBe(50);
  });

  it('sulfuras never changes', () => {
    const items = update([new Item(SULFURAS, 0, 80)]);

    expect(items[0].sellIn).toBe(0);
    expect(items[0].quality).toBe(80);
  });

  it('a backstage pass gains one quality point more than ten days before the concert', () => {
    const items = update([new Item(BACKSTAGE_PASSES, 11, 10)]);

    expect(items[0].sellIn).toBe(10);
    expect(items[0].quality).toBe(11);
  });

  it('a backstage pass gains two quality points ten days before the concert', () => {
    const items = update([new Item(BACKSTAGE_PASSES, 10, 10)]);

    expect(items[0].sellIn).toBe(9);
    expect(items[0].quality).toBe(12);
  });

  it('a backstage pass gains three quality points five days before the concert', () => {
    const items = update([new Item(BACKSTAGE_PASSES, 5, 10)]);

    expect(items[0].sellIn).toBe(4);
    expect(items[0].quality).toBe(13);
  });

  it('a backstage pass drops to zero quality after the concert', () => {
    const items = update([new Item(BACKSTAGE_PASSES, 0, 10)]);

    expect(items[0].sellIn).toBe(-1);
    expect(items[0].quality).toBe(0);
  });

  it('a backstage pass on the last day before the concert still gains three quality points', () => {
    const items = update([new Item(BACKSTAGE_PASSES, 1, 10)]);

    expect(items[0].sellIn).toBe(0);
    expect(items[0].quality).toBe(13);
  });

  it('a backstage pass already past the concert keeps zero quality', () => {
    const items = update([new Item(BACKSTAGE_PASSES, -1, 10)]);

    expect(items[0].sellIn).toBe(-2);
    expect(items[0].quality).toBe(0);
  });

  it('a conjured item loses two quality points per day', () => {
    const items = update([new Item('Conjured Mana Cake', 3, 6)]);

    expect(items[0].sellIn).toBe(2);
    expect(items[0].quality).toBe(4);
  });

  it('aged brie at max quality stays at fifty', () => {
    const items = update([new Item(AGED_BRIE, 2, 50)]);

    expect(items[0].sellIn).toBe(1);
    expect(items[0].quality).toBe(50);
  });

  it('aged brie at max quality stays at fifty after its sell by date', () => {
    const items = update([new Item(AGED_BRIE, 0, 50)]);

    expect(items[0].sellIn).toBe(-1);
    expect(items[0].quality).toBe(50);
  });

  it('a backstage pass quality is capped at fifty five days before the concert', () => {
    const items = update([new Item(BACKSTAGE_PASSES, 5, 49)]);

    expect(items[0].sellIn).toBe(4);
    expect(items[0].quality).toBe(50);
  });

  it('a backstage pass gains two quality points six days before the concert', () => {
    const items = update([new Item(BACKSTAGE_PASSES, 6, 10)]);

    expect(items[0].sellIn).toBe(5);
    expect(items[0].quality).toBe(12);
  });

  it('an expired item with zero quality stays at zero', () => {
    const items = update([new Item('foo', 0, 0)]);

    expect(items[0].sellIn).toBe(-1);
    expect(items[0].quality).toBe(0);
  });

  it('a normal item never goes below zero after its sell by date', () => {
    const items = update([new Item('foo', 0, 1)]);

    expect(items[0].sellIn).toBe(-1);
    expect(items[0].quality).toBe(0);
  });

  it('sulfuras with a past sell by date never changes', () => {
    const items = update([new Item(SULFURAS, -1, 80)]);

    expect(items[0].sellIn).toBe(-1);
    expect(items[0].quality).toBe(80);
  });

  it('a conjured item loses four quality points after its sell by date', () => {
    const items = update([new Item('Conjured Mana Cake', 0, 10)]);

    expect(items[0].sellIn).toBe(-1);
    expect(items[0].quality).toBe(6);
  });

  it('a conjured item quality never goes below zero', () => {
    const items = update([new Item('Conjured Mana Cake', 5, 1)]);

    expect(items[0].sellIn).toBe(4);
    expect(items[0].quality).toBe(0);
  });

  it('an expired conjured item quality never goes below zero', () => {
    const items = update([new Item('Conjured Mana Cake', 0, 3)]);

    expect(items[0].sellIn).toBe(-1);
    expect(items[0].quality).toBe(0);
  });

  it('a conjured item with negative quality is left unchanged', () => {
    const items = update([new Item('Conjured Mana Cake', 5, -1)]);

    expect(items[0].sellIn).toBe(4);
    expect(items[0].quality).toBe(-1);
  });

  it('a normal item at max quality loses one quality point', () => {
    const items = update([new Item('Elixir of the Mongoose', 5, 50)]);

    expect(items[0].sellIn).toBe(4);
    expect(items[0].quality).toBe(49);
  });

  it('every item in the inventory is updated', () => {
    const items = update([
      new Item('+5 Dexterity Vest', 10, 20),
      new Item(AGED_BRIE, 2, 0),
      new Item(SULFURAS, 0, 80)
    ]);

    expect(items[0].sellIn).toBe(9);
    expect(items[0].quality).toBe(19);
    expect(items[1].sellIn).toBe(1);
    expect(items[1].quality).toBe(1);
    expect(items[2].sellIn).toBe(0);
    expect(items[2].quality).toBe(80);
  });

  it('aged brie above max quality is left unchanged', () => {
    const items = update([new Item(AGED_BRIE, 2, 51)]);

    expect(items[0].sellIn).toBe(1);
    expect(items[0].quality).toBe(51);
  });

  it('a backstage pass above max quality is left unchanged', () => {
    const items = update([new Item(BACKSTAGE_PASSES, 5, 51)]);

    expect(items[0].sellIn).toBe(4);
    expect(items[0].quality).toBe(51);
  });

  it('a normal item with negative quality is left unchanged', () => {
    const items = update([new Item('foo', 5, -1)]);

    expect(items[0].sellIn).toBe(4);
    expect(items[0].quality).toBe(-1);
  });
});
