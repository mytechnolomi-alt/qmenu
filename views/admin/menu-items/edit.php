<?php
/** @var object $restaurant */
/** @var object $item */
/** @var array $categories */
/** @var array $tags */
/** @var array $allergens */
/** @var array $ingredients */
/** @var array $selectedCategories */
/** @var array $selectedTags */
/** @var array $selectedAllergens */
/** @var array $selectedIngredients */
/** @var array $extras */
/** @var array $attributes */
/** @var array $variations */
/** @var object|null $itemImage */
/** @var object|null $archiveImage */
/** @var object|null $videoFile */
/** @var array $gallery */
$rid = $restaurant->id;
$currency = $restaurant->currency ?? 'تومان';
$isVariable = $item->product_type === 'variable';
$discType = $item->discount_type ?? 'percent';
$discVal = (int)($item->discount_value ?? 0);
?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-pencil me-2"></i>ویرایش <?= e($item->name) ?></h5>
    <a href="<?= url("admin/restaurants/{$rid}/menu-items") ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-right me-1"></i>بازگشت</a>
</div>

<form method="POST" action="<?= url("admin/restaurants/{$rid}/menu-items/{$item->id}") ?>" enctype="multipart/form-data" id="itemForm">
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold"><i class="bi bi-info-circle me-1"></i>اطلاعات پایه</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">نام آیتم <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required value="<?= e($item->name) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">نامک</label>
                            <input type="text" name="slug" class="form-control" dir="ltr" value="<?= e($item->slug) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">دسته‌بندی‌ها <span class="text-danger">*</span></label>
                            <div class="border rounded p-2" style="max-height:150px;overflow-y:auto">
                                <?php foreach ($categories as $cat): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="categories[]" value="<?= $cat->id ?>" id="cat_<?= $cat->id ?>"
                                               <?= in_array($cat->id, $selectedCategories)?'checked':'' ?>>
                                        <label class="form-check-label small" for="cat_<?= $cat->id ?>"><?= e($cat->name) ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">کالری</label>
                            <input type="number" name="calories" class="form-control" min="0" value="<?= e($item->calories) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">زمان آماده‌سازی (دقیقه)</label>
                            <input type="number" name="prep_time" class="form-control" min="0" value="<?= e($item->prep_time) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">توضیحات</label>
                            <textarea name="description" class="form-control" rows="3"><?= e($item->description) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold"><i class="bi bi-box me-1"></i>نوع محصول و قیمت‌گذاری</div>
                <div class="card-body">
                    <div class="btn-group w-100 mb-3" role="group">
                        <input type="radio" class="btn-check" name="product_type" value="simple" id="typeSimple" <?= !$isVariable?'checked':'' ?>>
                        <label class="btn btn-outline-primary" for="typeSimple"><i class="bi bi-box me-1"></i>ساده</label>
                        <input type="radio" class="btn-check" name="product_type" value="variable" id="typeVariable" <?= $isVariable?'checked':'' ?>>
                        <label class="btn btn-outline-primary" for="typeVariable"><i class="bi bi-diagram-3 me-1"></i>متغیر</label>
                    </div>

                    <div id="simplePriceSection" style="<?= $isVariable?'display:none':'' ?>">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label">قیمت (<?= $currency ?>) <span class="text-danger">*</span></label>
                                <input type="number" name="price" class="form-control" min="0" id="simplePrice"
                                       value="<?= !$isVariable ? (int)$item->price : '' ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">نوع تخفیف</label>
                                <select name="discount_type" class="form-select" id="discountType">
                                    <option value="percent" <?= $discType==='percent'?'selected':'' ?>>درصدی (%)</option>
                                    <option value="amount" <?= $discType==='amount'?'selected':'' ?>>مبلغی (<?= $currency ?>)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">مقدار تخفیف</label>
                                <div class="input-group">
                                    <input type="number" name="discount_value" class="form-control" min="0"
                                           value="<?= $discVal ?>" id="discountValue">
                                    <span class="input-group-text" id="discountUnit"><?= $discType==='percent'?'%':$currency ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2" id="simpleFinalPrice"></div>
                    </div>

                    <div id="variableSection" style="<?= !$isVariable?'display:none':'' ?>">
                        <div class="mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="fw-bold mb-0"><i class="bi bi-tags me-1"></i>ویژگی‌ها</h6>
                                <button type="button" class="btn btn-sm btn-outline-success" id="addAttributeBtn"><i class="bi bi-plus me-1"></i>ویژگی جدید</button>
                            </div>
                            <div id="attributesContainer"></div>
                        </div>
                        <button type="button" class="btn btn-primary w-100 mb-4" id="generateVariationsBtn"><i class="bi bi-grid-3x3-gap me-1"></i>تولید تنوع‌ها</button>
                        <div id="variationsSection" style="<?= !empty($variations)?'':'display:none' ?>">
                            <h6 class="fw-bold mb-2"><i class="bi bi-table me-1"></i>تنوع‌ها</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle">
                                    <thead class="table-light"><tr>
                                        <th>ترکیب</th><th style="width:120px">قیمت</th><th style="width:100px">نوع تخفیف</th>
                                        <th style="width:90px">مقدار</th><th style="width:80px">موجودی</th><th style="width:100px">عکس</th><th style="width:50px">فعال</th>
                                    </tr></thead>
                                    <tbody id="variationsBody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white d-flex align-items-center justify-content-between">
                    <span class="fw-bold"><i class="bi bi-plus-circle me-1"></i>افزودنی‌ها</span>
                    <button type="button" class="btn btn-sm btn-outline-success" id="addExtraBtn"><i class="bi bi-plus"></i></button>
                </div>
                <div class="card-body" id="extrasContainer">
                    <p class="text-muted small mb-0" id="noExtrasMsg" style="<?= !empty($extras)?'display:none':'' ?>">هنوز افزودنی اضافه نشده</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- تصویر کاور -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold py-2"><i class="bi bi-image me-1"></i>تصویر کاور</div>
                <div class="card-body text-center p-2">
                    <div id="preview_cover_image_id" class="mb-2" style="min-height:80px;background:#f8f9fa;border-radius:8px;display:flex;align-items:center;justify-content:center">
                        <?php if ($itemImage): ?>
                            <img src="<?= e($itemImage->file_url) ?>" class="img-fluid rounded" style="max-height:150px">
                        <?php else: ?>
                            <i class="bi bi-image display-6 text-muted opacity-25"></i>
                        <?php endif; ?>
                    </div>
                    <input type="hidden" name="cover_image_id" value="<?= $item->cover_image_id ?? '' ?>">
                    <button type="button" class="btn btn-sm btn-outline-primary w-100" data-media-picker="cover_image_id" data-media-type="image"><i class="bi bi-images me-1"></i>انتخاب از رسانه</button>
                    <button type="button" class="btn btn-sm btn-outline-danger w-100 mt-1" id="remove_cover_image_id" style="<?= $item->cover_image_id ? '' : 'display:none' ?>" onclick="removeMediaSelection('cover_image_id')"><i class="bi bi-x me-1"></i>حذف</button>
                </div>
            </div>

            <!-- تصویر آرشیو -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold py-2"><i class="bi bi-grid me-1"></i>تصویر آرشیو</div>
                <div class="card-body text-center p-2">
                    <div id="preview_archive_image_id" class="mb-2" style="min-height:60px;background:#f8f9fa;border-radius:8px;display:flex;align-items:center;justify-content:center">
                        <?php if ($archiveImage): ?>
                            <img src="<?= e($archiveImage->file_url) ?>" class="img-fluid rounded" style="max-height:100px">
                        <?php else: ?>
                            <i class="bi bi-grid display-6 text-muted opacity-25"></i>
                        <?php endif; ?>
                    </div>
                    <input type="hidden" name="archive_image_id" value="<?= $item->archive_image_id ?? '' ?>">
                    <button type="button" class="btn btn-sm btn-outline-primary w-100" data-media-picker="archive_image_id" data-media-type="image"><i class="bi bi-images me-1"></i>انتخاب</button>
                    <button type="button" class="btn btn-sm btn-outline-danger w-100 mt-1" id="remove_archive_image_id" style="<?= $item->archive_image_id ? '' : 'display:none' ?>" onclick="removeMediaSelection('archive_image_id')"><i class="bi bi-x me-1"></i>حذف</button>
                    <small class="text-muted d-block mt-1">600×400 پیکسل (3:2)</small>
                </div>
            </div>

            <!-- گالری -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold py-2 d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-collection me-1"></i>گالری</span>
                    <button type="button" class="btn btn-sm btn-outline-success" id="addGalleryBtn"><i class="bi bi-plus"></i></button>
                </div>
                <div class="card-body p-2" id="galleryContainer">
                    <?php if (empty($gallery)): ?>
                        <p class="text-muted small mb-0 text-center" id="noGalleryMsg">بدون تصویر</p>
                    <?php else: ?>
                        <p class="text-muted small mb-0 text-center" id="noGalleryMsg" style="display:none">بدون تصویر</p>
                        <?php foreach ($gallery as $gi): ?>
                        <div class="d-inline-block position-relative m-1">
                            <img src="<?= e($gi->thumbnail_url ?: $gi->file_url) ?>" class="rounded" style="width:70px;height:70px;object-fit:cover">
                            <input type="hidden" name="gallery[]" value="<?= $gi->media_id ?>">
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 p-0" style="width:18px;height:18px;font-size:.6rem;line-height:1" onclick="this.parentElement.remove()">×</button>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ویدئو -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold py-2"><i class="bi bi-camera-video me-1"></i>ویدئو</div>
                <div class="card-body text-center p-2">
                    <div id="preview_video_id" class="mb-2" style="min-height:60px;background:#f8f9fa;border-radius:8px;display:flex;align-items:center;justify-content:center">
                        <?php if ($videoFile): ?>
                            <video src="<?= e($videoFile->file_url) ?>" class="w-100 rounded" style="max-height:120px" controls></video>
                        <?php else: ?>
                            <i class="bi bi-camera-video display-6 text-muted opacity-25"></i>
                        <?php endif; ?>
                    </div>
                    <input type="hidden" name="video_id" value="<?= $item->video_id ?? '' ?>">
                    <button type="button" class="btn btn-sm btn-outline-primary w-100" data-media-picker="video_id" data-media-type="video"><i class="bi bi-images me-1"></i>انتخاب</button>
                    <button type="button" class="btn btn-sm btn-outline-danger w-100 mt-1" id="remove_video_id" style="<?= $item->video_id ? '' : 'display:none' ?>" onclick="removeMediaSelection('video_id')"><i class="bi bi-x me-1"></i>حذف</button>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold"><i class="bi bi-gear me-1"></i>تنظیمات</div>
                <div class="card-body">
                    <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" name="is_active" id="isActive" <?= $item->is_active?'checked':'' ?>><label class="form-check-label" for="isActive">فعال</label></div>
                    <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured" <?= $item->is_featured?'checked':'' ?>><label class="form-check-label" for="isFeatured">آیتم ویژه</label></div>
                    <?php $currentBadges = json_decode($item->badges ?? '[]', true) ?: []; ?>
                    <label class="form-label small">نشان‌ها</label>
                    <?php foreach (['new'=>'جدید','popular'=>'پرطرفدار','spicy'=>'تند','vegetarian'=>'گیاهی','chef'=>'پیشنهاد سرآشپز'] as $bk=>$bv): ?>
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="badges[]" value="<?= $bk ?>" id="badge_<?= $bk ?>" <?= in_array($bk,$currentBadges)?'checked':'' ?>><label class="form-check-label small" for="badge_<?= $bk ?>"><?= $bv ?></label></div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if (!empty($tags)): ?>
            <div class="card border-0 shadow-sm mb-4"><div class="card-header bg-white fw-bold"><i class="bi bi-bookmark me-1"></i>تگ‌ها</div><div class="card-body"><?php foreach ($tags as $tag): ?><div class="form-check"><input class="form-check-input" type="checkbox" name="tags[]" value="<?= $tag->id ?>" id="tag_<?= $tag->id ?>" <?= in_array($tag->id,$selectedTags)?'checked':'' ?>><label class="form-check-label small" for="tag_<?= $tag->id ?>"><?= e($tag->name) ?></label></div><?php endforeach; ?></div></div>
            <?php endif; ?>

            <?php if (!empty($allergens)): ?>
            <div class="card border-0 shadow-sm mb-4"><div class="card-header bg-white fw-bold"><i class="bi bi-exclamation-triangle me-1"></i>حساسیت‌زاها</div><div class="card-body"><?php foreach ($allergens as $a): ?><div class="form-check"><input class="form-check-input" type="checkbox" name="allergens[]" value="<?= $a->id ?>" id="allergen_<?= $a->id ?>" <?= in_array($a->id,$selectedAllergens)?'checked':'' ?>><label class="form-check-label small" for="allergen_<?= $a->id ?>"><?= e($a->name) ?></label></div><?php endforeach; ?></div></div>
            <?php endif; ?>

            <?php if (!empty($ingredients)): ?>
            <div class="card border-0 shadow-sm mb-4"><div class="card-header bg-white fw-bold"><i class="bi bi-egg me-1"></i>مواد تشکیل‌دهنده</div><div class="card-body" style="max-height:250px;overflow-y:auto"><?php foreach ($ingredients as $ing): ?><div class="form-check"><input class="form-check-input" type="checkbox" name="ingredients[]" value="<?= $ing->id ?>" id="ingredient_<?= $ing->id ?>" <?= in_array($ing->id,$selectedIngredients)?'checked':'' ?>><label class="form-check-label small" for="ingredient_<?= $ing->id ?>"><?= e($ing->name) ?></label></div><?php endforeach; ?></div></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="text-center mt-2 mb-5"><button type="submit" class="btn btn-primary px-5 py-2"><i class="bi bi-check-lg me-1"></i>بروزرسانی آیتم</button></div>
