@extends('layouts.app')

@section('title', 'Scan History')

@section('content')
    <div class="card">
        <div class="card__head">
            <h2 class="card__title">Your scans</h2>
            <a class="btn" href="{{ route('scans.create') }}">New scan</a>
        </div>

        @if ($scans->isEmpty())
            <p class="muted">No scans yet.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Scan</th>
                        <th>Date</th>
                        <th>Files</th>
                        <th>Findings</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($scans as $scan)
                        <tr>
                            <td><a href="{{ route('scans.show', $scan) }}">Scan #{{ $scan->id }}</a></td>
                            <td>{{ $scan->created_at?->format('d M Y, H:i') }}</td>
                            <td>{{ $scan->scan_files_count }}</td>
                            <td>{{ $scan->status === 'completed' ? $scan->findings_count : '-' }}</td>
                            <td><span class="badge badge--{{ $scan->status }}">{{ ucfirst($scan->status) }}</span></td>
                            <td class="table__actions">
                                <form method="POST" action="{{ route('scans.destroy', $scan) }}"
                                      onsubmit="return confirm('Delete this scan and its findings? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn--danger btn--small" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @include('partials.pager', ['paginator' => $scans])
        @endif
    </div>
@endsection
