<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Inventor.Me
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-600 text-sm">Total Barang</h3>
                    <p class="text-3xl font-bold mt-2">{{ $totalBarang }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-600 text-sm">Barang Masuk (bulan ini)</h3>
                    <p class="text-3xl font-bold mt-2">{{ $barangMasuk }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-600 text-sm">Barang Keluar (bulan ini)</h3>
                    <p class="text-3xl font-bold mt-2">{{ $barangKeluar }}</p>
                </div>

            </div>

            <!-- Chart Section -->
            <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-800 font-semibold mb-4">Grafik Barang Masuk</h3>
                    <canvas id="chartIn"></canvas>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-800 font-semibold mb-4">Grafik Barang Keluar</h3>
                    <canvas id="chartOut"></canvas>
                </div>

            </div>

        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const chartIn = new Chart(document.getElementById('chartIn'), {
            type: 'line',
            data: {
                labels: @json($bulan),
                datasets: [{
                    label: 'Barang Masuk',
                    data: @json($grafikMasuk),
                    borderWidth: 2,
                }]
            }
        });

        const chartOut = new Chart(document.getElementById('chartOut'), {
            type: 'line',
            data: {
                labels: @json($bulan),
                datasets: [{
                    label: 'Barang Keluar',
                    data: @json($grafikKeluar),
                    borderWidth: 2,
                }]
            }
        });
    </script>

</x-app-layout>
