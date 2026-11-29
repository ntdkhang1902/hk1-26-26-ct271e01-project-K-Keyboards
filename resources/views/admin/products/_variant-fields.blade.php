{{-- Truong nhap cho phien ban; $v la KeyboardVariant (moi hoac co san) --}}
@php $creating = ! $v->exists; @endphp
<div class="row g-2">
    <div class="col-md-3">
        <label class="form-label small">SKU</label>
        <input class="form-control form-control-sm" name="sku" value="{{ $v->sku }}" required maxlength="60">
    </div>
    <div class="col-md-3">
        <label class="form-label small">Màu sắc</label>
        <input class="form-control form-control-sm" name="color" value="{{ $v->color }}" required maxlength="60" placeholder="Đen Carbon">
    </div>
    <div class="col-3 col-md-1">
        <label class="form-label small">Màu vỏ</label>
        <input type="color" class="form-control form-control-sm form-control-color w-100" name="color_hex" value="{{ $v->color_hex ?? '#2b2d42' }}">
    </div>
    <div class="col-3 col-md-1">
        <label class="form-label small">Keycap</label>
        <input type="color" class="form-control form-control-sm form-control-color w-100" name="keycap_hex" value="{{ $v->keycap_hex ?? '#f1f1f1' }}">
    </div>
    <div class="col-3 col-md-2">
        <label class="form-label small">Layout</label>
        <select class="form-select form-select-sm" name="layout">
            @foreach ($layouts as $l)<option @selected($v->layout === $l)>{{ $l }}</option>@endforeach
        </select>
    </div>
    <div class="col-3 col-md-2">
        <label class="form-label small">Kết nối</label>
        <select class="form-select form-select-sm" name="connection_type">
            @foreach ($connections as $c)<option @selected($v->connection_type === $c)>{{ $c }}</option>@endforeach
        </select>
    </div>
    <div class="col-6 col-md-2">
        <label class="form-label small">Giá bán</label>
        <input type="number" class="form-control form-control-sm" name="price" value="{{ $v->price }}" min="0" step="1000" required>
    </div>
    <div class="col-6 col-md-2">
        <label class="form-label small">Giá vốn</label>
        <input type="number" class="form-control form-control-sm" name="cost_price" value="{{ $v->cost_price }}" min="0" step="1000" required>
    </div>
    <div class="col-6 col-md-2">
        <label class="form-label small">Tồn kho</label>
        @if ($creating)
            <input type="number" class="form-control form-control-sm" name="stock" value="0" min="0" required>
        @else
            <input class="form-control form-control-sm" value="{{ $v->stock }}" disabled title="Điều chỉnh qua Kho hàng">
        @endif
    </div>
    <div class="col-md-2">
        <label class="form-label small">Pin (riêng)</label>
        <input class="form-control form-control-sm" name="specs[battery]" value="{{ $v->specs['battery'] ?? '' }}" placeholder="Theo sản phẩm">
    </div>
    <div class="col-md-2">
        <label class="form-label small">Ảnh riêng</label>
        <input type="file" class="form-control form-control-sm" name="image" accept=".jpg,.jpeg,.png,.webp">
    </div>
    <div class="col-12 d-flex align-items-center gap-3">
        <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="va-{{ $v->id ?? 'new' }}" @checked($v->is_active ?? true)>
            <label class="form-check-label small" for="va-{{ $v->id ?? 'new' }}">Đang bán</label>
        </div>
        <button class="btn btn-primary btn-sm ms-auto">{{ $creating ? 'Thêm phiên bản' : 'Lưu phiên bản' }}</button>
    </div>
</div>
