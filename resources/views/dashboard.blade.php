@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- SAMPLE DATA: replace with real database values later --}}
    <div class="cards">

        <div class="card">
            <div class="card__label">Total Scans</div>
            <div class="card__value">24</div>
        </div>

        <div class="card">
            <div class="card__label">Vulnerabilities Found</div>
            <div class="card__value">68</div>
        </div>

        <div class="card card--high">
            <div class="card__label">High Severity</div>
            <div class="card__value">9</div>
        </div>

        <div class="card">
            <div class="card__label">Scans This Week</div>
            <div class="card__value">5</div>
        </div>

    </div>

    {{-- SAMPLE DATA: replace with real scans later --}}
    <section class="panel">
        <h2 class="panel__title">Recent Scans</h2>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Scan</th>
                        <th>Files</th>
                        <th>Findings</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Login module</td>
                        <td>4</td>
                        <td>7</td>
                        <td><span class="badge badge--completed">Completed</span></td>
                        <td>18 Nov 2026, 10:42</td>
                    </tr>
                    <tr>
                        <td>Payment API</td>
                        <td>9</td>
                        <td>—</td>
                        <td><span class="badge badge--running">Running</span></td>
                        <td>18 Nov 2026, 09:15</td>
                    </tr>
                    <tr>
                        <td>Admin panel</td>
                        <td>6</td>
                        <td>—</td>
                        <td><span class="badge badge--failed">Failed</span></td>
                        <td>17 Nov 2026, 16:30</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

@endsection