</form>

<script>
window._editData = {
    attributes: <?= json_encode(array_map(fn($a) => ['name'=>$a->name, 'options'=>array_map(fn($o) => $o->value, $a->options??[])], $attributes), JSON_UNESCAPED_UNICODE) ?>,
    variations: <?= json_encode(array_map(function($v) {
        $keys=[]; $parts=[];
        foreach ($v->option_details??[] as $od) { $keys[]=$od->attr_name.':'.$od->value; $parts[]=$od->value; }
        return ['label'=>implode(' / ',$parts),'option_keys'=>implode(',',$keys),'price'=>(int)$v->price,
            'discount_type'=>$v->discount_type??'percent','discount_value'=>(int)($v->discount_value??0),
            'stock'=>$v->stock,'is_active'=>(int)$v->is_active,'image_id'=>$v->image_id,
            'image_url'=>isset($v->image)?$v->image->file_url:null];
    }, $variations), JSON_UNESCAPED_UNICODE) ?>,
    extras: <?= json_encode(array_map(fn($e) => ['name'=>$e->name,'price'=>(int)$e->price], $extras), JSON_UNESCAPED_UNICODE) ?>,
};
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const currency = '<?= $currency ?>';
    const ed = window._editData;

    document.querySelectorAll('[name="product_type"]').forEach(r => r.addEventListener('change', function() {
        const v = this.value==='variable';
        document.getElementById('simplePriceSection').style.display = v?'none':'';
        document.getElementById('variableSection').style.display = v?'':'none';
    }));

    document.getElementById('discountType').addEventListener('change', function() {
        document.getElementById('discountUnit').textContent = this.value==='percent'?'%':currency;
    });

    ['simplePrice','discountValue','discountType'].forEach(id => {
        document.getElementById(id)?.addEventListener('input', calcFinal);
        document.getElementById(id)?.addEventListener('change', calcFinal);
    });

    function calcFinal() {
        const p=parseInt(document.getElementById('simplePrice')?.value||0);
        const dv=parseInt(document.getElementById('discountValue')?.value||0);
        const dt=document.getElementById('discountType')?.value||'percent';
        const el=document.getElementById('simpleFinalPrice');
        if (dv>0&&p>0) {
            const f=dt==='percent'?Math.round(p*(100-Math.min(dv,100))/100):Math.max(0,p-dv);
            const saved=p-f;
            el.innerHTML=`<div class="alert alert-success py-2 mb-0 small"><i class="bi bi-tag me-1"></i>قیمت اصلی: <s>${p.toLocaleString()}</s> ${currency} → <strong>قیمت نهایی: ${f.toLocaleString()} ${currency}</strong> (${saved.toLocaleString()} ${currency} تخفیف)</div>`;
        } else el.innerHTML='';
    }
    calcFinal();

    let attrIndex=0;
    document.getElementById('addAttributeBtn').addEventListener('click', () => addAttribute());

    function addAttribute(name='', opts=[]) {
        const idx=attrIndex++;
        const d=document.createElement('div'); d.className='card bg-light mb-2'; d.id=`attr_${idx}`;
        d.innerHTML=`<div class="card-body py-2 px-3"><div class="d-flex align-items-center gap-2 mb-2"><input type="text" name="attributes[${idx}][name]" class="form-control form-control-sm" placeholder="نام ویژگی" value="${esc(name)}" required><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.card').remove()"><i class="bi bi-trash"></i></button></div><div class="options-container" id="opts_${idx}"></div><button type="button" class="btn btn-sm btn-link text-success p-0 mt-1" onclick="addOption(${idx})"><i class="bi bi-plus me-1"></i>افزودن مقدار</button></div>`;
        document.getElementById('attributesContainer').appendChild(d);
        if (opts.length) opts.forEach(o => addOption(idx,o)); else addOption(idx);
    }

    window.addOption = function(ai,val='') {
        const c=document.getElementById(`opts_${ai}`); const oi=c.children.length;
        const d=document.createElement('div'); d.className='d-flex align-items-center gap-2 mb-1';
        d.innerHTML=`<span class="text-muted small" style="width:20px">${oi+1}.</span><input type="text" name="attributes[${ai}][options][${oi}][value]" class="form-control form-control-sm" placeholder="مقدار" value="${esc(val)}"><button type="button" class="btn btn-sm btn-outline-secondary" onclick="this.parentElement.remove()"><i class="bi bi-x"></i></button>`;
        c.appendChild(d);
    };

    document.getElementById('generateVariationsBtn').addEventListener('click', genVars);

    function genVars() {
        const attrs=[];
        document.querySelectorAll('#attributesContainer .card').forEach((card,ai) => {
            const name=card.querySelector('input[type="text"]')?.value?.trim(); if(!name) return;
            const opts=[]; card.querySelectorAll('.options-container input[type="text"]').forEach((inp,oi) => { if(inp.value.trim()) opts.push({index:oi,value:inp.value.trim()}); });
            if(opts.length) attrs.push({index:ai,name,options:opts});
        });
        if(!attrs.length){alert('حداقل یک ویژگی اضافه کنید');return;}
        const combos=cartesian(attrs.map(a=>a.options.map(o=>({ai:a.index,an:a.name,oi:o.index,ov:o.value}))));
        renderVars(combos);
    }

    function renderVars(combos) {
        const tbody=document.getElementById('variationsBody'); tbody.innerHTML='';
        combos.forEach((combo,vi) => {
            const label=combo.map(c=>c.ov).join(' / ');
            const keys=combo.map(c=>`${c.an}:${c.ov}`).join(',');
            const ex=ed.variations.find(v=>v.option_keys===keys);
            const tr=document.createElement('tr');
            tr.innerHTML=`<td><strong class="small">${esc(label)}</strong><input type="hidden" name="variations[${vi}][option_keys]" value="${esc(keys)}"></td>
                <td><input type="number" name="variations[${vi}][price]" class="form-control form-control-sm" min="0" required value="${ex?ex.price:''}"></td>
                <td><select name="variations[${vi}][discount_type]" class="form-select form-select-sm"><option value="percent" ${!ex||ex.discount_type==='percent'?'selected':''}>%</option><option value="amount" ${ex&&ex.discount_type==='amount'?'selected':''}>${currency}</option></select></td>
                <td><input type="number" name="variations[${vi}][discount_value]" class="form-control form-control-sm" min="0" value="${ex?ex.discount_value:0}"></td>
                <td><input type="number" name="variations[${vi}][stock]" class="form-control form-control-sm" min="0" placeholder="∞" value="${ex?.stock??''}"></td>
                <td><div class="d-flex align-items-center gap-1"><label class="btn btn-sm btn-outline-secondary flex-shrink-0"><i class="bi bi-camera"></i><input type="file" name="variation_image_${vi}" accept="image/*" class="d-none" onchange="previewVarImg(this,${vi})"></label>${ex?.image_url?`<img id="varImgPreview_${vi}" src="${ex.image_url}" class="rounded" style="max-width:40px"><input type="hidden" name="variations[${vi}][existing_image_id]" value="${ex.image_id}">`:`<img id="varImgPreview_${vi}" src="" class="rounded d-none" style="max-width:40px">`}</div></td>
                <td class="text-center"><input type="checkbox" name="variations[${vi}][is_active]" value="1" class="form-check-input" ${!ex||ex.is_active?'checked':''}></td>`;
            tbody.appendChild(tr);
        });
        document.getElementById('variationsSection').style.display='';
    }

    function cartesian(a){return a.reduce((acc,cur)=>{const r=[];acc.forEach(x=>cur.forEach(y=>r.push([...x,y])));return r},[[]]);}
    window.previewVarImg=function(inp,vi){const img=document.getElementById(`varImgPreview_${vi}`);if(inp.files?.[0]){img.src=URL.createObjectURL(inp.files[0]);img.classList.remove('d-none');const h=inp.closest('td').querySelector('input[name*="existing_image_id"]');if(h)h.remove();}};

    let ei=0;
    document.getElementById('addExtraBtn').addEventListener('click',()=>addExtra());
    function addExtra(n='',p=''){document.getElementById('noExtrasMsg').style.display='none';const c=document.getElementById('extrasContainer');const idx=ei++;const d=document.createElement('div');d.className='d-flex align-items-center gap-2 mb-2';d.innerHTML=`<input type="text" name="extras[${idx}][name]" class="form-control form-control-sm" placeholder="نام" value="${esc(n)}"><input type="number" name="extras[${idx}][price]" class="form-control form-control-sm" style="max-width:120px" placeholder="قیمت" min="0" value="${p}"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.parentElement.remove()"><i class="bi bi-x"></i></button>`;c.appendChild(d);}
    document.getElementById('addGalleryBtn')?.addEventListener('click', function(e) {
        e.preventDefault();
        const fakeBtn = document.createElement('button');
        fakeBtn.setAttribute('data-media-picker', '__gallery__');
        fakeBtn.setAttribute('data-media-type', 'image');
        document.body.appendChild(fakeBtn);
        fakeBtn.click();
        fakeBtn.remove();
    });
    window.addGalleryItem = function(fileId, fileUrl) {
        document.getElementById('noGalleryMsg').style.display='none';
        const c=document.getElementById('galleryContainer');
        const d=document.createElement('div');d.className='d-inline-block position-relative m-1';
        d.innerHTML=`<img src="${fileUrl}" class="rounded" style="width:70px;height:70px;object-fit:cover"><input type="hidden" name="gallery[]" value="${fileId}"><button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 p-0" style="width:18px;height:18px;font-size:.6rem;line-height:1" onclick="this.parentElement.remove()">×</button>`;
        c.appendChild(d);
    };
    function esc(s){const d=document.createElement('div');d.textContent=s||'';return d.innerHTML;}

    // بارگذاری داده‌ها
    ed.attributes.forEach(a=>addAttribute(a.name,a.options));
    if(ed.attributes.length&&ed.variations.length) setTimeout(()=>document.getElementById('generateVariationsBtn').click(),100);
    ed.extras.forEach(e=>addExtra(e.name,e.price));
});
</script>

<?php include BASE_PATH . '/views/admin/partials/media-picker.php'; ?>
