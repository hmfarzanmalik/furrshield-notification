@extends('dashboard.main')

@push('styles')
    <style>
        /* Reuse styles from Snippet 1 */
        .table-modern {
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            font-size: 0.95rem;
        }

        .table-modern thead {
            background: linear-gradient(90deg, #6a11cb, #2575fc);
            color: #fff;
        }

        .table-modern th {
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-modern tbody tr {
            transition: all 0.3s ease;
        }

        .table-modern tbody tr:hover {
            background: #f3f4f6;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .table-modern td,
        .table-modern th {
            vertical-align: middle;
            border: none;
            padding: 12px 15px;
        }

        .badge-status {
            font-weight: 500;
            padding: 0.45em 0.75em;
            border-radius: 12px;
            color: #fff;
            text-transform: capitalize;
        }

        .status-rejected {
            background: linear-gradient(45deg, #bf2020, #ef0101);
        }

        .status-rescheduled {
            background: linear-gradient(45deg, #20bf20, #01ef01);
        }

        .status-completed {
            background: linear-gradient(45deg, #4a69bd, #6a89cc);
        }

        @media (max-width: 768px) {
            .table-responsive {
                overflow-x: auto;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-primary"><i class="bx bx-bell"></i> Notifications</h2>
        </div>

        <div class="table-responsive">
            <table class="table table-modern align-middle text-center">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pet Name</th>
                        <th>Vet</th>
                        <th>Status</th>
                        <th>Notified At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($notifications as $index => $notification)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $notification->pet->name ?? 'N/A' }}</td>
                            <td>{{ $notification->vet->name ?? 'N/A' }}</td>
                            <td>
                                <span class="badge-status 
                                    {{ $notification->status == 'completed' ? 'status-completed' : '' }}
                                    {{ $notification->status == 'rejected' ? 'status-rejected' : '' }}
                                    {{ $notification->status == 'rescheduled' ? 'status-rescheduled' : '' }}">
                                    {{ $notification->status }}
                                </span>
                            </td>
                            <td>{{ $notification->created_at->format('d M, Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No notifications found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
