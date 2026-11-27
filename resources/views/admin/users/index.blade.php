@extends('admin.template')
@section('title', 'Halaman Kelola Project')
@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Halaman Kelola User</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" id="btnAdd">Tambah User</button>
            </div>
        </div>
        <div class="table-responsive">
            @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            <table class="table table-bordered w-100" id="tb_users">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('#tb_users').DataTable({
            ajax: {
                url: "{{ route('list-users') }}",
                dataSrc: 'data',
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN
                },
            },
            columns:[{
                
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { data: 'name' },
            { data: 'email' },
            { data: 'phone' },
            { data: 'address' },
            { data: 'role' },
            {
                data: null,
                render: function(data, type, row) {
                    return `
                        <button class="btn btn-sm btn-primary">Edit</button>
                        <button class="btn btn-sm btn-danger">Delete</button>
                    `;
                }
            }
        ],
        initComplete: function(settings, json) {
            if (json.message){
                toastr.success(json.message);
            }
        },
        error: function(xhr, error, thrown) {
            toastr.error('Gagal memuat data user.');
        }
        });
    });
</script>
@endpush