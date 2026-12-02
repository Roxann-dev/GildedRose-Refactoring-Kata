package com.gildedrose;

import org.junit.jupiter.api.Test;

import static org.junit.jupiter.api.Assertions.assertEquals;

class GildedRoseTest {

    private static final String AGED_BRIE = "Aged Brie";
    private static final String SULFURAS = "Sulfuras, Hand of Ragnaros";
    private static final String BACKSTAGE_PASSES = "Backstage passes to a TAFKAL80ETC concert";

    @Test
    void a_normal_item_loses_one_quality_point_per_day() {
        Item[] items = { new Item("+5 Dexterity Vest", 10, 20) };

        update(items);

        assertEquals(9, items[0].sellIn);
        assertEquals(19, items[0].quality);
    }

    @Test
    void a_normal_item_loses_two_quality_points_per_day_after_its_sell_by_date() {
        Item[] items = { new Item("Elixir of the Mongoose", 0, 10) };

        update(items);

        assertEquals(-1, items[0].sellIn);
        assertEquals(8, items[0].quality);
    }

    @Test
    void quality_is_never_negative() {
        Item[] items = { new Item("foo", 5, 0) };

        update(items);

        assertEquals(4, items[0].sellIn);
        assertEquals(0, items[0].quality);
    }

    @Test
    void aged_brie_gains_one_quality_point_per_day() {
        Item[] items = { new Item(AGED_BRIE, 2, 0) };

        update(items);

        assertEquals(1, items[0].sellIn);
        assertEquals(1, items[0].quality);
    }

    @Test
    void aged_brie_gains_two_quality_points_per_day_after_its_sell_by_date() {
        Item[] items = { new Item(AGED_BRIE, 0, 10) };

        update(items);

        assertEquals(-1, items[0].sellIn);
        assertEquals(12, items[0].quality);
    }

    @Test
    void quality_never_exceeds_fifty() {
        Item[] items = { new Item(AGED_BRIE, 2, 49) };

        update(items);

        assertEquals(1, items[0].sellIn);
        assertEquals(50, items[0].quality);
    }

    @Test
    void sulfuras_never_changes() {
        Item[] items = { new Item(SULFURAS, 0, 80) };

        update(items);

        assertEquals(0, items[0].sellIn);
        assertEquals(80, items[0].quality);
    }

    @Test
    void a_backstage_pass_gains_one_quality_point_more_than_ten_days_before_the_concert() {
        Item[] items = { new Item(BACKSTAGE_PASSES, 11, 10) };

        update(items);

        assertEquals(10, items[0].sellIn);
        assertEquals(11, items[0].quality);
    }

    @Test
    void a_backstage_pass_gains_two_quality_points_ten_days_before_the_concert() {
        Item[] items = { new Item(BACKSTAGE_PASSES, 10, 10) };

        update(items);

        assertEquals(9, items[0].sellIn);
        assertEquals(12, items[0].quality);
    }

    @Test
    void a_backstage_pass_gains_three_quality_points_five_days_before_the_concert() {
        Item[] items = { new Item(BACKSTAGE_PASSES, 5, 10) };

        update(items);

        assertEquals(4, items[0].sellIn);
        assertEquals(13, items[0].quality);
    }

    @Test
    void a_backstage_pass_drops_to_zero_quality_after_the_concert() {
        Item[] items = { new Item(BACKSTAGE_PASSES, 0, 10) };

        update(items);

        assertEquals(-1, items[0].sellIn);
        assertEquals(0, items[0].quality);
    }

    @Test
    void a_conjured_item_loses_two_quality_points_per_day() {
        Item[] items = { new Item("Conjured Mana Cake", 3, 6) };

        update(items);

        assertEquals(2, items[0].sellIn);
        assertEquals(4, items[0].quality);
    }

    @Test
    void aged_brie_at_max_quality_stays_at_fifty() {
        Item[] items = { new Item(AGED_BRIE, 2, 50) };

        update(items);

        assertEquals(1, items[0].sellIn);
        assertEquals(50, items[0].quality);
    }

    @Test
    void aged_brie_at_max_quality_stays_at_fifty_after_its_sell_by_date() {
        Item[] items = { new Item(AGED_BRIE, 0, 50) };

        update(items);

        assertEquals(-1, items[0].sellIn);
        assertEquals(50, items[0].quality);
    }

