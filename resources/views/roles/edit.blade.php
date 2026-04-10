@extends('template.tmp')
@section('title', 'Edit Role')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Edit Role</h4>
                            <div class="page-title-right">
                                <a href="{{ route('roles.index') }}" class="btn btn-secondary">Back to List</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('roles.update', $role->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="name" class="form-control" readonly required value="{{ $role->name }}">
                                    </div>
                                    
                                    <!-- Permissions Section -->
                                    <div class="card shadow-sm border-0">
                                        <div class="card-header bg-secondary border-bottom">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h5 class="card-title mb-0 text-white">Permissions</h5>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button type="button" class="btn btn-outline-light" id="selectAll">
                                                        <i class="fas fa-check-double"></i> Select All
                                                    </button>
                                                    <button type="button" class="btn btn-outline-light" id="clearAll">
                                                        <i class="fas fa-times"></i> Clear All
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            @if ($permissions->isNotEmpty())
                                                @foreach ($permissions->chunk(4) as $rowIndex => $rowPermissions)
                                                    <div class="row mb-3 permission-row" data-row="{{ $rowIndex }}">
                                                        <div class="col-12 col-md-2 mt-3">
                                                            <div class="form-check">
                                                                <input class="form-check-input select-row" type="checkbox" id="select-row-{{ $rowIndex }}">
                                                                <label class="form-check-label fw-bold" for="select-row-{{ $rowIndex }}">All</label>
                                                            </div>
                                                        </div>
                                                        @foreach ($rowPermissions as $permission)
                                                            <div class="col-12 col-md-2 mt-3">
                                                                <div class="form-check">
                                                                    <input class="form-check-input permission-checkbox row-{{ $rowIndex }}" type="checkbox" 
                                                                        id="permission-{{ $permission->id }}" name="permission[]" value="{{ $permission->name }}"
                                                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                                                    <label class="form-check-label" for="permission-{{ $permission->id }}">
                                                                        {{ $permission->name }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <button type="submit" class="btn btn-primary">Update Role</button>
                                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancel</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Global Select All
            document.getElementById('selectAll').addEventListener('click', function() {
                document.querySelectorAll('.permission-checkbox, .select-row').forEach(el => el.checked = true);
            });

            // Global Clear All
            document.getElementById('clearAll').addEventListener('click', function() {
                document.querySelectorAll('.permission-checkbox, .select-row').forEach(el => el.checked = false);
            });

            // Row Select
            document.querySelectorAll('.select-row').forEach(rowCheckbox => {
                rowCheckbox.addEventListener('change', function() {
                    let rowIndex = this.id.split('-').pop();
                    let isChecked = this.checked;
                    document.querySelectorAll('.row-' + rowIndex).forEach(el => el.checked = isChecked);
                });
            });

            // Individual checkbox change -> update Row Select
            document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateRowSelect(this);
                });
            });

            // Initial check for row selects (if all items in row are checked)
            document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
                 updateRowSelect(checkbox);
            });

            function updateRowSelect(checkbox) {
                let rowIndex = Array.from(checkbox.classList).find(cls => cls.startsWith('row-')).split('-')[1];
                let rowCheckboxes = document.querySelectorAll('.row-' + rowIndex);
                let allChecked = Array.from(rowCheckboxes).every(cb => cb.checked);
                document.getElementById('select-row-' + rowIndex).checked = allChecked;
            }
        });
    </script>
@endsection
