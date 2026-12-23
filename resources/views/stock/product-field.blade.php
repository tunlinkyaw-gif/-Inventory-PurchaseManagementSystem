<select name="product_id" class="block w-full rounded" required>
    <option value="">Product</option>
    @foreach ($products as $product)
        <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->current_quantity }} in stock)</option>
    @endforeach
</select>
