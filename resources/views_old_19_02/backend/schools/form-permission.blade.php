<form action="{{ route('school.permission', $school) }}" method="POST"
    enctype="multipart/form-data" id="studentForm">
    @csrf
    @php
        $row = $school ?? null;
    @endphp

    @if (isset($id))
        <input type="hidden" name="method_form" value="EDIT">
        <input type="hidden" name="id" value="{{ $row->id }}">
    @else
        <input type="hidden" name="method_form" value="CREATE">
    @endif

    <input type="hidden" name="role_id" value="{{ $role->id }}">
<div>
    <div class="row">
    @foreach ($MasterPermission as $permission)
    <div class="form-group col-md-6 d-flex align-items-center justify-content-between">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input"  name="permissions[]" value="{{ $permission->id }}"
                                                    id="permission_{{ $permission->id }}" {{ $role->permissions()->where('role_permissions.user_id', $school->user_id)->where('permission_id', $permission->id)->exists() ? 'checked' : '' }}>
                            <label for="permission_{{ $permission->id }}" class="form-check-label">{{ $permission->description }}</label>
                        </div>
                    </div>
    @endforeach

</div>
</form>
