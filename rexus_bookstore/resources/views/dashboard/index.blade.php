@extends('layouts.web')

@section('content')
<div class="container py-3">

    <!-- Statistik Cards -->
    <div class="row text-center mb-2 g-3 justify-content-center">
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 bg-primary text-white stat-card">
                <div class="card-body">
                    <h5 class="mb-2 fw-semibold">Total Buku</h5>
                    <h2 class="fw-bold">{{ $totalBooks ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 bg-success text-white stat-card">
                <div class="card-body">
                    <h5 class="mb-2 fw-semibold">Total Kategori</h5>
                    <h2 class="fw-bold">{{ $totalCategories ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 bg-warning text-white stat-card">
                <div class="card-body">
                    <h5 class="mb-2 fw-semibold">Total Penerbit</h5>
                    <h2 class="fw-bold">{{ $totalPublishers ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 bg-danger text-white stat-card">
                <div class="card-body">
                    <h5 class="mb-2 fw-semibold">Total Stok Buku</h5>
                    <h2 class="fw-bold">{{ $totalStock ?? 0 }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Diagram Charts -->
    <div class="row g-3 my-3">
        <!-- Pie Chart -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light fw-semibold text-center">
                    Pie Chart
                </div>
                <div class="card-body">
                    <canvas id="categoryPieChart" height="210"></canvas>
                </div>
            </div>
        </div>

        <!-- Bar Chart -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 ">
                <div class="card-header bg-light fw-semibold text-center">
                    Bar Chart
                </div>
                <div class="card-body">
                    <canvas id="categoryBarChart" height="220"></canvas>
                </div>
            </div>
        </div>

        <!-- Area Chart -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 ">
                <div class="card-header bg-light fw-semibold text-center">
                    Area Chart
                </div>
                <div class="card-body">
                    <canvas id="stockAreaChart" height="220"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const labels = {!! json_encode($chartLabels ?? []) !!};
        const dataValues = {!! json_encode($chartValues ?? []) !!};
        const stockValues = {!! json_encode($chartStockValues ?? []) !!};

        if (labels.length === 0) return;

        // PIE CHART
        new Chart(document.getElementById('categoryPieChart').getContext('2d'), {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: dataValues,
                    backgroundColor: [
                        '#4e79a7', '#f28e2b', '#e15759', '#76b7b2',
                        '#59a14f', '#edc948', '#b07aa1', '#ff9da7',
                        '#9c755f', '#bab0ab'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                    title: { display: true, text: 'Proporsi Buku per Kategori' }
                }
            }
        });

        // BAR CHART
        new Chart(document.getElementById('categoryBarChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Buku',
                    data: dataValues,
                    backgroundColor: '#4e79a7',
                    borderRadius: 5
                }]
            },
            options: {
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: 'Jumlah Buku per Kategori' }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        // AREA CHART
        new Chart(document.getElementById('stockAreaChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Stok Buku',
                    data: stockValues,
                    fill: true,
                    backgroundColor: 'rgba(76, 175, 80, 0.3)',
                    borderColor: '#4caf50',
                    tension: 0.3
                }]
            },
            options: {
                plugins: {
                    title: { display: true, text: 'Total Stok Buku per Kategori' }
                },
                scales: { y: { beginAtZero: true } }
            }
        });
    });
</script>
@endsection
