<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Monthly Budget
        </h2>
    </x-slot>

    <div class="p-6">
        @if(session('success'))
            <div class="text-green-600 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('budget.store') }}">
            @csrf

            <div class="mb-4">
                <label>Month</label>
                <input type="month" name="month"
                       value="{{ $currentMonth }}"
                       class="border p-2 w-full">
            </div>

            <div class="mb-4">
                <label>Total Budget</label>
                <input type="number" name="total_budget"
                       value="{{ $budget->total_budget ?? '' }}"
                       class="border p-2 w-full">
            </div>

            <button class="bg-blue-600 text-white px-4 py-2">
                Save Budget
            </button>
        </form>
    </div>
</x-app-layout>
