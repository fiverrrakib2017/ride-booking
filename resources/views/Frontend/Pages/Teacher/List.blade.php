@extends('Frontend.Layout.App')
@section('title', 'Welcome to Our Website')

@section('style')
@endsection

@section('content')
<div class="container no-padding">
    <div class="row margin-vert-30">

        <!-- Main Content Section -->
        <div class="col-md-12">
            <div class="student-table-wrapper">
                <h3 class="text-primary mt-2">Teacher List</h3>

                <input type="hidden" id="mediam" name="mediam" value="1001" />

                <div style="height: 550px; overflow-y: auto;">

                    <!-- Teracher Table -->
                    <table class="student-table table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>join Date</th>
                                <th>Mobile No.</th>
                                <th>Image</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teachers as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><a href="{{ route('teacher.fullview',$item->id) }}" style="color: black">{{ $item->name }}</a></td>
                                <td>{{ $item->designation ?? '' }}</td>
                                <td>{{ $item->hire_date ?? '' }}</td>
                                <td>{{ $item->phone ?? '' }}</td>
                                <td>
                                    @if($item->photo)
                                        <img src="{{ asset('uploads/photos/' . $item->photo) }}" class="student-photo" height="60px" width="50px">
                                    @else
                                        <img src="{{ asset('uploads/photos/avatar.png') }}" class="student-photo" height="60px" width="50px">
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('teacher.fullview',$item->id) }}" class="btn-sm btn-success"><i class="fas fa-eye"></i></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- Pagination Links -->

                </div>
            </div>
        </div>

    </div>
</div>
@endsection

