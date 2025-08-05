<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Order Management Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .status-paid { color: #28a745; font-weight: bold; }
    .status-failed { color: #dc3545; font-weight: bold; }
    .status-pending { color: #ffc107; font-weight: bold; }
    .pagination {
        font-size: 14px;
    }
    .pagination .page-link {
        padding: 0.375rem 0.75rem;
    }
    .pagination .page-item.disabled .page-link {
        color: #6c757d;
    }
    .pagination-sm .page-link {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    .pagination-sm .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
    }
</style>
</head>
<body>
    <div class="container-fluid mt-4">
        <h1 class="mb-4">Admin Order Management Dashboard</h1>

        <!-- Search Filters -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Search Filters</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.orders') }}">
                    <div class="row">
                        <div class="col-md-2">
                            <label>Order ID</label>
                            <input type="number" name="order_id" class="form-control" value="{{ request('order_id') }}" placeholder="Order ID">
                        </div>
                        <div class="col-md-3">
                            <label>User Email</label>
                            <input type="text" name="user_email" class="form-control" value="{{ request('user_email') }}" placeholder="Enter email or part of email">
                        </div>
                        <div class="col-md-2">
                            <label>Payment Status</label>
                            <select name="payment_status" class="form-control">
                                <option value="">All Status</option>
                                <option value="Paid" {{ request('payment_status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                                <option value="Failed" {{ request('payment_status') == 'Failed' ? 'selected' : '' }}>Failed</option>
                                <option value="Pending" {{ request('payment_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Order Type</label>
                            <select name="order_type" class="form-control">
                                <option value="">All Types</option>
                                <option value="Learning Workshops" {{ request('order_type') == 'Learning Workshops' ? 'selected' : '' }}>Learning Workshops</option>
                                <option value="Ongoing Classes" {{ request('order_type') == 'Ongoing Classes' ? 'selected' : '' }}>Ongoing Classes</option>
                                <option value="Custom Enrollments" {{ request('order_type') == 'Custom Enrollments' ? 'selected' : '' }}>Custom Enrollments</option>
                                <option value="Assessment Tests" {{ request('order_type') == 'Assessment Tests' ? 'selected' : '' }}>Assessment Tests</option>
                                <option value="Coding Challenges" {{ request('order_type') == 'Coding Challenges' ? 'selected' : '' }}>Coding Challenges</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-1">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5>Orders List ({{ $orders->total() }} total)</h5>
                <a href="{{ route('admin.orders.export', request()->all()) }}" class="btn btn-success">Export to Excel</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Amount</th>
                                <th>Payment Status</th>
                                <th>Order Type</th>
                                <th>Created Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->user_name }}</td>
                                <td>{{ $order->user_email }}</td>
                                <td>₹{{ number_format($order->amount, 2) }} @if($order->gst_included) <small>(GST Inc.)</small> @endif</td>
                                <td><span class="status-{{ strtolower($order->payment_status) }}">{{ $order->payment_status }}</span></td>
                                <td>{{ $order->order_type }}</td>
                                <td>{{ date('M d, Y', strtotime($order->created_at)) }}</td>
                                <td><button class="btn btn-sm btn-info">View Details</button></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center">
    <div>
        <small class="text-muted">
            Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} results
        </small>
    </div>
    <nav>
        <ul class="pagination pagination-sm mb-0">
            {{-- Previous Page Link --}}
            @if ($orders->onFirstPage())
                <li class="page-item disabled"><span class="page-link">‹ Previous</span></li>
            @else
                <li class="page-item"><a class="page-link" href="{{ $orders->appends(request()->input())->previousPageUrl() }}">‹ Previous</a></li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                @if ($page == $orders->currentPage())
                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $orders->appends(request()->input())->url($page) }}">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($orders->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $orders->appends(request()->input())->nextPageUrl() }}">Next ›</a></li>
            @else
                <li class="page-item disabled"><span class="page-link">Next ›</span></li>
            @endif
        </ul>
    </nav>
</div>
            </div>
        </div>
    </div>
</body>
</html>
