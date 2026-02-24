<?php

namespace App\Controllers;

use Core\Response;
use Components\Db\DB;

class MenuController
{
    public static function calcFinal(int $price, string $type, int $value): int
    {
        if ($value <= 0) return $price;
        return $type === 'percent'
            ? (int)round($price * (100 - min($value, 100)) / 100)
            : max(0, $price - $value);
    }

    public function show(string $slug): void
    {
        $db = DB::connection();

        $restaurant = $db->findBy('restaurants', ['slug' => $slug, 'is_active' => 1]);
        if (!$restaurant) abort(404);

        $restaurant->logo = $restaurant->logo_id ? $db->find('media_files', (int)$restaurant->logo_id) : null;
        $restaurant->cover = $restaurant->cover_id ? $db->find('media_files', (int)$restaurant->cover_id) : null;

        $categories = $db->findAll('categories', [
            'restaurant_id' => (int)$restaurant->id,
            'is_active' => 1,
        ], 'sort_order ASC');

        // آیتم‌های فعال
        $allItems = $db->query(
            "SELECT mi.*, mf.file_url as image_url, mf.thumbnail_url as image_thumb,
                    mf2.file_url as cover_url
             FROM menu_items mi
             LEFT JOIN media_files mf ON mf.id = mi.archive_image_id
             LEFT JOIN media_files mf2 ON mf2.id = mi.cover_image_id
             WHERE mi.restaurant_id = ? AND mi.is_active = 1
             ORDER BY mi.sort_order ASC",
            [(int)$restaurant->id]
        );

        // پر کردن اطلاعات هر آیتم
        $itemsById = [];
        foreach ($allItems as $item) {
            $item->badges = json_decode($item->badges ?? '[]', true) ?: [];

            if ($item->product_type === 'variable') {
                $item->variations = $db->query(
                    "SELECT iv.*, mf.file_url as image_url
                     FROM item_variations iv
                     LEFT JOIN media_files mf ON mf.id = iv.image_id
                     WHERE iv.item_id = ? AND iv.is_active = 1
                     ORDER BY iv.sort_order ASC",
                    [(int)$item->id]
                );
                foreach ($item->variations as $var) {
                    $var->options = $db->query(
                        "SELECT iao.value, ia.name as attr_name
                         FROM item_variation_options ivo
                         JOIN item_attribute_options iao ON iao.id = ivo.option_id
                         JOIN item_attributes ia ON ia.id = iao.attribute_id
                         WHERE ivo.variation_id = ?
                         ORDER BY ia.sort_order",
                        [(int)$var->id]
                    );
                    $var->label = implode(' / ', array_map(fn($o) => $o->value, $var->options));
                    $var->final_price = self::calcFinal((int)$var->price, $var->discount_type ?? 'percent', (int)($var->discount_value ?? 0));
                }
                $finals = array_map(fn($v) => $v->final_price, $item->variations);
                $item->min_price = $finals ? min($finals) : 0;
            } else {
                $item->final_price = self::calcFinal((int)$item->price, $item->discount_type ?? 'percent', (int)($item->discount_value ?? 0));
            }

            $item->extras = $db->findAll('item_extras', ['item_id' => (int)$item->id, 'is_active' => 1], 'sort_order ASC');
            $item->ingredients = $db->query("SELECT i.name, i.icon FROM item_ingredients ii JOIN ingredients i ON i.id = ii.ingredient_id WHERE ii.item_id = ?", [(int)$item->id]);
            $item->allergens = $db->query("SELECT a.name, a.icon FROM item_allergens ia JOIN allergens a ON a.id = ia.allergen_id WHERE ia.item_id = ?", [(int)$item->id]);

            $itemsById[(int)$item->id] = $item;
        }

        // گروه‌بندی بر اساس دسته (یک آیتم می‌تونه در چند دسته باشه)
        $itemsByCategory = [];
        foreach ($itemsById as $item) {
            $cats = $db->query("SELECT category_id FROM item_categories WHERE item_id = ?", [(int)$item->id]);
            foreach ($cats as $c) {
                $itemsByCategory[(int)$c->category_id][] = $item;
            }
        }

        Response::view('menu.show', [
            'restaurant'      => $restaurant,
            'categories'      => $categories,
            'itemsByCategory' => $itemsByCategory,
        ]);
    }
}
