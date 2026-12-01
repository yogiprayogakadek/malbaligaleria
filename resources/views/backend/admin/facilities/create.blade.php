@extends('templates.backend.master')

@section('page-title', 'Create Facility')
@section('page-link', route('admin.facilities.create'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-9">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.facilities.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @include('backend.admin.facilities._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
