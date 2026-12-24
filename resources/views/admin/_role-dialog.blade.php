<div class="modal fade" id="roleDialog" tabindex="-1" aria-labelledby="roleDialogTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form class="modal-content" id="roleForm" method="POST" action="{{ route('staff.admin.tags.store') }}">
            @csrf
            <input type="hidden" name="_method" value="POST">
            <div class="modal-header">
                <h2 class="modal-title h4" id="roleDialogTitle"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ trans('messages.actions.close') }}"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3"><span class="staff-badge staff-badge-lg" id="rolePreview"></span></div>
                <label class="form-label" for="roleName">{{ trans('messages.fields.name') }}</label>
                <input type="text" class="form-control mb-3" id="roleName" name="name" maxlength="50" required autocomplete="off"
                       placeholder="{{ trans('staff::admin.tag.name-placeholder') }}">
                <label class="form-label" for="roleColor">{{ trans('messages.fields.color') }}</label>
                <div class="staff-swatches">
                    @foreach(['#e5484d', '#f76b15', '#f5b800', '#30a46c', '#12a594', '#0090ff', '#3b5bdb', '#8e4ec6', '#d6409f', '#687076'] as $color)
                        <button type="button" data-swatch="{{ $color }}" style="background:{{ $color }}" aria-label="{{ $color }}"></button>
                    @endforeach
                    <input type="color" class="form-control form-control-color" id="roleColor" name="color" value="#0090ff">
                </div>
            </div>
            <div class="modal-footer">
                <a href="#" class="btn btn-outline-danger" id="roleDelete" data-staff-delete>
                    <i class="bi bi-trash"></i> {{ trans('messages.actions.delete') }}
                </a>
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-check-lg"></i> {{ trans('messages.actions.save') }}</button>
            </div>
        </form>
    </div>
</div>
