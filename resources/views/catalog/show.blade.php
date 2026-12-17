@extends('layouts.app')
@section('title', 'Product Details')
@section('content')
<style>
    .detail-card{max-width:760px;margin:auto}
    .detail-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:14px}
    .detail-heading h1{margin:0 0 8px}
    .detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-top:22px}
    .detail-field{padding:16px;border:1px solid var(--line);border-radius:10px;background:#fff}
    .detail-field small{display:block;color:#718091;margin-bottom:8px}
    .detail-field strong{font-size:18px}
    @media(max-width:600px){.detail-grid{grid-template-columns:1fr}}
</style>
<div class="top">
    <a class="btn btn-light" href="{{ route('catalog.index') }}">Back to products</a>
    @if(auth()->user()?->role === 'manager')
        <a id="edit-product" class="btn btn-primary" href="{{ route('products.index') }}">Manage Products</a>
    @endif
</div>
<p id="detail-status" role="status">Loading product details...</p>
<section id="detail-card" class="card detail-card" hidden></section>
<script>
(() => {
    const apiUrl = @json(url('/api/products/' . $productId), JSON_UNESCAPED_SLASHES);
    const status = document.getElementById('detail-status');
    const card = document.getElementById('detail-card');

    function addField(label, value) {
        const field = document.createElement('div');
        field.className = 'detail-field';
        const caption = document.createElement('small');
        caption.textContent = label;
        const content = document.createElement('strong');
        content.textContent = value === null || value === '' ? 'Not available' : String(value);
        field.append(caption, content);
        return field;
    }

    fetch(apiUrl, { headers: { Accept: 'application/json' } })
        .then((response) => {
            if (response.status === 404) throw new Error('The requested product was not found.');
            if (!response.ok) throw new Error('Could not load product details from the server.');
            return response.json();
        })
        .then((product) => {
            if (!product || !product.id) throw new Error('The product details response is invalid.');

            const heading = document.createElement('div');
            heading.className = 'detail-heading';
            const title = document.createElement('div');
            const name = document.createElement('h1');
            name.textContent = product.name;
            const category = document.createElement('span');
            category.className = 'badge';
            category.textContent = product.category;
            title.append(name, category);
            heading.append(title);

            const details = document.createElement('div');
            details.className = 'detail-grid';
            details.append(
                addField('Price per kilogram', `${Number(product.price_per_kg).toFixed(2)} JOD`),
                addField('Current stock', `${product.stock_kg} kg`),
                addField('Low-stock threshold', `${product.minimum_stock_kg} kg`),
                addField('Barcode', product.barcode),
                addField('Product ID', product.id),
                addField('Date added', product.created_at ? new Date(product.created_at).toLocaleDateString('en') : null)
            );

            card.replaceChildren(heading, details);
            card.hidden = false;
            status.textContent = 'Product details loaded from the API.';
        })
        .catch((error) => {
            status.textContent = error.message || 'An error occurred while loading product details.';
        });
})();
</script>
@endsection
