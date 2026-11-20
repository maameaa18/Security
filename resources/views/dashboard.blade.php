@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="stat-grid">
        <div class="stat">
            <div class="stat__label">Total scans</div>
            <div class="stat__value">{{ $totalScans }}</div>
        </div>
        <div class="stat">
            <div class="stat__label">Total findings</div>
            <div class="stat__value">{{ $totalFindings }}</div>
        </div>
        <div class="stat">
            <div class="stat__label">Open findings</div>
            <div class="stat__value">{{ $openFindings }}</div>
        </div>
    </div>

    <div class="card">
        <h2 class="card__title">Open findings by severity</h2>
        <div class="stat-grid">
            @foreach (['high', 'medium', 'low'] as $severity)
                <a class="stat stat--link" href="{{ route('findings.index', ['severity' => $severity, 'status' => 'open']) }}">
                    <div class="stat__label"><span class="badge badge--{{ $severity }}">{{ ucfirst($severity) }}</span></div>
                    <div class="stat__value">{{ $openBySeverity[$severity] ?? 0 }}</div>
                </a>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card__head">
            <h2 class="card__title">Recent scans</h2>
            <a class="btn" href="{{ route('scans.create') }}">New scan</a>
        </div>

        @if ($recentScans->isEmpty())
            <p class="muted">No scans yet. Upload a PHP file to run your first scan.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Scan</th>
                        <th>Date</th>
                        <th>Files</th>
                        <th>Findings</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentScans as $scan)
                        <tr>
                            <td><a href="{{ route('scans.show', $scan) }}">Scan #{{ $scan->id }}</a></td>
                            <td>{{ $scan->created_at?->format('d M Y, H:i') }}</td>
                            <td>{{ $scan->scan_files_count }}</td>
                            <td>{{ $scan->status === 'completed' ? $scan->findings_count : '-' }}</td>
                            <td><span class="badge badge--{{ $scan->status }}">{{ ucfirst($scan->status) }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
