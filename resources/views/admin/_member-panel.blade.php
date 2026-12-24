{{-- Fiche d'un membre : le même panneau sert à créer et à modifier (rempli par admin.js) --}}
<div class="offcanvas offcanvas-end staff-panel" id="memberPanel" tabindex="-1" data-bs-backdrop="static" aria-labelledby="memberPanelTitle">
    <div class="offcanvas-header border-bottom">
        <h2 class="offcanvas-title h4 mb-0" id="memberPanelTitle"></h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="{{ trans('messages.actions.close') }}"></button>
    </div>

    <form class="offcanvas-body" id="memberForm" novalidate>
        <div class="alert alert-danger" id="memberError" role="alert" hidden></div>

        <div class="staff-identity">
            <div>
                <label class="staff-photo" for="memberImage" title="{{ trans('staff::admin.staff.photo-change') }}">
                    <img id="memberPhoto" alt="" hidden>
                    <i class="bi bi-person" id="memberPhotoEmpty"></i>
                    <span class="staff-photo-edit"><i class="bi bi-camera"></i></span>
                </label>
                <input type="file" class="visually-hidden" id="memberImage" name="image" accept=".jpg,.jpeg,.png,.gif,.bmp,.webp">
                <input type="hidden" name="remove_image" value="0">
                <button type="button" class="btn btn-link btn-sm p-0 w-100" id="memberPhotoRemove" hidden>{{ trans('staff::admin.staff.photo-remove') }}</button>
            </div>
            <div class="flex-grow-1">
                <label class="form-label" for="memberName">{{ trans('messages.fields.name') }}</label>
                <input type="text" class="form-control form-control-lg" id="memberName" name="name" maxlength="50" required autocomplete="off">
                <div class="invalid-feedback" data-error="name"></div>
                <div class="form-text">
                    {{ trans($minecraft ? 'staff::admin.staff.photo-help-minecraft' : 'staff::admin.staff.photo-help') }}
                </div>
                <div class="invalid-feedback" data-error="image"></div>
            </div>
        </div>

        <fieldset class="mb-4">
            <legend class="form-label">{{ trans('staff::admin.staff.roles-column') }}</legend>
            <div class="staff-chips" id="memberRoles"></div>
            <button type="button" class="btn btn-sm btn-link px-0 mt-1" id="quickRoleToggle" aria-expanded="false" aria-controls="quickRole">
                <i class="bi bi-plus-lg"></i> {{ trans('staff::admin.tag.title') }}
            </button>
            <div class="input-group mt-1" id="quickRole" hidden>
                <input type="color" class="form-control form-control-color" id="quickRoleColor" value="#3b7ddd" aria-label="{{ trans('messages.fields.color') }}">
                <input type="text" class="form-control" id="quickRoleName" maxlength="50" placeholder="{{ trans('staff::admin.tag.name-placeholder') }}" aria-label="{{ trans('messages.fields.name') }}">
                <button type="button" class="btn btn-primary" id="quickRoleSave">{{ trans('messages.actions.add') }}</button>
            </div>
            <div class="text-danger small mt-1" id="quickRoleError" role="alert"></div>
        </fieldset>

        <fieldset class="mb-4">
            <legend class="form-label">{{ trans('staff::admin.link.index') }}</legend>
            <div class="staff-presets" id="linkPresets"></div>
            <div id="memberLinks"></div>
        </fieldset>

        <div class="mb-2">
            <label class="form-label" for="memberDescription">{{ trans('messages.fields.description') }}</label>
            <textarea class="form-control" id="memberDescription" name="description" rows="5"></textarea>
            <div class="invalid-feedback" data-error="description"></div>
        </div>
    </form>

    <div class="staff-panel-footer">
        <button type="submit" form="memberForm" class="btn btn-primary btn-lg flex-grow-1" id="memberSave">
            <i class="bi bi-check-lg"></i> {{ trans('messages.actions.save') }}
        </button>
        <button type="button" class="btn btn-outline-secondary btn-lg" data-bs-dismiss="offcanvas">{{ trans('messages.actions.cancel') }}</button>
    </div>
</div>

<template id="linkTemplate">
    <div class="staff-link">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-grip-vertical staff-handle" title="{{ trans('staff::admin.reorder') }}"></i>
            <div class="dropdown">
                <button type="button" class="staff-link-icon" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                        title="{{ trans('staff::admin.link.icon-change') }}" aria-label="{{ trans('staff::admin.link.icon-change') }}"><i></i></button>
                <div class="dropdown-menu staff-icon-menu">
                    <div class="staff-icon-grid"></div>
                    <input type="text" class="form-control form-control-sm" data-field="icon" maxlength="100" placeholder="bi bi-star"
                           aria-label="{{ trans('messages.fields.icon') }}">
                    <div class="form-text">@lang('messages.icons')</div>
                </div>
            </div>
            <input type="text" class="form-control staff-link-name" data-field="name" maxlength="50"
                   placeholder="{{ trans('messages.fields.name') }}" aria-label="{{ trans('messages.fields.name') }}">
            <input type="text" class="form-control" data-field="url" maxlength="250" aria-label="{{ trans('messages.fields.url') }}">
            <button type="button" class="btn btn-sm staff-icon-btn staff-icon-danger" data-link-remove
                    title="{{ trans('messages.actions.delete') }}" aria-label="{{ trans('messages.actions.delete') }}"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="text-danger small mt-1" data-link-error></div>
    </div>
</template>
