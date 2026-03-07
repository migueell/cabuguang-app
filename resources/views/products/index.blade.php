<x-layout>
    <x-slot name="heading">
        Products List
    </x-slot>
<div class="table-responsive mt-4">
    <x-table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Category</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product['id'] }}</td>
                    <td>{{ $product['name'] }}</td>
                    <td>{{ $product['category'] }}</td>
                </tr>
            {{-- @empty
                <tr>
                    <td colspan="3" class="text-center">No products found</td>
                </tr> --}}
            @endforeach
        </tbody>
    </x-table>
</div>
</x-layout>
{{-- <h1>Tasks</h1>
<ul>
    @foreach($tasks as $task)
        <li>{{ $task }}</li>
    @endforeach
</ul>

<p>Global Variable: {{ $SharedVariable }}</p>
<p>Product Key: {{ $productKey }}</p> --}}