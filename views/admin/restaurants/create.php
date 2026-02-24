<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="<?= url('admin/restaurants') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-1"></i> اطلاعات اصلی</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">نام رستوران <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= e(old('name')) ?>" placeholder="مثلاً: کافه بهار" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">نامک (slug) <span class="text-danger">*</span></label>
                            <div class="input-group" dir="ltr">
                                <span class="input-group-text">/m/</span>
                                <input type="text" name="slug" class="form-control"
                                       value="<?= e(old('slug')) ?>" placeholder="cafe-bahar" required pattern="[a-z0-9\-]+">
                            </div>
                            <small class="text-muted">فقط حروف انگلیسی کوچک، اعداد و خط تیره</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label">توضیحات</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="معرفی کوتاه..."><?= e(old('description')) ?></textarea>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3"><i class="bi bi-telephone me-1"></i> تماس و آدرس</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">شماره تماس</label>
                            <input type="tel" name="phone" class="form-control" dir="ltr"
                                   value="<?= e(old('phone')) ?>" placeholder="09123456789">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">شهر</label>
                            <input type="text" name="city" class="form-control" value="<?= e(old('city')) ?>" placeholder="تهران">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">استان</label>
                            <input type="text" name="province" class="form-control" value="<?= e(old('province')) ?>" placeholder="تهران">
                        </div>
                        <div class="col-12">
                            <label class="form-label">آدرس</label>
                            <input type="text" name="address" class="form-control" value="<?= e(old('address')) ?>" placeholder="آدرس کامل">
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3"><i class="bi bi-cash-stack me-1"></i> تنظیمات مالی</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">واحد پول</label>
                            <select name="currency" class="form-select">
                                <option value="تومان">تومان</option>
                                <option value="ریال">ریال</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">مالیات (%)</label>
                            <input type="number" name="tax_percent" class="form-control" dir="ltr" value="<?= e(old('tax_percent', '9')) ?>" min="0" max="100" step="0.5">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">سرویس (%)</label>
                            <input type="number" name="service_charge" class="form-control" dir="ltr" value="<?= e(old('service_charge', '0')) ?>" min="0" max="100" step="0.5">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="<?= url('admin/restaurants') ?>" class="btn btn-outline-secondary">انصراف</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i> ثبت رستوران
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.querySelector('input[name="name"]');
    const slugInput = document.querySelector('input[name="slug"]');
    let slugEdited = false;
    slugInput.addEventListener('input', () => slugEdited = true);
    nameInput.addEventListener('input', function() {
        if (slugEdited) return;
        let v = this.value.trim().toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9\-]/g, '').replace(/\-+/g, '-').replace(/^\-|\-$/g, '');
        slugInput.value = v;
    });
});
</script>
