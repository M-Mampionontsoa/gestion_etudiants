@extends('layouts.app')

@section('title', __('messages.students'))

@section('content')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .page-header h2 {
        color: #374151;
        font-size: 24px;
    }

    .search-box {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .search-box input {
        flex: 1;
        max-width: 400px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
    }

    th {
        background: #f9fafb;
        font-weight: 600;
        color: #374151;
    }

    tr:hover {
        background: #f9fafb;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 13px;
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 5px;
        margin-top: 20px;
    }

    .no-data {
        text-align: center;
        padding: 40px;
        color: #6b7280;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: stretch;
        }

        .search-box {
            flex-direction: column;
        }

        .search-box input {
            max-width: 100%;
        }

        table {
            font-size: 14px;
        }

        th, td {
            padding: 8px;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="page-header">
    <h2>{{ __('messages.students') }}</h2>
    <a href="{{ route('students.create') }}" class="btn btn-primary">
        {{ __('messages.add_student') }}
    </a>
</div>

<form method="GET" action="{{ route('students.index') }}" class="search-box">
    <input type="text" 
           name="search" 
           class="form-control" 
           placeholder="{{ __('messages.search_placeholder') }}"
           value="{{ request('search') }}">
    <button type="submit" class="btn btn-primary">{{ __('messages.search') }}</button>
</form>

<div class="table-responsive">
    @if($students->count() > 0)
    <table>
        <thead>
            <tr>
                <th>{{ __('messages.first_name') }}</th>
                <th>{{ __('messages.last_name') }}</th>
                <th>{{ __('messages.email') }}</th>
                <th>{{ __('messages.phone') }}</th>
                <th>{{ __('messages.birth_date') }}</th>
                <th>{{ __('messages.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td>{{ $student->first_name }}</td>
                <td>{{ $student->last_name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone ?? '-' }}</td>
                <td>{{ $student->birth_date ? $student->birth_date->format('d/m/Y') : '-' }}</td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('students.edit', $student) }}" class="btn btn-primary btn-sm">
                            {{ __('messages.edit') }}
                        </a>
                        <form action="{{ route('students.destroy', $student) }}" 
                              method="POST" 
                              onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                {{ __('messages.delete') }}
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination">
        {{ $students->links() }}
    </div>
    @else
    <div class="no-data">
        <p>{{ __('messages.no_students') }}</p>
    </div>
    @endif
</div>
@endsection
