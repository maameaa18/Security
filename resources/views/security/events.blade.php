@extends('layouts.app')
@section('title', 'Security events')
@section('content')
<div class="page-heading"><div><p class="eyebrow">AUDIT TRAIL</p><h2 class="dashboard-heading">Security events</h2><p class="dashboard-subtitle">A private record of sign-ins, uploads and scan activity.</p></div></div>
<article class="admin-panel recent-panel"><div class="panel-heading"><div><p class="eyebrow">ACCOUNT ACTIVITY</p><h3>Your activity</h3></div></div>@if ($events->isEmpty())<p class="empty-state">No activity yet.</p>@else<div class="table-wrap"><table class="table"><thead><tr><th>Activity</th><th>IP address</th><th>Date UTC</th></tr></thead><tbody>@foreach ($events as $event)<tr><td>{{ $event->event_type }}</td><td>{{ $event->ip_address ?? 'Background worker' }}</td><td>{{ $event->created_at?->format('d M Y, H:i:s') }}</td></tr>@endforeach</tbody></table></div>@include('partials.pager', ['paginator' => $events])@endif</article>
@endsection
