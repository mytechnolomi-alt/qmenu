<?php

namespace App\Controllers\Admin;

use Core\Auth;
use Core\Response;
use Core\Validator;
use Components\Db\DB;

class RestaurantController
{
    public function index(): void
    {
        $db = DB::connection();
        $restaurants = $db->from('restaurants')
            ->where('owner_id', Auth::id())
            ->latest('created_at')
            ->get();

        Response::render('admin.restaurants.index', [
            'pageTitle'   => 'رستوران‌ها',
            'restaurants' => $restaurants,
        ]);
    }

    public function create(): void
    {
        Response::render('admin.restaurants.create', [
            'pageTitle' => 'ثبت رستوران جدید',
        ]);
    }

    public function store(): void
    {
        if (!verify_csrf()) {
            flash('توکن امنیتی نامعتبر', 'danger');
            redirect(url('admin/restaurants/create'));
        }

        $validator = Validator::make($_POST, [
            'name'     => 'required|min:2|max:150',
            'slug'     => 'required|slug|unique:restaurants,slug',
            'phone'    => 'nullable|phone',
            'city'     => 'nullable|max:100',
            'province' => 'nullable|max:100',
            'address'  => 'nullable|max:500',
        ]);

        if ($validator->fails()) {
            set_old_input();
            flash($validator->firstError(), 'danger');
            redirect(url('admin/restaurants/create'));
        }

        $db = DB::connection();

        $restaurantId = $db->insert('restaurants', [
            'owner_id'    => Auth::id(),
            'name'        => clean($_POST['name']),
            'slug'        => slug_en($_POST['slug']),
            'description' => clean($_POST['description'] ?? ''),
            'phone'       => !empty($_POST['phone']) ? to_english_num($_POST['phone']) : null,
            'address'     => clean($_POST['address'] ?? ''),
            'city'        => clean($_POST['city'] ?? ''),
            'province'    => clean($_POST['province'] ?? ''),
            'currency'    => $_POST['currency'] ?? 'تومان',
            'tax_percent' => (float) ($_POST['tax_percent'] ?? 0),
            'service_charge_percent' => (float) ($_POST['service_charge'] ?? 0),
            'is_active'   => 1,
            'settings'    => json_encode([
                'theme'         => 'modern',
                'primary_color' => '#6366f1',
                'font'          => 'Vazirmatn',
            ]),
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $this->uploadLogo($restaurantId, $_FILES['logo']);
        }

        clear_old_input();
        flash('رستوران با موفقیت ثبت شد', 'success');
        redirect(url('admin/restaurants'));
    }

    public function edit(string $id): void
    {
        $db = DB::connection();
        $restaurant = $db->findBy('restaurants', [
            'id'       => $id,
            'owner_id' => Auth::id(),
        ]);

        if (!$restaurant) abort(404, 'رستوران یافت نشد');

        Response::render('admin.restaurants.edit', [
            'pageTitle'  => 'ویرایش ' . $restaurant->name,
            'restaurant' => $restaurant,
        ]);
    }

    public function update(string $id): void
    {
        if (!verify_csrf()) {
            flash('توکن امنیتی نامعتبر', 'danger');
            back('admin/restaurants');
        }

        $db = DB::connection();
        $restaurant = $db->findBy('restaurants', [
            'id'       => $id,
            'owner_id' => Auth::id(),
        ]);

        if (!$restaurant) abort(404);

        $validator = Validator::make($_POST, [
            'name'     => 'required|min:2|max:150',
            'slug'     => "required|slug|unique:restaurants,slug,{$id}",
            'phone'    => 'nullable|phone',
        ]);

        if ($validator->fails()) {
            set_old_input();
            flash($validator->firstError(), 'danger');
            redirect(url("admin/restaurants/{$id}/edit"));
        }

        $db->update('restaurants', [
            'name'        => clean($_POST['name']),
            'slug'        => slug_en($_POST['slug']),
            'description' => clean($_POST['description'] ?? ''),
            'phone'       => !empty($_POST['phone']) ? to_english_num($_POST['phone']) : null,
            'address'     => clean($_POST['address'] ?? ''),
            'city'        => clean($_POST['city'] ?? ''),
            'province'    => clean($_POST['province'] ?? ''),
            'currency'    => $_POST['currency'] ?? 'تومان',
            'tax_percent' => (float) ($_POST['tax_percent'] ?? 0),
            'service_charge_percent' => (float) ($_POST['service_charge'] ?? 0),
            'updated_at'  => now(),
        ], ['id' => $id]);

        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $this->uploadLogo((int)$id, $_FILES['logo']);
        }

        clear_old_input();
        flash('رستوران با موفقیت بروزرسانی شد', 'success');
        redirect(url('admin/restaurants'));
    }

    private function uploadLogo(int $restaurantId, array $file): void
    {
        try {
            $result = uploader()->upload($file, 'logos', [
                'allowed_types'      => ['image'],
                'allowed_extensions' => ['jpg', 'jpeg', 'png', 'webp'],
                'max_size'           => 2 * 1024 * 1024,
                'max_files'          => 1,
                'user_id'            => Auth::id(),
            ]);

            if ($result['success']) {
                DB::connection()->update('restaurants', [
                    'logo_id'    => $result['data']['id'],
                    'updated_at' => now(),
                ], ['id' => $restaurantId]);
            }
        } catch (\Exception $e) {
            error_log('Logo upload failed: ' . $e->getMessage());
        }
    }
}
