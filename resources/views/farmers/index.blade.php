
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            د بزګرانو مدیریت
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow">

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex flex-wrap justify-between items-center gap-4 mb-6">

                    <h3 class="text-xl font-bold">
                        د بزګرانو لېست
                    </h3>

                    <a href="{{ route('farmers.create') }}"
                       class="bg-green-600 text-white px-4 py-2 rounded">
                        نوی بزګر اضافه کړه
                    </a>

                </div>

                <!-- Search Form -->
                <form method="GET" action="{{ route('farmers.index') }}"
                      class="mb-6 flex gap-2">

                    <input
                        type="text"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="د نوم، ټیلیفون یا ایمیل له مخې لټون..."
                        class="border rounded px-4 py-2 w-full"
                    >

                    <button type="submit"
                            class="bg-blue-600 text-white px-5 py-2 rounded">
                        Search
                    </button>

                    <a href="{{ route('farmers.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded">
                        پاکول
                    </a>

                </form>

                <!-- Farmers Table -->
                <div class="overflow-x-auto">

                    <table class="w-full border-collapse border">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-3">شمېره</th>
                                <th class="border p-3">نوم</th>
                                <th class="border p-3">ټیلیفون</th>
                                <th class="border p-3">ایمیل</th>
                                <th class="border p-3">پته</th>
                                <th class="border p-3">عملیات</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($farmers as $farmer)

                                <tr>
                                    <td class="border p-3">
                                        {{ $farmers->firstItem() + $loop->index }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $farmer->name }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $farmer->phone }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $farmer->email }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $farmer->address }}
                                    </td>

                                    <td class="border p-3">
                                        <div class="flex gap-2">

                                            <a href="{{ route('farmers.show', $farmer) }}"
                                               class="bg-blue-500 text-white px-3 py-1 rounded">
                                                کتل
                                            </a>

                                            <a href="{{ route('farmers.edit', $farmer) }}"
                                               class="bg-yellow-500 text-white px-3 py-1 rounded">
                                                سمول
                                            </a>

                                            <form action="{{ route('farmers.destroy', $farmer) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('آیا ډاډه یې چې دا بزګر حذف کړې؟')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="bg-red-600 text-white px-3 py-1 rounded">
                                                    حذف
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center p-6">
                                        هېڅ بزګر ونه موندل شو.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $farmers->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
