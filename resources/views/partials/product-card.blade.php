@php
    $variant = $product->primaryVariant();
    $inStock = $product->totalStock() > 0;
    $colors = $product->activeVariants->unique('color')->take(5);
    $layoutsText = $product->activeVariants->pluck('layout')->unique()->implode(' · ');
    $wireless = $product->activeVariants->contains('connection_type', '3 Mode');
@endphp
<div class="kk-card">
    <div class="kk-badges">
        @if ($product->is_featured)<span class="kk-badge hot"><i class="bi bi-fire"></i> Nổi bật</span>@endif
        @unless ($inStock)<span class="kk-badge out">Hết hàng</span>@endunless
    </div>
    <div class="thumb">
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" width="400" height="160">
    </div>
    <div class="body">
        <span class="brand">{{ $product->brand->name }}</span>
        <a href="{{ route('products.show', $product) }}" class="name">{{ $product->name }}</a>
        <div class="d-flex flex-wrap gap-1 mb-2">
            <span class="kk-chip">{{ $layoutsText }}</span>
            <span class="kk-chip"><i class="bi {{ $wireless ? 'bi-wifi' : 'bi-usb-symbol' }}"></i>{{ $wireless ? 'Không dây' : 'Có dây' }}</span>
        </div>
        <div class="swatches">
            @foreach ($colors as $c)
                <span style="background: {{ $c->color_hex }}" title="{{ $c->color }}"></span>
            @endforeach
        </div>
        <div class="mt-auto">
            @if ($variant)
                <span class="kk-price">{{ vnd($product->minPrice()) }}</span>
            @endif
        </div>
    </div>
</div>
