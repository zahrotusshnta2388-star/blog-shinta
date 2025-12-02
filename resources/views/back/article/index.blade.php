@extends('back.layout.template')

@push('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.bootstrap5.css">
@endpush

@section('title', 'List Article - Admin')

@section('content')

    <!-- content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Article</h1>
      </div>

      <div class="mt-3"></div>
          <button class="btn btn-success mb-2" data-bs-toggle="modal" data-bs-target="#modalCreate">Create</button>

           @if ($errors->any())
              <div class="my-3">
                  <div class="alert alert-danger">
                      <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                      </ul>
                  </div>
              </div>
            @endif

            @if (session('success'))
                <div class="my-3">
                  <div class="alert alert-success">
                      {{ session('success') }}
                  </div>
              </div>
              @endif

          <table class="table table-striped table-bordered" id="dataTable">
            <thead>
              <tr>
                <th>No</th>
                <th>Title</th>
                <!-- <th>Category</th>
                <th>Views</th>
                <th>Status</th>
                <th>Publish Date</th>
                <th>Function</th> -->
              </tr>
            </thead>

            <tbody>

            </tbody>
          </table>
        </div>
    </main>
@endsection

@push ('js')
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.bootstrap5.js"></script>

    <script>
        new DataTable('#dataTable', {
            processing: true,
            serverSide: true,
            ajax: '{{ url()->current() }}',
            columns: [
                { data: 'id', name: 'id' },
                { data: 'title', name: 'title' }
            ]
        });
    </script>
    
@endpush