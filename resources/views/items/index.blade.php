<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ ('Office Coffee Menu') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Available Perks</h3>
                
                <ul class="divide-y divide-gray-200">
                    @foreach($items as $item)
                        <li class="py-4 flex justify-between">
                            <span>{{ $item->name }}</span>
                            <span class="font-bold">${{ number_format($item->price, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>