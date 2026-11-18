@extends('layouts.app')

@section('title', 'Findings')

@section('content')
    <div class="card">
        <form class="filters" method="GET" action="{{ route('findings.index') }}">
            <label>
                Severity
                <select name="severity">
                    <option value="">All</option>
                    @foreach (\App\Models\Finding::SEVERITIES as $severity)
                        <option value="{{ $severity }}" @selected(($filters['severity'] ?? '') === $severity)>{{ ucfirst($severity) }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                Status
                <select name="status">
                    <option value="">All</option>
                    @foreach (\App\Models\Finding::STATUSES as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </label>
            <button class="btn btn--small" type="submit">Filter</button>
        </form>
    </div>

    <div class="card">
        @if ($findings->isEmpty())
            <p class="muted">No findings match.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Severity</th>
                        <th>Finding</th>
                        <th>File</th>
                        <th>Line</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($findings as $finding)
                        <tr>
                            <td><span class="badge badge--{{ $finding->severity }}">{{ ucfirst($finding->severity) }}</span></td>
                            <td>
                                <a href="{{ route('scans.show', $finding->scanFile->scan_id) }}">{{ $finding->title }}</a>
                            </td>
                            <td>{{ $finding->scanFile->original_filename }}</td>
                            <td>{{ $finding->line_number ?? '-' }}</td>
                            <td>@include('partials.finding-status', ['finding' => $finding])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @include('partials.pager', ['paginator' => $findings])
        @endif
    </div>
@endsection
