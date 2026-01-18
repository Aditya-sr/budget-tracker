<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Categories
        </h2>
    </x-slot>

    <div class="p-6">

        @if(session('success'))
            <div class="text-green-600 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Add Category Form -->
        <form method="POST" action="{{ route('categories.store') }}" class="mb-6">
            @csrf

            <div class="mb-3">
                <label>Category Name</label>
                <input type="text" name="name" class="border p-2 w-full">
            </div>

            <div class="mb-3">
                <label>Monthly Limit (optional)</label>
                <input type="number" name="monthly_limit" class="border p-2 w-full">
            </div>

            <button class="bg-blue-600 text-white px-4 py-2">
                Add Category
            </button>
        </form>

        <!-- Category List -->
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 border">Name</th>
                    <th class="p-2 border">Monthly Limit</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td class="p-2 border">{{ $category->name }}</td>
                        <td class="p-2 border">
                            {{ $category->monthly_limit ?? 'No limit' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center p-4">
                            No categories added yet
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</x-app-layout>
