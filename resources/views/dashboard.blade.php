<x-app-layout>
    <h1 class="mb-4">Dashboard</h1>

    <div class="row">

        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">Top Products Donated</div>
                <div class="card-body">
                    <div style="height: 350px;">
                        <canvas id="topProductsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">Low Stock Products 🚨</div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-striped table-hover table-bordered align-middle">
                            <thead class="table-dark sticky-top">
                                <tr>
                                    <th>Product Name</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStock as $product)
                                    <tr>
                                        <td>{{ is_array($product) ? $product['name'] : $product->name }}</td>
                                        <td>
                                            @php
                                                // අඩු තොගය (10 ට අඩු) රතු පැහැයෙන් ඉස්මතු කරයි
                                                $quantity = is_array($product) ? $product['inventory']['quantity'] : $product->inventory->quantity;
                                                $stockClass = $quantity <= 10 ? 'text-bg-danger fw-bold' : 'text-bg-success';
                                            @endphp
                                            <span class="badge {{ $stockClass }} p-2">{{ $quantity }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    ---

    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">Top 5 Donators</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Donator Name</th>
                                    <th>Total Items Donated</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topDonators as $donator)
                                    <tr>
                                        <td>{{ is_array($donator) ? $donator['donator_name'] : $donator->donator->name }}</td>
                                        <td><span class="badge text-bg-secondary p-2">{{ is_array($donator) ? $donator['total'] : $donator->total }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('topProductsChart').getContext('2d');
        const chartData = @json($chartData);
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Total Items Donated (Units)',
                    data: chartData.data,
                    backgroundColor: 'rgba(75, 192, 192, 0.8)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: { 
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Top Donated Products by Volume',
                        font: { size: 16, weight: 'bold' }
                    },
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Quantity Donated'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Product Name'
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>