@extends('templates.backend.master')

@section('page-title', 'Create Facility')
@section('page-link', route('admin.facilities.create'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.facilities.store') }}" method="POST" enctype="multipart/form-data" id="form">
                        @csrf
                        @include('backend.admin.facilities._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
