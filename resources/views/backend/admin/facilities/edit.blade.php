@extends('templates.backend.master')

@section('page-title', 'Edit Facility')
@section('page-link', route('admin.facilities.edit', $facility))

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-9">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.facilities.update', $facility) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('backend.admin.facilities._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
