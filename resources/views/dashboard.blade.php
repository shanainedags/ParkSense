<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Parking Lot Monitor
        </h2>
    </x-slot>

    <div class="py-8 px-6">

        {{-- Stats --}}
        <div class="grid grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow p-5 text-center">
                <p class="text-gray-500 text-sm">Total Slots</p>
                <p class="text-3xl font-bold text-gray-800">12</p>
            </div>
            <div class="bg-green-50 rounded-xl shadow p-5 text-center">
                <p class="text-green-600 text-sm">Available</p>
                <p class="text-3xl font-bold text-green-600">7</p>
            </div>
            <div class="bg-red-50 rounded-xl shadow p-5 text-center">
                <p class="text-red-500 text-sm">Occupied</p>
                <p class="text-3xl font-bold text-red-500">5</p>
            </div>
        </div>

        {{-- Parking Slots Grid --}}
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Slot Status</h3>
        <div class="grid grid-cols-4 gap-4">

            @php
                $slots = [
                    ['id' => 1, 'occupied' => true],
                    ['id' => 2, 'occupied' => false],
                    ['id' => 3, 'occupied' => false],
                    ['id' => 4, 'occupied' => true],
                    ['id' => 5, 'occupied' => false],
                    ['id' => 6, 'occupied' => true],
                    ['id' => 7, 'occupied' => false],
                    ['id' => 8, 'occupied' => true],
                    ['id' => 9, 'occupied' => false],
                    ['id' => 10, 'occupied' => true],
                    ['id' => 11, 'occupied' => false],
                    ['id' => 12, 'occupied' => false],
                ];
            @endphp

            @foreach($slots as $slot)
                <div class="rounded-xl shadow p-4 text-center border-2
                    {{ $slot['occupied'] ? 'bg-red-100 border-red-400' : 'bg-green-100 border-green-400' }}">

                    <p class="text-sm font-semibold text-gray-600 mb-2">Slot {{ $slot['id'] }}</p>

                    @if($slot['occupied'])
                        {{-- Flashing red eye/indicator for occupied --}}
                        <div class="flex justify-center items-center mb-2">
                            <span class="animate-ping inline-block w-5 h-5 rounded-full bg-red-500 opacity-75"></span>
                        </div>
                        <span class="text-xs text-red-600 font-semibold">OCCUPIED</span>
                    @else
                        <div class="flex justify-center items-center mb-2">
                            <span class="inline-block w-5 h-5 rounded-full bg-green-500"></span>
                        </div>
                        <span class="text-xs text-green-600 font-semibold">AVAILABLE</span>
                    @endif

                </div>
            @endforeach

        </div>
    </div>
</x-app-layout>