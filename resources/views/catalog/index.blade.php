@extends('layouts.app')
@section('title', 'Product Catalog')
@section('content')
<style>
    .catalog-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:16px}
    .catalog-card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:18px;color:inherit;text-decoration:none;transition:transform .15s,box-shadow .15s}
    .catalog-card:hover{transform:translateY(-3px);box-shadow:0 8px 22px rgba(24,40,58,.1)}
    .catalog-card h2{font-size:18px;margin:12px 0 6px}
    .catalog-price{font-size:21px;font-weight:bold;color:var(--red);margin-top:16px}
    .catalog-meta{display:flex;justify-content:space-between;color:#718091;font-size:13px}
    .catalog-search{max-width:380px}
    .stock-low{color:#a9292d;font-weight:bold}
</style>
<div class="top">
    <div><h1>Product Catalog</h1><small>Products are loaded directly from the products API.</small></div>
    @if(auth()->user()?->role === 'manager')
        <a class="btn btn-primary" href="{{ route('products.index') }}">Manage Products</a>
    @endif
</div>
<div class="card" style="margin-bottom:16px">
    <div class="field catalog-search">
        <label for="catalog-search">Search products</label>
        <input id="catalog-search" type="search" placeholder="Name, category, or barcode">
    </div>
</div>
<p id="catalog-status" role="status">Loading products...</p>
<div id="catalog-grid" class="catalog-grid"></div>
<script>
(() => {
    const apiUrl = @json(url('/api/products'), JSON_UNESCAPED_SLASHES);
    const detailsUrl = @json(url('/catalog'), JSON_UNESCAPED_SLASHES);
    const grid = document.getElementById('catalog-grid');
    const status = document.getElementById('catalog-status');
    const search = document.getElementById('catalog-search');
    let products = [];

    function renderProducts() {
        const query = search.value.trim().toLocaleLowerCase();
        const filtered = products.filter((product) =>
            [product.name, product.category, product.barcode]
                .filter(Boolean)
                .some((value) => String(value).toLocaleLowerCase().includes(query))
        );

        grid.replaceChildren();
        if (filtered.length === 0) {
            status.textContent = products.length ? 'No products match your search.' : 'No products are currently available.';
            return;
        }

        status.textContent = `Products: ${filtered.length}`;
        filtered.forEach((product) => {
            const card = document.createElement('a');
            card.className = 'catalog-card';
            card.href = `${detailsUrl}/${encodeURIComponent(product.id)}`;

            const meta = document.createElement('div');
            meta.className = 'catalog-meta';
            const category = document.createElement('span');
            category.className = 'badge';
            category.textContent = product.category;
            const stock = document.createElement('span');
            stock.className = Number(product.stock_kg) <= 5 ? 'stock-low' : '';
            stock.textContent = `${product.stock_kg} kg`;
            meta.append(category, stock);

            const name = document.createElement('h2');
            name.textContent = product.name;
            const barcode = document.createElement('small');
            barcode.textContent = product.barcode ? `Barcode: ${product.barcode}` : 'No barcode';
            const price = document.createElement('div');
            price.className = 'catalog-price';
            price.textContent = `${Number(product.price_per_kg).toFixed(2)} JOD / kg`;

            card.append(meta, name, barcode, price);
            grid.append(card);
        });
    }

    search.addEventListener('input', renderProducts);
    fetch(apiUrl, { headers: { Accept: 'application/json' } })
        .then((response) => {
            if (!response.ok) throw new Error('Could not load products from the server.');
            return response.json();
        })
        .then((data) => {
            if (!Array.isArray(data)) throw new Error('The products response is invalid.');
            products = data;
            renderProducts();
        })
        .catch((error) => {
            status.textContent = error.message || 'An error occurred while loading products.';
        });
})();
</script>
@endsection
