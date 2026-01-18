<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Expenses
        </h2>
    </x-slot>

    <div class="p-6">

        @if(session('success'))
            <div class="text-green-600 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Add Expense Form -->
        <form method="POST" action="{{ route('expenses.store') }}" class="mb-6">
            @csrf

            <div class="mb-3">
                <label>Category</label>
                <select name="category_id" class="border p-2 w-full">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Amount</label>
                <input type="number" name="amount" class="border p-2 w-full">
            </div>

            <div class="mb-3">
                <label>Date</label>
                <input type="date" name="expense_date" class="border p-2 w-full">
            </div>

            <div class="mb-3">
                <label>Note (optional)</label>
                <textarea name="note" class="border p-2 w-full"></textarea>
            </div>

            <button class="bg-blue-600 text-white px-4 py-2">
                Add Expense
            </button>
        </form>

        <!-- Expense List -->
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 border">Date</th>
                    <th class="p-2 border">Category</th>
                    <th class="p-2 border">Amount</th>
                    <th class="p-2 border">Note</th>
                    <th class="p-2 border">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($expenses as $expense)
                    <tr>
                        <td class="p-2 border">{{ $expense->expense_date }}</td>
                        <td class="p-2 border">{{ $expense->category->name }}</td>
                        <td class="p-2 border">₹ {{ $expense->amount }}</td>
                        <td class="p-2 border">{{ $expense->note ?? '-' }}</td>

                        <td class="p-2 border">
                            <a href="{{ route('expenses.edit', $expense) }}"
                               class="text-blue-600 mr-2">
                                Edit
                            </a>

                            <form action="{{ route('expenses.destroy', $expense) }}"
                                  method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600"
                                        onclick="return confirm('Delete expense?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center p-4">
                            No expenses added yet
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>



    </div>
</x-app-layout>