    @Test
    void a_backstage_pass_quality_is_capped_at_fifty_five_days_before_the_concert() {
        Item[] items = { new Item(BACKSTAGE_PASSES, 5, 49) };

        update(items);

        assertEquals(4, items[0].sellIn);
        assertEquals(50, items[0].quality);
    }

    @Test
    void a_backstage_pass_gains_two_quality_points_six_days_before_the_concert() {
        Item[] items = { new Item(BACKSTAGE_PASSES, 6, 10) };

        update(items);

        assertEquals(5, items[0].sellIn);
        assertEquals(12, items[0].quality);
    }

    @Test
    void an_expired_item_with_zero_quality_stays_at_zero() {
        Item[] items = { new Item("foo", 0, 0) };

        update(items);

        assertEquals(-1, items[0].sellIn);
        assertEquals(0, items[0].quality);
    }

    @Test
    void a_normal_item_never_goes_below_zero_after_its_sell_by_date() {
        Item[] items = { new Item("foo", 0, 1) };

        update(items);

        assertEquals(-1, items[0].sellIn);
        assertEquals(0, items[0].quality);
    }

    @Test
    void sulfuras_with_a_past_sell_by_date_never_changes() {
        Item[] items = { new Item(SULFURAS, -1, 80) };

        update(items);

        assertEquals(-1, items[0].sellIn);
        assertEquals(80, items[0].quality);
    }

    @Test
    void a_conjured_item_loses_four_quality_points_after_its_sell_by_date() {
        Item[] items = { new Item("Conjured Mana Cake", 0, 10) };

        update(items);

        assertEquals(-1, items[0].sellIn);
        assertEquals(6, items[0].quality);
    }

    @Test
    void a_conjured_item_quality_never_goes_below_zero() {
        Item[] items = { new Item("Conjured Mana Cake", 5, 1) };

        update(items);

        assertEquals(4, items[0].sellIn);
        assertEquals(0, items[0].quality);
    }

    @Test
    void an_expired_conjured_item_quality_never_goes_below_zero() {
        Item[] items = { new Item("Conjured Mana Cake", 0, 3) };

        update(items);

        assertEquals(-1, items[0].sellIn);
        assertEquals(0, items[0].quality);
    }

    @Test
    void a_conjured_item_with_negative_quality_is_left_unchanged() {
        Item[] items = { new Item("Conjured Mana Cake", 5, -1) };

        update(items);

        assertEquals(4, items[0].sellIn);
        assertEquals(-1, items[0].quality);
    }

    @Test
    void a_normal_item_at_max_quality_loses_one_quality_point() {
        Item[] items = { new Item("Elixir of the Mongoose", 5, 50) };

        update(items);

        assertEquals(4, items[0].sellIn);
        assertEquals(49, items[0].quality);
    }

    @Test
    void every_item_in_the_inventory_is_updated() {
        Item[] items = {
                new Item("+5 Dexterity Vest", 10, 20),
                new Item(AGED_BRIE, 2, 0),
                new Item(SULFURAS, 0, 80)
        };

        update(items);

        assertEquals(9, items[0].sellIn);
        assertEquals(19, items[0].quality);
        assertEquals(1, items[1].sellIn);
        assertEquals(1, items[1].quality);
        assertEquals(0, items[2].sellIn);
        assertEquals(80, items[2].quality);
    }

    @Test
    void aged_brie_above_max_quality_is_left_unchanged() {
        Item[] items = { new Item(AGED_BRIE, 2, 51) };

        update(items);

        assertEquals(1, items[0].sellIn);
        assertEquals(51, items[0].quality);
    }

    @Test
    void a_backstage_pass_above_max_quality_is_left_unchanged() {
        Item[] items = { new Item(BACKSTAGE_PASSES, 5, 51) };

        update(items);

        assertEquals(4, items[0].sellIn);
        assertEquals(51, items[0].quality);
    }

    @Test
    void a_normal_item_with_negative_quality_is_left_unchanged() {
        Item[] items = { new Item("foo", 5, -1) };

        update(items);

        assertEquals(4, items[0].sellIn);
        assertEquals(-1, items[0].quality);
    }

    private static void update(Item[] items) {
        new GildedRose(items).updateQuality();
    }
}
