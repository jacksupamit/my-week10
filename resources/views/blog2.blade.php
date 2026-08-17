@extends('layout')

@section('title', 'บทความทั้งหมด')

@section('content')
    <h2 class="text text-center py-2">
        บทความทั้งหมด</h2>
    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th scope="col">Title</th>
                {{-- <th scope="col">Content</th> --}}
                <th scope="col">Status</th>
                <th scope="col">Edit</th>
                <th scope="col">Control</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($blog2 as $item)
                <tr>
                    <td>{{ $item->title }}</td>
                    {{-- <td>{{ Str::limit($item->content, 20) }}</td> --}}
                    <td>
                        @if ($item->status)
                            <a href="{{ Route('change', $item->id) }}" class="btn btn-success">เผยแพร่</a>
                        @else
                            <a href="{{ Route('change', $item->id) }}" class="btn btn-danger">ไม่เผยแพร่</a>
                        @endif
                    </td>
                    <td><a href="{{ Route('edit', $item->id) }}" class="btn btn-warning">แก้ไข</a></td>
                    <td><a href="{{ Route('delete', $item->id) }}" class="btn btn-danger"
                            onclick="return confirm('คุณต้องการลบบทความนี้ {{ $item->title }} จริงหรือไม่?')">ลบ</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
