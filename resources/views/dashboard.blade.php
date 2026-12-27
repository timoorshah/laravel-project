
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Agriculture Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3>Total Farmers</h3>
                    <p class="text-3xl font-bold text-green-600">
                        {{ $totalFarmers }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3>Total Crops</h3>
                    <p class="text-3xl font-bold text-green-600">
                        {{ $totalCrops }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3>Total Fields</h3>
                    <p class="text-3xl font-bold text-green-600">
                        {{ $totalFields }}
                    </p>
                </div>

            </div>

            <div class="bg-white p-6 rounded-lg shadow mt-8">
                <h3 class="text-xl font-bold mb-4">
                    Agriculture Statistics
                </h3>

                <div style="height:350px;">
                    <canvas id="agricultureChart"></canvas>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            const ctx = document.getElementById('agricultureChart');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Farmers', 'Crops', 'Fields'],
                    datasets: [{
                        label: 'Total Records',
                        data: [
                            {{ $totalFarmers }},
                            {{ $totalCrops }},
                            {{ $totalFields }}
                        ],
                        backgroundColor: [
                            '#16a34a',
                            '#2563eb',
                            '#eab308'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        </script>
    @endpush

</x-app-layout>
