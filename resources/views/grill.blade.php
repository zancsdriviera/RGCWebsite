@extends('layouts.app')

@section('title', 'Grill Room')
@section('body_class', 'grill-page')
@push('styles')
    <link href="{{ asset('images/RivieraHeaderLogo3.png') }}" rel="icon">
    <link href="{{ asset('css/grill.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-0">
        <div class="container-fluid custom-bg d-flex align-items-center p-0">
            <h1 class="text-white custom-title m-0">FACILITIES</h1>
        </div>
        {{-- Carousel --}}
        <div id="grillCarousel" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner">
                @php
                    // Helper function to get the path from either old or new format
                    function getCarouselPath($item)
                    {
                        if (is_array($item) && isset($item['path'])) {
                            return $item['path'];
                        }
                        // Old format: just a string path
                        return $item;
                    }

                    // Helper function to get the type from either old or new format
                    function getCarouselType($item)
                    {
                        if (is_array($item) && isset($item['type'])) {
                            return $item['type'];
                        }
                        // Old format: assume it's an image
                        return 'image';
                    }
                @endphp

                @forelse($carousel as $i => $item)
                    @php
                        $path = getCarouselPath($item);
                        $type = getCarouselType($item);
                    @endphp
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                        <div class="carousel-media">
                            @if ($type === 'video')
                                <div class="video-container">
                                    <video class="d-block w-100" autoplay muted loop playsinline preload="metadata">
                                        <source src="{{ asset($path) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                    <div class="video-overlay">
                                        <div class="play-icon">
                                            <i class="bi bi-play-circle-fill"></i>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <img src="{{ asset($path) }}" class="d-block w-100"
                                    alt="Grill Room Slide {{ $i + 1 }}" loading="lazy">
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="carousel-item active">
                        <div class="carousel-media">
                            <img src="{{ asset('images/COURSES/default-thumb.jpg') }}" class="d-block w-100"
                                alt="No images available">
                        </div>
                    </div>
                @endforelse
            </div>

            @if (count($carousel) > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#grillCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#grillCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Next</span>
                </button>

                {{-- Carousel Indicators --}}
                <div class="carousel-indicators">
                    @foreach ($carousel as $i => $item)
                        <button type="button" data-bs-target="#grillCarousel" data-bs-slide-to="{{ $i }}"
                            class="{{ $i === 0 ? 'active' : '' }}" aria-label="Slide {{ $i + 1 }}"></button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Menu Categories Grid --}}
        <section class="menu-section py-5 bg-light">
            <div class="container">
                <!-- header with horizontal rules -->
                <div class="menu-header d-flex align-items-center justify-content-center mb-5">
                    <div class="header-line"></div>
                    <h1 class="mx-3 display-5 fw-bold text-dark">OUR MENU</h1>
                    <div class="header-line"></div>
                </div>

                <p class="text-center text-muted mb-5 lead">Browse our delicious categories</p>

                <div class="row g-4 justify-content-center">
                    @forelse($organizedMenu as $categoryId => $categoryData)
                        @php
                            $category = $categoryData['category'];
                            $items = $categoryData['items'];
                            $itemCount = count($items);
                        @endphp

                        @if ($itemCount > 0)
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                <div class="category-card-wrapper position-relative">
                                    <div class="category-card card border-0 shadow-lg h-100 hover-lift overflow-hidden"
                                        data-category-id="{{ $categoryId }}"
                                        data-category-name="{{ $category['name'] }}"
                                        data-category-description="{{ $category['description'] }}"
                                        onclick="openCategoryModal(this)">

                                        <!-- Category Image Background -->
                                        <div class="category-image-overlay position-relative">
                                            @if (!empty($category['image']))
                                                @php
                                                    $imagePath = str_replace('/storage/', '', $category['image']);
                                                @endphp
                                                <img src="{{ asset('storage/' . $imagePath) }}"
                                                    class="category-background-img w-100 h-100 object-fit-cover"
                                                    alt="{{ $category['name'] }}" loading="lazy">
                                                <div class="category-image-overlay-dark"></div>
                                            @else
                                                <div
                                                    class="category-placeholder-bg w-100 h-100 d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-egg-fried display-4 text-white opacity-75"></i>
                                                </div>
                                            @endif

                                            <!-- Category Info Overlay -->
                                            <div
                                                class="category-info-overlay position-absolute bottom-0 start-0 end-0 p-4 text-white">
                                                <div class="d-flex justify-content-between align-items-end">
                                                    <div>
                                                        <h3 class="category-title fw-bold mb-1 fs-3 text-white">
                                                            {{ $category['name'] }}</h3>
                                                        @if (!empty($category['description']))
                                                            <p class="category-desc mb-0 opacity-90">
                                                                {{ Str::limit($category['description'], 50) }}</p>
                                                        @endif
                                                    </div>
                                                    <div class="category-badge bg-white text-dark rounded-pill px-3 py-2">
                                                        <span class="fw-semibold">{{ $itemCount }}</span>
                                                        <small class="ms-1">{{ Str::plural('item', $itemCount) }}</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Hover View Button -->
                                            <div
                                                class="category-hover-btn position-absolute top-50 start-50 translate-middle">
                                                <span
                                                    class="btn btn-light btn-lg rounded-pill shadow px-4 py-2 d-flex align-items-center">
                                                    <span class="fw-semibold me-2">View Menu</span>
                                                    <i class="bi bi-arrow-right"></i>
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Quick Preview Items -->
                                        <div class="card-body p-0">
                                            <div class="quick-preview p-4">
                                                <h6 class="text-muted mb-3 small fw-semibold">FEATURED ITEMS</h6>
                                                <div class="row g-2">
                                                    @foreach ($items->take(2) as $previewItem)
                                                        <div class="col-6">
                                                            <div
                                                                class="d-flex align-items-center bg-light rounded p-2 featured-menu-item">
                                                                @if (!empty($previewItem['image']))
                                                                    @php
                                                                        $previewImagePath = str_replace(
                                                                            '/storage/',
                                                                            '',
                                                                            $previewItem['image'],
                                                                        );
                                                                    @endphp
                                                                    <img src="{{ asset('storage/' . $previewImagePath) }}"
                                                                        class="rounded me-2"
                                                                        style="width: 40px; height: 40px; object-fit: cover;"
                                                                        alt="{{ $previewItem['name'] }}">
                                                                @else
                                                                    <div class="rounded bg-white me-2 d-flex align-items-center justify-content-center"
                                                                        style="width: 40px; height: 40px;">
                                                                        <i class="bi bi-egg-fried text-muted"></i>
                                                                    </div>
                                                                @endif
                                                                <div class="flex-grow-1">
                                                                    <div class="small fw-medium">
                                                                        {{ $previewItem['name'] }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="col-12">
                            <div class="text-center py-5">
                                <i class="bi bi-egg-fried display-1 text-muted mb-3"></i>
                                <h3 class="text-muted">No Menu Categories Available</h3>
                                <p class="text-muted">Check back soon for our delicious offerings!</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>

    {{-- Category Modal Lightbox --}}
    <div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-gradient-primary text-white py-3 px-4 border-0">
                    <div class="flex-grow-1">
                        <h3 class="modal-title fw-semibold mb-1 fs-4" id="categoryModalTitle"></h3>
                        <p class="mb-0 small opacity-75" id="categoryModalDesc"></p>
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-3 p-2" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3" id="categoryItemsContainer">
                        <!-- Items will be loaded here via JavaScript -->
                    </div>
                </div>
                <div class="modal-footer bg-light py-3 px-4 border-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 GRID PICTURES SECTION -->
    <div class="container-fluid px-0 py-0">

        <div class="gallery-grid">
            @forelse($gallery as $index => $image)
                @php
                    // Handle both string and array formats
                    if (is_array($image)) {
                        // New format: array with 'path' key
                        $imagePath = $image['path'] ?? '';
                    } else {
                        // Old format: simple string
                        $imagePath = $image;
                    }

                    // Remove /storage/ prefix if it exists
                    $cleanPath = str_replace('/storage/', '', $imagePath);
                @endphp

                <div class="gallery-item" onclick="openGalleryModal({{ $index }})">
                    <img src="{{ asset('storage/' . $cleanPath) }}" alt="Gallery Image {{ $index + 1 }}">
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No gallery images uploaded yet.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection

<!-- Gallery Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 bg-transparent position-relative">
            <!-- Close Button - Enhanced visibility -->
            <button type="button" class="lightbox-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"
                aria-label="Close">
            </button>

            <!-- Gallery Image -->
            <div class="modal-body p-0">
                <img id="galleryModalImage" src="" alt="Gallery Image"
                    class="w-100 h-100 object-fit-cover d-block mx-auto">
            </div>

            <!-- Optional Prev/Next Buttons - Also enhanced -->
            <button type="button" class="btn btn-dark position-absolute top-50 start-0 translate-middle-y"
                style="opacity:0.8; background-color: rgba(255,255,255,0.8); color: black; border: none; font-weight: bold; width: 40px; height: 40px; border-radius: 50%; box-shadow: 0 2px 8px rgba(0,0,0,0.3);"
                onclick="prevImage()">&lt;</button>
            <button type="button" class="btn btn-dark position-absolute top-50 end-0 translate-middle-y"
                style="opacity:0.8; background-color: rgba(255,255,255,0.8); color: black; border: none; font-weight: bold; width: 40px; height: 40px; border-radius: 50%; box-shadow: 0 2px 8px rgba(0,0,0,0.3);"
                onclick="nextImage()">&gt;</button>
        </div>
    </div>
</div>


@push('scripts')
    <script>
        let galleryImages = @json($gallery ?? []);
        let currentIndex = 0;

        function openGalleryModal(index) {
            if (!galleryImages || galleryImages.length === 0) return;
            currentIndex = index;

            const modal = new bootstrap.Modal(document.getElementById('galleryModal'));
            const modalImg = document.getElementById('galleryModalImage');

            // Get image path (handle both string and array formats)
            const currentImage = galleryImages[currentIndex];
            let imagePath;

            if (typeof currentImage === 'object' && currentImage !== null) {
                // New format: array with 'path' key
                imagePath = currentImage.path || '';
            } else {
                // Old format: simple string
                imagePath = currentImage;
            }

            // Remove /storage/ prefix if it exists
            const cleanPath = imagePath.replace('/storage/', '');
            modalImg.src = '{{ asset('storage/') }}/' + cleanPath;

            modal.show();
        }

        function prevImage() {
            currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
            const modalImg = document.getElementById('galleryModalImage');

            // Get image path (handle both string and array formats)
            const currentImage = galleryImages[currentIndex];
            let imagePath;

            if (typeof currentImage === 'object' && currentImage !== null) {
                imagePath = currentImage.path || '';
            } else {
                imagePath = currentImage;
            }

            const cleanPath = imagePath.replace('/storage/', '');
            modalImg.src = '{{ asset('storage/') }}/' + cleanPath;
        }

        function nextImage() {
            currentIndex = (currentIndex + 1) % galleryImages.length;
            const modalImg = document.getElementById('galleryModalImage');

            // Get image path (handle both string and array formats)
            const currentImage = galleryImages[currentIndex];
            let imagePath;

            if (typeof currentImage === 'object' && currentImage !== null) {
                imagePath = currentImage.path || '';
            } else {
                imagePath = currentImage;
            }

            const cleanPath = imagePath.replace('/storage/', '');
            modalImg.src = '{{ asset('storage/') }}/' + cleanPath;
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.getElementById('grillCarousel');
            if (!carousel) return;

            // Initialize carousel
            const bsCarousel = new bootstrap.Carousel(carousel, {
                interval: 5000,
                wrap: true,
                touch: true
            });

            // Handle video play/pause on carousel slide change
            carousel.addEventListener('slid.bs.carousel', function(event) {
                // Pause all videos
                document.querySelectorAll('#grillCarousel video').forEach(video => {
                    video.pause();
                });

                // Play video in the active slide if it exists
                const activeSlide = event.relatedTarget;
                const activeVideo = activeSlide.querySelector('video');
                if (activeVideo) {
                    // Use promise to handle autoplay restrictions
                    const playPromise = activeVideo.play();
                    if (playPromise !== undefined) {
                        playPromise.catch(error => {
                            console.log('Video autoplay prevented:', error);
                            // Show play button if autoplay fails
                            const overlay = activeSlide.querySelector('.video-overlay');
                            if (overlay) {
                                overlay.style.pointerEvents = 'auto';
                                overlay.style.opacity = '1';
                            }
                        });
                    }
                }
            });

            // Play video in active slide on load
            const activeSlide = document.querySelector('#grillCarousel .carousel-item.active');
            if (activeSlide) {
                const activeVideo = activeSlide.querySelector('video');
                if (activeVideo) {
                    activeVideo.play().catch(error => {
                        console.log('Initial video autoplay prevented:', error);
                    });
                }
            }

            // Add click to play/pause functionality for videos
            document.querySelectorAll('#grillCarousel .video-container').forEach(container => {
                const video = container.querySelector('video');
                const overlay = container.querySelector('.video-overlay');

                if (video && overlay) {
                    // Make overlay clickable
                    overlay.style.pointerEvents = 'auto';

                    overlay.addEventListener('click', function() {
                        if (video.paused) {
                            video.play();
                            overlay.style.opacity = '0';
                        } else {
                            video.pause();
                            overlay.style.opacity = '1';
                        }
                    });

                    // Show overlay when video is paused
                    video.addEventListener('pause', function() {
                        overlay.style.opacity = '1';
                    });

                    // Hide overlay when video is playing
                    video.addEventListener('play', function() {
                        overlay.style.opacity = '0';
                    });
                }
            });

            // Handle window resize for better mobile experience
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    // Force carousel to recalculate dimensions
                    bsCarousel.pause();
                    bsCarousel.cycle();
                }, 250);
            });

            // Pause carousel when hovering over interactive elements
            const interactiveElements = document.querySelectorAll(
                'video, .video-overlay, .carousel-control-prev, .carousel-control-next');
            interactiveElements.forEach(element => {
                element.addEventListener('mouseenter', function() {
                    bsCarousel.pause();
                });

                element.addEventListener('mouseleave', function() {
                    bsCarousel.cycle();
                });
            });

            // Function to handle video aspect ratio
            function handleVideoAspectRatio() {
                document.querySelectorAll('#grillCarousel .video-container').forEach(container => {
                    const video = container.querySelector('video');
                    if (!video) return;

                    // Remove existing classes
                    container.classList.remove('portrait');

                    // Check if video is loaded
                    if (video.videoWidth && video.videoHeight) {
                        if (video.videoHeight > video.videoWidth) {
                            container.classList.add('portrait');
                        }
                    } else {
                        // Wait for metadata to load
                        video.addEventListener('loadedmetadata', function() {
                            if (this.videoHeight > this.videoWidth) {
                                container.classList.add('portrait');
                            }
                        }, {
                            once: true
                        });
                    }
                });
            }

            // Initial call
            handleVideoAspectRatio();

            // Handle when carousel slides
            carousel.addEventListener('slid.bs.carousel', function(event) {
                // Small delay to ensure video is loaded
                setTimeout(handleVideoAspectRatio, 100);
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                handleVideoAspectRatio();
            });
        });

        // Category Modal Functions
        const categoryModal = new bootstrap.Modal(document.getElementById('categoryModal'));
        const categoryModalTitle = document.getElementById('categoryModalTitle');
        const categoryModalDesc = document.getElementById('categoryModalDesc');
        const categoryItemsContainer = document.getElementById('categoryItemsContainer');

        // Store menu data from PHP in JavaScript
        const menuData = @json($organizedMenu);

        function openCategoryModal(element) {
            const categoryId = element.dataset.categoryId;
            const categoryName = element.dataset.categoryName;
            const categoryDescription = element.dataset.categoryDescription;

            // Update modal title and description
            categoryModalTitle.textContent = categoryName;
            categoryModalDesc.textContent = categoryDescription || '';

            // Clear previous items
            categoryItemsContainer.innerHTML = '';

            // Get items for this category
            const categoryData = menuData[categoryId];
            if (categoryData && categoryData.items && categoryData.items.length > 0) {
                // Add items to modal
                categoryData.items.forEach((item, index) => {
                    const imagePath = item.image ? item.image.replace('/storage/', '') : '';
                    const imageUrl = item.image ? `{{ asset('storage/') }}/${imagePath}` : '';

                    const itemHtml = `
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="menu-item-card card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                            <div class="card-img-top" style="height: 160px; overflow: hidden; background-color: #f8f9fa;">
                                ${imageUrl ? `
                                                                                                                                                                                            <img src="${imageUrl}" 
                                                                                                                                                                                                 class="w-100 h-100 object-fit-cover transition-scale"
                                                                                                                                                                                                 alt="${item.name}"
                                                                                                                                                                                                 loading="lazy">
                                                                                                                                                                                        ` : `
                                                                                                                                                                                            <div class="w-100 h-100 bg-gradient-light d-flex align-items-center justify-content-center">
                                                                                                                                                                                                <i class="bi bi-egg-fried fs-2 text-muted"></i>
                                                                                                                                                                                            </div>
                                                                                                                                                                                        `}
                            </div>
                            <div class="card-body text-center p-3">
                                <h6 class="card-title fw-semibold mb-2 fs-6 text-dark">${item.name}</h6>
                                <p class="menu-description mb-0">
                                    ${item.description || ' '}
                                </p>
                            </div>
                        </div>
                    </div>
                `;
                    categoryItemsContainer.innerHTML += itemHtml;
                });
            } else {
                categoryItemsContainer.innerHTML = `
                <div class="col-12">
                    <div class="text-center py-4">
                        <i class="bi bi-egg-fried display-4 text-muted mb-3 opacity-50"></i>
                        <h5 class="text-muted fw-normal mb-2">No items in this category</h5>
                        <p class="text-muted small">Check back soon for updates!</p>
                    </div>
                </div>
            `;
            }

            // Show the modal
            categoryModal.show();
        }
    </script>
@endpush
