@extends('layouts.app')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Tableau de Bord</h1>
        <p>Bienvenue sur votre espace de gestion</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon icon-students">👨‍🎓</div>
            <div class="stat-content">
                <h3>Étudiants</h3>
                <p class="stat-number">{{ $studentCount ?? 0 }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-registrations">📝</div>
            <div class="stat-content">
                <h3>Inscriptions</h3>
                <p class="stat-number">{{ $registrationCount ?? 0 }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-payments">💳</div>
            <div class="stat-content">
                <h3>Paiements de Niveau</h3>
                <p class="stat-number">{{ $paymentCount ?? 0 }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-reports">📊</div>
            <div class="stat-content">
                <h3>Rapports</h3>
                <p class="stat-number">{{ $reportCount ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="dashboard-content">
        <div class="content-section">
            <h2>Diagramme des Statistiques</h2>
            <canvas id="statsChart"></canvas>
        </div>

        <div class="content-section">
            <h2>Activités Récentes</h2>
            <div class="activity-list">
                @forelse($activities ?? [] as $activity)
                    <div class="activity-item">
                        <span class="activity-date">{{ $activity->created_at->format('d/m/Y') }}</span>
                        <p>{{ $activity->description }}</p>
                    </div>
                @empty
                    <p class="empty-message">Aucune activité récente</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('statsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Étudiants', 'Inscriptions', 'Paiements', 'Rapports'],
            datasets: [{
                label: 'Statistiques',
                data: [
                    {{ $studentCount ?? 0 }},
                    {{ $registrationCount ?? 0 }},
                    {{ $paymentCount ?? 0 }},
                    {{ $reportCount ?? 0 }}
                ],
                backgroundColor: ['#667eea', '#764ba2', '#f093fb', '#4facfe'],
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            }
        }
    });
</script>

<style>
    .dashboard-container {
        padding: 2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
    }

    .dashboard-header {
        color: white;
        margin-bottom: 2rem;
    }

    .dashboard-header h1 {
        font-size: 2.5rem;
        margin: 0;
    }

    .dashboard-header p {
        font-size: 1.1rem;
        opacity: 0.9;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 12px rgba(0, 0, 0, 0.15);
    }

    .stat-icon {
        font-size: 2.5rem;
    }

    .stat-content h3 {
        margin: 0 0 0.5rem 0;
        color: #333;
    }

    .stat-number {
        font-size: 1.8rem;
        font-weight: bold;
        color: #667eea;
        margin: 0;
    }

    .dashboard-content {
        background: white;
        border-radius: 10px;
        padding: 2rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .content-section {
        margin-bottom: 2rem;
    }

    .content-section h2 {
        color: #333;
        border-bottom: 2px solid #667eea;
        padding-bottom: 1rem;
    }

    .activity-list {
        list-style: none;
        padding: 0;
    }

    .activity-item {
        padding: 1rem;
        border-left: 4px solid #667eea;
        margin-bottom: 1rem;
        background: #f9f9f9;
        border-radius: 5px;
    }

    .activity-date {
        color: #667eea;
        font-weight: bold;
        font-size: 0.9rem;
    }

    .activity-item p {
        margin: 0.5rem 0 0 0;
        color: #555;
    }

    .empty-message {
        text-align: center;
        color: #999;
        padding: 2rem;
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1rem;
        }

        .dashboard-header h1 {
            font-size: 1.8rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection