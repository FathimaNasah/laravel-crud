<!-- <form action="{{ route('students.update',$student->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="name" value="{{ $student->name }}"><br>
<input type="email" name="email" value="{{ $student->email }}"><br>
<input type="text" name="course" value="{{ $student->course }}"><br>

<button type="submit">Update</button>
</form>
 -->

@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Edit Student</h5>
            </div>

            <div class="card-body">

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('students.update', $student->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $student->name) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $student->email) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Course</label>
                        <input type="text"
                               name="course"
                               class="form-control"
                               value="{{ old('course', $student->course) }}">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('students.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-warning">
                            Update Student
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

@endsection
