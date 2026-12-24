@php($withoutRole = $staffs->filter(fn ($staff) => $staff->tags->isEmpty())->count())
<div class="row g-4">
    <div class="col-xl-5 col-xxl-4">
        <form class="card" id="displayForm" method="POST" action="{{ route('staff.admin.settings.update') }}">
            @csrf
            @method('PUT')
            <div class="card-body">
                <fieldset>
                    <legend class="form-label">{{ trans('staff::admin.setting.display-style') }}</legend>
                    <div class="staff-styles">
                        @foreach(['1' => 'slider', '2' => 'list', '3' => 'rounded', '4' => 'list', '5' => 'rounded', '6' => 'slider'] as $value => $shape)
                            <label class="staff-style">
                                <input type="radio" name="style" value="{{ $value }}" @checked($settings['style'] === (string) $value)>
                                <span class="staff-style-art is-{{ $shape }} {{ $value > 3 ? 'is-grouped' : '' }}" aria-hidden="true">
                                    @for($i = 0; $i < ($value > 3 ? 2 : 1); $i++)
                                        <span class="staff-style-row"><i></i><i></i><i></i></span>
                                    @endfor
                                </span>
                                <span class="staff-style-name">{{ trans('staff::admin.setting.styles.'.$value.'.label') }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="form-text mb-0" id="styleDescription"></p>
                    @foreach(range(1, 6) as $value)
                        <span hidden data-style-description="{{ $value }}">{{ trans('staff::admin.setting.styles.'.$value.'.desc') }}</span>
                    @endforeach
                </fieldset>

                @if($withoutRole > 0)
                    <div class="alert alert-warning mt-3 mb-0 p-3" id="noRoleWarning" hidden>
                        <i class="bi bi-exclamation-triangle"></i>
                        {{ trans_choice('staff::admin.setting.no-role-warning', $withoutRole) }}
                    </div>
                @endif

                {{-- Sans effet sur les carrousels : masqué pour ces styles --}}
                <div id="gridOptions">
                    <fieldset class="mt-4">
                        <legend class="form-label">{{ trans('staff::admin.setting.columns') }}</legend>
                        <div class="btn-group w-100" role="group">
                            @foreach(range(1, 6) as $value)
                                <input type="radio" class="btn-check" name="column" id="column{{ $value }}" value="{{ $value }}" @checked($settings['column'] === $value)>
                                <label class="btn btn-outline-secondary" for="column{{ $value }}">{{ $value }}</label>
                            @endforeach
                        </div>
                        <p class="form-text mb-0">{{ trans('staff::admin.setting.columns-help') }}</p>
                    </fieldset>

                    <fieldset class="mt-4">
                        <legend class="form-label">{{ trans('staff::admin.setting.alignment-label') }}</legend>
                        <div class="btn-group w-100" role="group">
                            @foreach(['start' => 'text-left', 'center' => 'text-center', 'end' => 'text-right'] as $value => $icon)
                                <input type="radio" class="btn-check" name="alignment" id="align{{ $value }}" value="{{ $value }}" @checked($settings['alignment'] === $value)>
                                <label class="btn btn-outline-secondary" for="align{{ $value }}"><i class="bi bi-{{ $icon }}"></i> {{ trans('staff::admin.'.$value) }}</label>
                            @endforeach
                        </div>
                    </fieldset>

                    <div class="mt-4">
                        <label class="form-label d-flex" for="avatarSize">
                            <span class="me-auto">{{ trans('staff::admin.setting.avatar-size') }}</span>
                            <output id="avatarSizeValue" for="avatarSize">{{ $settings['avatar_size'] }} px</output>
                        </label>
                        <input type="range" class="form-range" name="avatar_size" id="avatarSize" min="90" max="320" step="10" value="{{ $settings['avatar_size'] }}">
                        <p class="form-text mb-0">{{ trans('staff::admin.setting.avatar-mobile-note') }}</p>
                    </div>
                </div>

                <div class="form-check form-switch mt-4">
                    <input type="checkbox" class="form-check-input" role="switch" id="settingDescription" name="description" value="1" @checked($settings['description'])>
                    <label class="form-check-label" for="settingDescription">{{ trans('staff::admin.setting.settings.description') }}</label>
                </div>
                <div class="form-check form-switch mt-2">
                    <input type="checkbox" class="form-check-input" role="switch" id="settingGrayscale" name="grayscale" value="1" @checked($settings['grayscale'])>
                    <label class="form-check-label" for="settingGrayscale">{{ trans('staff::admin.setting.settings.grayscale') }}</label>
                </div>
            </div>
            <div class="card-footer staff-display-footer">
                <span class="small text-body-secondary me-auto" id="displayState">{{ trans('staff::admin.setting.state-saved') }}</span>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ trans('messages.actions.save') }}</button>
            </div>
        </form>
    </div>

    <div class="col-xl-7 col-xxl-8">
        <div class="card staff-preview">
            <div class="card-header d-flex align-items-center gap-2 pb-3">
                <div class="me-auto">
                    <h2 class="card-title mb-0">{{ trans('staff::admin.setting.preview') }}</h2>
                    <span class="small text-body-secondary">{{ trans('staff::admin.setting.preview-help') }}</span>
                </div>
                <div class="btn-group" role="group" aria-label="{{ trans('staff::admin.setting.preview') }}">
                    @foreach(['1280' => 'display', '820' => 'tablet', '390' => 'phone'] as $width => $device)
                        <input type="radio" class="btn-check" name="previewWidth" id="preview{{ $width }}" value="{{ $width }}" @checked($device === 'display')>
                        <label class="btn btn-outline-secondary" for="preview{{ $width }}" title="{{ trans('staff::admin.setting.devices.'.$device) }}">
                            <i class="bi bi-{{ $device }}"></i><span class="visually-hidden">{{ trans('staff::admin.setting.devices.'.$device) }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="alert alert-warning mx-3 p-3" id="themeWarning" hidden>
                <i class="bi bi-exclamation-triangle"></i> {{ trans('staff::admin.setting.theme-warning') }}
            </div>
            <div class="staff-preview-stage" id="previewStage">
                <iframe id="previewFrame" title="{{ trans('staff::admin.setting.preview') }}"></iframe>
            </div>
        </div>
    </div>
</div>
