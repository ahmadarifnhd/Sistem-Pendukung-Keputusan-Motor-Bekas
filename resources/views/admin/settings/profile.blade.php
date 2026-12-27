@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <!-- Profile Card -->
        <div class="card shadow mb-4">
            <!-- Foto Profile -->
            <div class="card-body text-center pt-5">
                <div class="mb-4">
                    <img src="{{ asset('backend/img/userprofile.png') }}" alt="Profile Picture"
                        class="rounded-circle" width="150" height="150" style="object-fit: cover;">
                </div>

                <!-- Nama User -->
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Nama :</h5>
                        <p class="card-text" id="displayName">{{ Auth::user()?->name ?? 'Admin' }}</p>
                    </div>
                </div>

                <!-- Email User -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Email :</h5>
                        <p class="card-text" id="displayEmail">{{ Auth::user()?->email ?? 'admin@tukumotor.com' }}</p>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <button class="btn btn-success btn-block" data-toggle="modal" data-target="#editProfileModal">
                            <i class="fas fa-edit"></i> Edit Profile
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button class="btn btn-danger btn-block" data-toggle="modal" data-target="#changePasswordModal">
                            <i class="fas fa-lock"></i> Ubah Password
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editProfileForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="editName">Nama</label>
                        <input type="text" class="form-control" id="editName" name="name"
                            value="{{ Auth::user()?->name ?? 'ADMIN' }}" required>
                        <small class="text-danger" id="nameError"></small>
                    </div>
                    <div class="form-group">
                        <label for="editEmail">Email</label>
                        <input type="email" class="form-control" id="editEmail" name="email"
                            value="{{ Auth::user()?->email ?? 'admintukumotor@gmail.com' }}" required>
                        <small class="text-danger" id="emailError"></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changePasswordModalLabel">Ubah Password</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="changePasswordForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="passwordBaru">Password Baru</label>
                        <input type="password" class="form-control" id="passwordBaru" name="password_baru" required>
                        <small class="text-danger" id="passwordBaruError"></small>
                    </div>
                    <div class="form-group">
                        <label for="passwordBaruConfirmation">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="passwordBaruConfirmation"
                            name="password_baru_confirmation" required>
                        <small class="text-danger" id="passwordConfirmationError"></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Edit Profile Form Submission
    document.getElementById('editProfileForm').addEventListener('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        document.getElementById('nameError').textContent = '';
        document.getElementById('emailError').textContent = '';

        const formData = new FormData(this);
        const csrfToken = document.querySelector('input[name="_token"]').value;

        fetch('{{ route("profile.update") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw data;
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Update display
                    document.getElementById('displayName').textContent = data.user.name;
                    document.getElementById('displayEmail').textContent = data.user.email;

                    // Close modal
                    $('#editProfileModal').modal('hide');

                    // Show success message
                    showAlert('success', data.message);
                } else {
                    showAlert('danger', data.message || 'Gagal memperbarui profile');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (error.errors) {
                    if (error.errors.name) {
                        document.getElementById('nameError').textContent = error.errors.name[0];
                    }
                    if (error.errors.email) {
                        document.getElementById('emailError').textContent = error.errors.email[0];
                    }
                } else {
                    showAlert('danger', 'Terjadi kesalahan');
                }
            });
    });

    // Change Password Form Submission
    document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        document.getElementById('passwordBaruError').textContent = '';
        document.getElementById('passwordConfirmationError').textContent = '';

        const formData = new FormData(this);
        const csrfToken = document.querySelector('input[name="_token"]').value;

        fetch('{{ route("profile.password") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw data;
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Reset form
                    document.getElementById('changePasswordForm').reset();

                    // Close modal
                    $('#changePasswordModal').modal('hide');

                    // Show success message
                    showAlert('success', data.message);
                } else {
                    showAlert('danger', data.message || 'Gagal mengubah password');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (error.errors) {
                    if (error.errors.password_baru) {
                        document.getElementById('passwordBaruError').textContent = error.errors.password_baru[0];
                    }
                    if (error.errors.password_baru_confirmation) {
                        document.getElementById('passwordConfirmationError').textContent = error.errors.password_baru_confirmation[0];
                    }
                } else {
                    showAlert('danger', 'Terjadi kesalahan');
                }
            });
    });

    // Helper function to show alert
    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.role = 'alert';
        alertDiv.innerHTML = `
                ${message}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            `;

        const container = document.querySelector('.row');
        container.insertBefore(alertDiv, container.firstChild);

        // Auto dismiss after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
</script>
@endsection