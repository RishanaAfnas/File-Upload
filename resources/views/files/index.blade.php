@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-dark gradient-custom">
        <div class="container-fluid">
            <!-- Navbar brand -->
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}"
                style="padding-left: 15px; font-weight: 600; font-size: 1.25rem; color: #fff;">
                <i class="fas fa-user-check me-2"></i> File Upload
            </a>

        </div>
    </nav>
    <div class="full-width-container">
        <div class="full-width-card">
            <div class="card-header">
                <i class="fas fa-image me-2"></i> Upload Image
            </div>
            <div class="form-grid">
                <form id="imageUploadForm" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="image">Choose Image</label>
                        <input type="file" class="form-control" id="image" name="image">
                    </div>
                    <div class="submit-area" style="text-align: left; padding-left: 0;">
                        <button type="submit" class="btn-submit mt-3">
                            <i class="fas fa-upload me-2"></i>Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="full-width-card">
            <div class="card-header ">
                <i class="fas fa-images me-2"></i> Uploaded Images
            </div>
            <div class="form-grid" id="uploadedImages">
                <!-- Images will be appended here via AJAX -->
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {


            // Handle form submission via AJAX
            fetchImages(); // Load images on page load

            $('#imageUploadForm').on('submit', function(e) {

                e.preventDefault();
                let formData = new FormData(this);



                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    url: "{{ route('image.upload') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        $('#imageUploadForm')[0].reset();
                        fetchImages();
                    },
                    error: function(xhr) {
                        alert("Upload failed!");
                    }
                });
            });

            function fetchImages() {
                $.ajax({
                    url: "{{ route('image.list') }}",
                    type: "GET",
                    success: function(data) {
                        $('#uploadedImages').html('');
                        $.each(data.images, function(index, image) {
                            $('#uploadedImages').append(
                                '<img src="/storage/uploads/' + image.filename +
                                '" width="100" style="margin:10px;" alt="image">'
                            );
                        });
                    }
                });
            }


        });
    </script>
@endpush
