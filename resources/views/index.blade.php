@extends('layouts.app')

@section('title', trans('staff::messages.title'))

@section('content')
    <div class="mt-5" id="staff">
        @if($staffs->isNotEmpty())
            @include('staff::styles.'.$styleView, ['title' => 'h2'])
        @else
            <div class="alert alert-warning" role="alert">
                {{ trans('staff::messages.staff-empty') }}
            </div>
        @endif
    </div>
@endsection
