<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <div class="d-flex justify-content-between align-items-center mb-3">
        @include('layouts.breadcrumbs')
        <div class="item-title">
            <button type="button" class="btn btn-success btn-sm open-gallery-modal modal-trigger primary-btn-n" data-id="">
                <i class="fas fa-plus"></i> Add
            </button>
        </div>
    </div>

    <div class="row g-4">
        @forelse($galleries as $gallery)
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                <div class="card gallery-card">
                    @if($gallery->image)
                        <img src="{{ url($gallery->image) }}" class="gallery-img" alt="{{ $gallery->title }}"  style="height:180px; object-fit:cover;">
                    @endif
                    <div class="card-body">
                        <div>
                            <h5 class="card-title">{{ $gallery->title }}</h5>
                            <p class="text-muted mb-1"><strong>Uploaded By:</strong> {{ $gallery->user?->name }}</p>
                            <p class="text-muted small"><strong>Created At:</strong> {{ $gallery->created_at->format('d M, Y') }}</p>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <!-- <button class="btn btn-primary open-gallery-modal btn-sm edit-btn" data-id="{{ $gallery->id }}">
                                <i class="fas fa-edit"></i> 
                            </button> -->

                            <form action="{{ route('school.gallery.destroy', $gallery->id) }}" 
                                  method="POST" 
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button onclick="return confirm('Are you sure you want to delete this?');" type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>

                            <!-- <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $gallery->id }}">
                                <i class="fas fa-trash"></i> 
                            </button> -->
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p>No gallery items found.</p>
            </div>
        @endforelse
    </div>

    @include('school.gallery.modal')
    <style>
        .gallery-card{
            border:none;
            border-radius:12px;
            overflow:hidden;
            transition:0.3s;
            box-shadow:0 5px 20px rgba(0,0,0,0.08);
            }

            .gallery-card:hover{
            transform:translateY(-6px);
            box-shadow:0 12px 30px rgba(0,0,0,0.15);
            }

            .gallery-img{
            height:200px;
            width:100%;
            object-fit:cover;
            }

            .gallery-title{
            font-size:18px;
            font-weight:600;
            margin-bottom:8px;
            }
    </style>
</x-app-layout>