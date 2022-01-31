<table>
    <tr>
        <th>Product SKU</th>
    </tr>
    @foreach ($products as $item)
    <tr>
        <td>{{ $item->product_id }}</td>
    </tr>
        
    @endforeach
</table>