@extends('templates.backend.master')

@section('page-title', 'Edit Facility')
@section('page-link', route('admin.facilities.edit', $facility))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.facilities.update', $facility) }}" method="POST" enctype="multipart/form-data" id="form">
                        @csrf
                        @method('PUT')
                        @include('backend.admin.facilities._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
