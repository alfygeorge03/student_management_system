<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="grid grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-2xl shadow-lg">
        <h2 class="text-xl font-bold">Students</h2>
        <p class="text-4xl text-blue-600">500</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-lg">
        <h2 class="text-xl font-bold">Teachers</h2>
        <p class="text-4xl text-green-600">40</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-lg">
        <h2 class="text-xl font-bold">Attendance</h2>
        <p class="text-4xl text-red-600">92%</p>
    </div>

</div>
            </div>
        </div>
    </div>
</x-app-layout>
