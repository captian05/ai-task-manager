@extends('layout.app')

@section('content')

<div class="max-w-7xl mx-auto">

    <h1 class="text-3xl font-bold mb-6">Dashboard</h1>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        <div class="bg-white shadow rounded-xl p-6">
            <h2 class="text-gray-500 text-sm">Total Tasks</h2>
            <p class="text-2xl font-bold mt-2">{{ $data['total'] }}</p>
        </div>

        <div class="bg-green-100 shadow rounded-xl p-6">
            <h2 class="text-green-600 text-sm">Completed</h2>
            <p class="text-2xl font-bold mt-2">{{ $data['completed'] }}</p>
        </div>

        <div class="bg-yellow-100 shadow rounded-xl p-6">
            <h2 class="text-yellow-600 text-sm">Pending</h2>
            <p class="text-2xl font-bold mt-2">{{ $data['pending'] }}</p>
        </div>

        <div class="bg-red-100 shadow rounded-xl p-6">
            <h2 class="text-red-600 text-sm">High Priority</h2>
            <p class="text-2xl font-bold mt-2">{{ $data['high_priority'] }}</p>
        </div>

    </div>

    <!-- Chart -->
    <div class="bg-white shadow rounded-xl p-6">
        <h2 class="text-lg font-semibold mb-4">Task Overview</h2>
        <canvas id="taskChart"></canvas>
    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('taskChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Total', 'Completed', 'Pending', 'High Priority'],
            datasets: [{
                label: 'Tasks',
                data: [
                    {{ $data['total'] }},
                    {{ $data['completed'] }},
                    {{ $data['pending'] }},
                    {{ $data['high_priority'] }}
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

@endsection