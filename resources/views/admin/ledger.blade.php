@extends('components.mylayouts.layout-default')

@section('content')
<div class="container" style="margin-top: 50px;">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">📝 Loyalty Points Ledger</h4>
                    <span class="badge bg-primary">{{ $ledgers->count() }} Total Transactions</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th class="text-center">Points</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ledgers as $entry)
                                    <tr>
                                        <td class="text-muted">#{{ $entry->Ledger_ID }}</td>
                                        <td class="fw-bold">
                                            {{ $entry->user->Firstname ?? 'System' }} {{ $entry->user->Lastname ?? '' }}
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-info text-dark">
                                                {{ $entry->Activity_Type }}
                                            </span>
                                        </td>
                                        <td class="small">{{ $entry->Description }}</td>
                                        <td class="text-center fw-bold {{ $entry->Points_Change >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ $entry->Points_Change >= 0 ? '+' : '' }}{{ $entry->Points_Change }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            No loyalty transactions have been recorded yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">&larr; Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>
@endsection
