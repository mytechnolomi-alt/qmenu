<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="<?= url('admin/restaurants/' . $restaurant->id) ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-1"></i> اطلاعات اصلی</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">نام رستوران <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= e(old('name', $restaurant->name)) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">نامک (slug) <span class="text-danger">*</span></label>
                            <div class="input-group" dir="ltr">
                                <span class="input-group-text">/m/</span>
                                <input type="text" name="slug" class="form-control"
                                       value="<?= e(old('slug', $restaurant->slug)) ?>" required pattern="[a-z0-9\-]+">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">توضیحات</label>
                            <textarea name="description" class="form-control" rows="3"><?= e(old('description', $restaurant->description ?? '')) ?></textarea>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3"><i class="bi bi-telephone me-1"></i> تماس و آدرس</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">شماره تماس</label>
                            <input type="tel" name="phone" class="form-control" dir="ltr"
                                   value="<?= e(old('phone', $restaurant->phone ?? '')) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">شهر</label>
                            <input type="text" name="city" class="form-control"
                                   value="<?= e(old('city', $restaurant->city ?? '')) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">استان</label>
                            <input type="text" name="province" class="form-control"
                                   value="<?= e(old('province', $restaurant->province ?? '')) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">آدرس</label>
                            <input type="text" name="address" class="form-control"
                                   value="<?= e(old('address', $restaurant->address ?? '')) ?>">
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3"><i class="bi bi-cash-stack me-1"></i> تنظیمات مالی</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">واحد پول</label>
                            <select name="currency" class="form-select">
                                <option value="تومان" <?= ($restaurant->currency ?? '') === 'تومان' ? 'selected' : '' ?>>تومان</option>
                                <option value="ریال" <?= ($restaurant->currency ?? '') === 'ریال' ? 'selected' : '' ?>>ریال</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">مالیات (%)</label>
                            <input type="number" name="tax_percent" class="form-control" dir="ltr"
                                   value="<?= e($restaurant->tax_percent ?? 0) ?>" min="0" max="100" step="0.5">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">سرویس (%)</label>
                            <input type="number" name="service_charge" class="form-control" dir="ltr"
                                   value="<?= e($restaurant->service_charge_percent ?? 0) ?>" min="0" max="100" step="0.5">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="<?= url('admin/restaurants') ?>" class="btn btn-outline-secondary">بازگشت</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i> بروزرسانی
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
