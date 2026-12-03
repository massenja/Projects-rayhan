@extends('admin.template')
@section('title', 'Halaman Kelola User')
@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Halaman Kelola User</h5>
            <button class="btn btn-primary" id="btnAdd">
                Tambah User
            </button>
        </div>

        <div class="table-responsive">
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

<!-- Modal Tambah dan Edit -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="userForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah User</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="user_id">

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control"
                            id="name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control"
                            id="email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control"
                            id="password">
                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti password saat edit.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control"
                            id="phone">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control"
                            id="address"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" id="role">
                            <option value="">Pilih Role</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Batal</button>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {

    const API_URL = "{{ url('/api/users') }}";
    const TOKEN = API_TOKEN;

    const userModal = new bootstrap.Modal(
        document.getElementById('userModal')
    );

    // Pengaturan AJAX
    function ajaxConfig(method, url, data = null) {
        return {
            url: url,
            method: method,
            headers: {
                'Authorization': 'Bearer ' + TOKEN,
                'Accept': 'application/json'
            },
            data: data
        };
    }

    // DataTables
    let table = $('#tb_users').DataTable({
        ajax: {
            url: "{{ route('list-users') }}",
            method: 'GET',
            dataSrc: 'data',
            headers: {
                'Authorization': 'Bearer ' + TOKEN,
                'Accept': 'application/json'
            },
            error: function(xhr) {
                toastr.error(
                    xhr.status === 401
                    ? 'Token tidak valid. Silakan login kembali.'
                    : 'Gagal memuat data user.'
                );
            }
        },

        columns: [
            {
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
                orderable: false,
                render: function(data, type, row) {
                    return `
                        <button class="btn btn-sm btn-primary btnEdit"
                            data-id="${row.id}">Edit</button>

                        <button class="btn btn-sm btn-danger btnDelete"
                            data-id="${row.id}">Delete</button>
                    `;
                }
            }
        ]
    });

    // Tombol Tambah
    $('#btnAdd').click(function() {
        $('#userForm')[0].reset();
        $('#user_id').val('');
        $('#modalTitle').text('Tambah User');
        $('#password').prop('required', true);
        userModal.show();
    });

    // Tombol Edit
    $('#tb_users').on('click', '.btnEdit', function() {
        let id = $(this).data('id');

        $.ajax(ajaxConfig('GET', API_URL + '/' + id))
            .done(function(response) {
                let user = response.data;

                $('#user_id').val(user.id);
                $('#name').val(user.name);
                $('#email').val(user.email);
                $('#phone').val(user.phone);
                $('#address').val(user.address);
                $('#role').val(user.role);

                $('#password').val('').prop('required', false);

                $('#modalTitle').text('Edit User');
                userModal.show();
            })
            .fail(function(xhr) {
                toastr.error('Gagal mengambil data user.');
            });
    });

    // Simpan Tambah dan Edit
    $('#userForm').submit(function(e) {
        e.preventDefault();

        let id = $('#user_id').val();

        let data = {
            name: $('#name').val(),
            email: $('#email').val(),
            phone: $('#phone').val(),
            address: $('#address').val(),
            role: $('#role').val()
        };

        if ($('#password').val() !== '') {
            data.password = $('#password').val();
        }

        let method = id ? 'PUT' : 'POST';
        let url = id ? API_URL + '/' + id : API_URL;

        $.ajax(ajaxConfig(method, url, data))
            .done(function(response) {
                userModal.hide();
                table.ajax.reload(null, false);
                toastr.success(response.message);
            })
            .fail(function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;

                    Object.values(errors).forEach(function(error) {
                        toastr.error(error[0]);
                    });
                } else if (xhr.status === 401) {
                    toastr.error('Token tidak valid. Silakan login kembali.');
                } else {
                    toastr.error(
                        xhr.responseJSON?.message || 'Gagal menyimpan user.'
                    );
                }
            });
    });

    // Tombol Delete
    $('#tb_users').on('click', '.btnDelete', function() {
        let id = $(this).data('id');

        if (confirm('Yakin ingin menghapus user ini?')) {

            $.ajax(ajaxConfig('DELETE', API_URL + '/' + id))
                .done(function(response) {
                    table.ajax.reload(null, false);
                    toastr.success(response.message);
                })
                .fail(function(xhr) {
                    toastr.error(
                        xhr.responseJSON?.message || 'Gagal menghapus user.'
                    );
                });
        }
    });

});
</script>
@endpush