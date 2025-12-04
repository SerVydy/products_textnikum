<div class="container m-auto">
    <div class="container m-auto flex justify-between">
        <select class="border py-1" wire:model.live='searchCategory' wire:change='updateSearch'>
            <option value="%%" selected>All category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        <input type="text" wire:model.live='search' wire:keyup='updateSearch' placeholder="Search" class="border">
    </div>

    @if (count($products) > 0)
        <table class="w-full">
            <thead class="w-full">
                <tr class="bg-gray-800 text-white w-full text-left">
                    <th class="py-2">id</th>
                    <th wire:click='updateSort("name")' class="cursor-pointer
                    @if($orderByFormat == 'desc' and $orderByField == 'name')
                        text-red-400
                    @else
                        text-green-400
                    @endif
                    ">name</th>
                    <th wire:click='updateSort("price")' class="cursor-pointer
                    @if($orderByFormat == 'desc' and $orderByField == 'price')
                        text-red-400
                    @else
                        text-green-400
                    @endif
                    ">price</th>
                    <th>category</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr wire:key='{{ $product->id  }}' class="even:bg-gray-100 hover:bg-gray-600 hover:text-white w-full">
                        <td class="py-2">{{ $product->id }}</td>
                        <td x-data="{ active: true}">

                            <button class="border" x-on:click="active = !active">active</button>

                            <span x-show="active">{{ $product->name }}</span>

                            <input x-show="!active" type="text" value="{{ $product->name }}" class="border" x-ref="name_{{ $product->id }}">
                            <button x-show="!active" x-on:click="active = true; $wire.save({{ $product->id }}, $refs.name_{{ $product->id }}.value )" class="bg-green-600">Save</button>
                        </td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->category->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        Not Found
    @endif

    {{ $products->links() }}
</div>
