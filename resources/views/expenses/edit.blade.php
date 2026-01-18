<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Edit Expense
        </h2>
    </x-slot>

    <div class="p-6 max-w-xl mx-auto">

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('expenses.update', $expense) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-1">Category</label>
                <select name="category_id" class="border p-2 w-full">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $expense->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Amount</label>
                <input type="number"
                       name="amount"
                       value="{{ $expense->amount }}"
                       class="border p-2 w-full">
            </div>

            <div class="mb-4">
                <label class="block mb-1">Date</label>
                <input type="date"
                       name="expense_date"
                       value="{{ $expense->expense_date }}"
                       class="border p-2 w-full">
            </div>

            <div class="mb-4">
                <label class="block mb-1">Note</label>
                <textarea name="note"
                          class="border p-2 w-full">{{ $expense->note }}</textarea>
            </div>

            <div class="flex gap-4">
                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Update Expense
                </button>

                <a href="{{ route('expenses.index') }}"
                   class="text-gray-600 px-4 py-2 border rounded">
                    Cancel
                </a>
            </div>
        </form>

    </div>
</x-app-layout>
