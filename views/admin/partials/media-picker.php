<?php
/**
 * مودال انتخاب رسانه — استفاده مستقیم از کامپوننت آپلود
 * include 'admin/partials/media-picker.php'
 * استفاده: data-media-picker="fieldName" data-media-type="image|video"
 */
$ajaxUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/components/upload/ajax_handler.php';
?>

<!-- مودال انتخاب رسانه -->
<div class="modal fade" id="mediaPickerModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title fw-bold"><i class="bi bi-images me-1"></i>انتخاب رسانه</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <ul class="nav nav-pills nav-fill mb-3" role="tablist">
                    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#mpGallery">کتابخانه رسانه</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#mpUpload">آپلود جدید</a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="mpGallery">
                        <div class="d-flex gap-2 mb-3">
                            <input type="text" class="form-control form-control-sm" id="mpSearch" placeholder="جستجو...">
                            <select class="form-select form-select-sm" style="max-width:120px" id="mpTypeFilter">
                                <option value="">همه</option>
                                <option value="image">تصاویر</option>
                                <option value="video">ویدئو</option>
                            </select>
                        </div>
                        <div id="mpGrid" class="row g-2" style="max-height:400px;overflow-y:auto"></div>
                        <div class="text-center mt-2">
                            <button class="btn btn-sm btn-outline-secondary" id="mpLoadMore" style="display:none">بارگذاری بیشتر</button>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="mpUpload">
                        <div id="mpDropZone" class="border border-2 border-dashed rounded-3 p-5 text-center" style="cursor:pointer">
                            <i class="bi bi-cloud-upload display-5 text-muted"></i>
                            <p class="text-muted mt-2 mb-0">بکشید اینجا یا کلیک کنید</p>
                            <input type="file" id="mpFileInput" accept="image/*,video/*" class="d-none">
                        </div>
                        <div id="mpUploadProgress" class="mt-2" style="display:none">
                            <div class="progress"><div class="progress-bar" id="mpUploadBar" style="width:0%"></div></div>
                            <small class="text-muted" id="mpUploadStatus"></small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">انصراف</button>
                <button type="button" class="btn btn-sm btn-primary" id="mpSelectBtn" disabled>
                    <i class="bi bi-check-lg me-1"></i>انتخاب
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.mp-item{cursor:pointer;position:relative;border-radius:8px;overflow:hidden;border:3px solid transparent;transition:.2s}
.mp-item:hover{border-color:#6366f1aa}
.mp-item.selected{border-color:#6366f1}
.mp-item .check{position:absolute;top:4px;right:4px;width:22px;height:22px;border-radius:50%;background:#6366f1;color:#fff;display:none;align-items:center;justify-content:center;font-size:.7rem}
.mp-item.selected .check{display:flex}
.mp-thumb{width:100%;padding-top:100%;position:relative;background:#f3f4f6}
.mp-thumb img,.mp-thumb video,.mp-thumb .mp-icon{position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover}
.mp-thumb .mp-icon{display:flex;align-items:center;justify-content:center;background:#1a1a2e;color:#fff;font-size:1.5rem}
.mp-name{font-size:.65rem;padding:2px 4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
</style>

<script>
window.MediaPicker = (function(){
    const AJAX_URL = '<?= $ajaxUrl ?>';
    let currentField = null;
    let currentType = '';
    let selectedFile = null;
    let currentPage = 1;
    let totalPages = 1;
    let modal = null;
    let csrfToken = '';

    function init() {
        modal = new bootstrap.Modal(document.getElementById('mediaPickerModal'));
        fetchCsrf();

        document.addEventListener('click', e => {
            const btn = e.target.closest('[data-media-picker]');
            if (!btn) return;
            e.preventDefault();
            currentField = btn.dataset.mediaPicker;
            currentType = btn.dataset.mediaType || '';
            selectedFile = null;
            document.getElementById('mpSelectBtn').disabled = true;
            document.getElementById('mpTypeFilter').value = currentType;
            currentPage = 1;
            loadMedia(true);
            modal.show();
        });

        let searchTimer;
        document.getElementById('mpSearch').addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => { currentPage = 1; loadMedia(true); }, 300);
        });
        document.getElementById('mpTypeFilter').addEventListener('change', () => { currentPage = 1; loadMedia(true); });
        document.getElementById('mpLoadMore').addEventListener('click', () => { currentPage++; loadMedia(false); });

        document.getElementById('mpSelectBtn').addEventListener('click', () => {
            if (!selectedFile || !currentField) return;

            if (currentField === '__gallery__') {
                if (typeof window.addGalleryItem === 'function') {
                    window.addGalleryItem(selectedFile.id, selectedFile.file_url);
                }
                modal.hide();
                return;
            }

            const hiddenInput = document.querySelector(`input[name="${currentField}"]`);
            if (hiddenInput) hiddenInput.value = selectedFile.id;

            const preview = document.getElementById(`preview_${currentField}`);
            if (preview) {
                if (selectedFile.file_type === 'image') {
                    preview.innerHTML = `<img src="${selectedFile.file_url}" class="img-fluid rounded" style="max-height:150px">`;
                } else if (selectedFile.file_type === 'video') {
                    preview.innerHTML = `<video src="${selectedFile.file_url}" class="w-100 rounded" style="max-height:150px" controls></video>`;
                }
            }

            const removeBtn = document.getElementById(`remove_${currentField}`);
            if (removeBtn) removeBtn.style.display = '';
            modal.hide();
        });

        // آپلود
        const dropZone = document.getElementById('mpDropZone');
        const fileInput = document.getElementById('mpFileInput');
        dropZone.addEventListener('click', () => fileInput.click());
        dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('border-primary'); });
        dropZone.addEventListener('dragleave', () => dropZone.classList.remove('border-primary'));
        dropZone.addEventListener('drop', e => { e.preventDefault(); dropZone.classList.remove('border-primary'); uploadFile(e.dataTransfer.files[0]); });
        fileInput.addEventListener('change', () => { if (fileInput.files[0]) uploadFile(fileInput.files[0]); fileInput.value = ''; });
    }

    // GET ?action=csrf_token
    async function fetchCsrf() {
        try {
            const res = await fetch(AJAX_URL + '?action=csrf_token');
            const json = await res.json();
            if (json.success) csrfToken = json.data?.token || json.token || '';
        } catch(e) {}
    }

    // GET ?action=list
    async function loadMedia(reset) {
        const grid = document.getElementById('mpGrid');
        if (reset) grid.innerHTML = '<div class="col-12 text-center py-3"><div class="spinner-border spinner-border-sm text-muted"></div></div>';

        const q = document.getElementById('mpSearch').value;
        const t = document.getElementById('mpTypeFilter').value;
        const params = new URLSearchParams({
            action: 'list',
            page: currentPage,
            per_page: 24,
            order_by: 'created_at',
            order_dir: 'DESC',
        });
        if (q) params.set('search', q);
        if (t) params.set('type', t);

        try {
            const res = await fetch(AJAX_URL + '?' + params);
            const json = await res.json();
            if (reset) grid.innerHTML = '';

            if (!json.success) {
                grid.innerHTML = '<div class="col-12 text-center py-4 text-danger">' + (json.message || 'خطا') + '</div>';
                return;
            }

            const files = json.data?.files || json.files || [];
            totalPages = json.data?.pages || json.pages || 1;
            document.getElementById('mpLoadMore').style.display = currentPage < totalPages ? '' : 'none';

            files.forEach(f => {
                const col = document.createElement('div');
                col.className = 'col-4 col-md-3 col-lg-2';
                const isImg = f.file_type === 'image';
                const thumbSrc = f.thumbnail_path || f.thumbnail_url || f.file_url;
                col.innerHTML = `<div class="mp-item" data-fid="${f.id}">
                    <div class="check"><i class="bi bi-check-lg"></i></div>
                    <div class="mp-thumb">${isImg
                        ? `<img src="${thumbSrc}" loading="lazy">`
                        : `<div class="mp-icon"><i class="bi bi-play-circle"></i></div>`
                    }</div>
                    <div class="mp-name">${f.original_name}</div>
                </div>`;

                col.querySelector('.mp-item').addEventListener('click', function() {
                    grid.querySelectorAll('.mp-item').forEach(x => x.classList.remove('selected'));
                    this.classList.add('selected');
                    selectedFile = { id: f.id, file_url: f.file_url, file_type: f.file_type, original_name: f.original_name };
                    document.getElementById('mpSelectBtn').disabled = false;
                });

                grid.appendChild(col);
            });

            if (files.length === 0 && reset) {
                grid.innerHTML = '<div class="col-12 text-center py-4 text-muted">فایلی یافت نشد</div>';
            }
        } catch(e) {
            if (reset) grid.innerHTML = '<div class="col-12 text-center py-4 text-danger">خطا در بارگذاری</div>';
        }
    }

    // POST ?action=upload — فیلد: files, folder, csrf_token
    async function uploadFile(file) {
        const bar = document.getElementById('mpUploadBar');
        const status = document.getElementById('mpUploadStatus');
        document.getElementById('mpUploadProgress').style.display = '';
        bar.style.width = '10%';
        bar.className = 'progress-bar';
        status.textContent = 'در حال آپلود...';

        const fd = new FormData();
        fd.append('files', file);
        fd.append('folder', 'general');
        if (csrfToken) fd.append('csrf_token', csrfToken);

        const xhr = new XMLHttpRequest();
        xhr.open('POST', AJAX_URL + '?action=upload');

        xhr.upload.onprogress = function(e) {
            if (e.lengthComputable) {
                const pct = Math.round((e.loaded / e.total) * 100);
                bar.style.width = pct + '%';
                status.textContent = pct + '%';
            }
        };

        xhr.onload = function() {
            try {
                const json = JSON.parse(xhr.responseText);
                if (json.success && json.data) {
                    status.textContent = '✅ آپلود شد';
                    bar.classList.add('bg-success');
                    selectedFile = {
                        id: json.data.id,
                        file_url: json.data.file_url,
                        file_type: json.data.file_type || 'image',
                        original_name: json.data.original_name || file.name,
                    };
                    document.getElementById('mpSelectBtn').disabled = false;
                    document.querySelector('a[href="#mpGallery"]')?.click();
                    currentPage = 1;
                    loadMedia(true);
                    fetchCsrf();
                } else {
                    status.textContent = '❌ ' + (json.message || 'خطا');
                    bar.classList.add('bg-danger');
                }
            } catch(e) {
                status.textContent = '❌ خطای پاسخ سرور';
                bar.classList.add('bg-danger');
            }
        };

        xhr.onerror = function() {
            status.textContent = '❌ خطای شبکه';
            bar.classList.add('bg-danger');
        };

        xhr.send(fd);

        setTimeout(() => {
            document.getElementById('mpUploadProgress').style.display = 'none';
            bar.style.width = '0%';
            bar.className = 'progress-bar';
            status.textContent = '';
        }, 3000);
    }

    window.removeMediaSelection = function(fieldName) {
        const input = document.querySelector(`input[name="${fieldName}"]`);
        if (input) input.value = '';
        const preview = document.getElementById(`preview_${fieldName}`);
        if (preview) preview.innerHTML = '<i class="bi bi-image display-6 text-muted opacity-25"></i>';
        const removeBtn = document.getElementById(`remove_${fieldName}`);
        if (removeBtn) removeBtn.style.display = 'none';
    };

    document.addEventListener('DOMContentLoaded', init);
    return { loadMedia };
})();
</script>
