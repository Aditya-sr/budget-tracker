
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Dashboard
        </h2>
    </x-slot>
    <form method="GET" class="p-6">
        <input type="month" name="month" value="{{ request('month') }}">
        <button class="bg-blue-600 text-white px-3 py-1">Change</button>
    </form>


    @if($budgetExceeded)
        <div class="bg-red-100 text-red-700 p-4 m-6 rounded">
            ⚠️ You have exceeded your monthly budget!
        </div>
    @endif

    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 shadow rounded">
            <h3 class="text-gray-500">Monthly Budget</h3>
            <p class="text-2xl font-bold">₹ {{ $totalBudget }}</p>
        </div>

        <div class="bg-white p-4 shadow rounded">
            <h3 class="text-gray-500">Total Spent</h3>
            <p class="text-2xl font-bold text-red-600">₹ {{ $totalSpent }}</p>
        </div>

        <div class="bg-white p-4 shadow rounded">
            <h3 class="text-gray-500">Remaining</h3>
            <p class="text-2xl font-bold text-green-600">
                ₹ {{ $remaining }}
            </p>
        </div>
    </div>

    <div class="p-6">
        <h3 class="text-lg font-semibold mb-4">Category-wise Spending</h3>

        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 border">Category</th>
                    <th class="p-2 border">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categorySummary as $item)
                    <tr class="{{ $item->limit_exceeded ? 'bg-yellow-100' : '' }}">
                        <td class="p-2 border">
                            {{ $item->category->name ?? 'Deleted Category' }}
                        </td>
                        <td class="p-2 border">
                            ₹ {{ $item->total }}
                            @if($item->limit_exceeded)
                                <span class="text-red-600 font-semibold ml-2">
                                    (Limit Exceeded)
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center p-4">
                            No expenses this month
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6">
        <h3 class="text-lg font-semibold mb-4">
            Category-wise Expense Chart
        </h3>

        <div style="max-width: 500px;">
            <canvas id="expenseChart"></canvas>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('expenseChart');

        if (ctx) {
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        data: @json($chartData),
                    }]
                }
            });
        }
    </script>

</x-app-layout>
