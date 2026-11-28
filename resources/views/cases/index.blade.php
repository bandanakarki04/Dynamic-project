@extends('layouts.app')

@section('title', 'Cases')

@section('content')

<h2>Cases</h2>

<p>
    <a href="{{ url('/cases/create') }}">Add Case</a>
</p>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>Client</th>
            <th>Problem</th>
            <th>Solution</th>
            <th>KPI</th>
            <th>Notes</th>
        </tr>
    </thead>
    <tbody>
        @forelse($cases as $case)
            <tr>
                <td>{{ $case->client_name }}</td>
                <td>{{ $case->problem?->name }}</td>
                <td>{{ $case->solution?->name }}</td>
                <td>{{ $case->kpi?->name }}</td>
                <td>{{ $case->notes }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No cases found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection