@extends('layouts.app')

@section('title', 'El Royalithos | Gallery')
@section('content')



<style>
    

    /*-------------HERO IMAGE--------------*/

    .hero-bg {
            background-image: url('image/1.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            /* Mobile and tablet: 70vh */
            min-height: 70vh;
        }

        /* Desktop: 100vh */
        @media (min-width: 1024px) {
            .hero-bg {
                min-height: 100vh;
            }
        }

        .hero-overlay {
            background: rgba(0, 0, 0, 0.6);
        }
        
        
    /*----------------GALLERY SHOW-----------*/
.gal-img {
    padding: 20px;
}
.image-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
  }
  
  .image-grid img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 0px;
    transition: transform 0.3s ease-in-out;
  }
  
  /* Adjust for Tablets (728px and up) */
  @media (min-width: 728px) {
    .image-grid {
        grid-template-columns: repeat(4, 1fr);
    }
  
    .image-grid img:nth-child(3n) {
        grid-column: span 2;
        grid-row: span 2;
    }
    .gal-img {
        padding: 35px;
    }
  }
  
  /* Adjust for Larger Screens (1024px and up) */
  @media (min-width: 1024px) {
    .image-grid {
        grid-template-columns: repeat(5, 1fr);
    }
  
    .image-grid img:nth-child(5n) {
        grid-column: span 1;
        grid-row: span 2;
    }
    .gal-img {
        padding: 50px;
    }
  }
  
  /* Hover effect */
  .image-grid img:hover {
    transform: scale(1.05);
  }
  
  /*--------------LIGHTBOX---------------*/
  
  #lightbox {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    z-index: 1000;
  }
  
  #lightbox.hidden {
    display: none;
  }
  
  .lightbox-header {
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 20px;
    color: white;
    font-size: 1.5em;
    position: absolute;
    top: 0;
    z-index: 10;
  }
  
  /* Updated SVG icon styling */
  .lightbox-header span {
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  
  .lightbox-header span svg {
    width: 24px;
    height: 24px;
    color: white;
    transition: color 0.3s ease;
  }
  
  .lightbox-header span:hover svg {
    color: #ccc;
  }
  
  #zoom-in, #zoom-out {
    margin-left: 20px;
  }
  
  .lightbox-content {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    width: 100%;
    height: 100%;
  }
  
  #lightbox-image-container {
    position: relative;
    overflow: hidden;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  #lightbox-image {
    max-width: 100%;
    max-height: 100%;
    transition: transform 0.3s ease;
    cursor: grab;
    position: relative;
  }
  
  /* Updated arrow styling */
  #prev-arrow, #next-arrow {
    color: white;
    position: absolute;
    cursor: pointer;
    z-index: 10;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
    border-radius: 50%;
    background: rgba(0, 0, 0, 0.5);
    transition: background 0.3s ease;
  }
  
  #prev-arrow:hover, #next-arrow:hover {
    background: rgba(0, 0, 0, 0.7);
  }
  
  #prev-arrow svg, #next-arrow svg {
    width: 32px;
    height: 32px;
    color: white;
  }
  
  #prev-arrow {
    left: 20px;
  }
  
  #next-arrow {
    right: 20px;
  }
  
  /* Image number styling */
  #image-number {
    color: white;
    font-size: 1rem;
    font-weight: normal;
  }



    
   
</style>


<section class="relative hero-bg flex items-center justify-center">
        <!-- Dark Overlay -->
        <div class="absolute inset-0 hero-overlay"></div>
        
        <!-- Hero Content -->
        <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="mb-8 animate-slide-in">
                <ol class="flex items-center justify-center space-x-2 text-sm text-white/80">
                    <li>
                        <a href="/" class="hover:text-white transition-colors duration-300">Home</a>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-white font-medium">Gallery</span>
                    </li>
                </ol>
            </nav>

            <!-- Main Title -->
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-playfair font-bold text-white mb-6 animate-fade-in-up">
                Gallery
            </h1>
            
            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-white/90 mb-8 leading-relaxed animate-fade-in-up max-w-2xl mx-auto">
                A visual journey through our moments and milestones.
            </p>

            <!-- Decorative Line -->
            <div class="flex items-center justify-center mb-8 animate-fade-in-up">
                <div class="h-px bg-white/30 w-16"></div>
                <div class="w-3 h-3 bg-gradient-brand rounded-full mx-4"></div>
                <div class="h-px bg-white/30 w-16"></div>
            </div>

           
        </div>

        
    </section>



   <section id="gal">
    <div class="gal-img">
        <div class="gal-img1">
            <div class="image-grid">
                @foreach($images as $index => $image)
                    <div class="image-container {{ $index >= 15 ? 'extra-image hidden' : '' }}">
                        <picture>
                            <source srcset="{{ $image->webp_url }}" type="image/webp">
                            <img 
                                src="{{ $image->thumbnail_url }}" 
                                data-full="{{ $image->image_url }}"
                                alt="{{ $image->alt ?? 'Gallery image' }}" 
                                loading="lazy"
                                decoding="async"
                                data-index="{{ $image->index }}"
                                class="gallery-image"
                                onload="this.style.opacity=1"
                                style="opacity: 0; transition: opacity 0.3s ease;"
                            >
                        </picture>
                    </div>
                @endforeach
            </div>
            @if(count($images) > 15)
                <div class="gallery-toggle-btn" style="text-align: center; margin-top: 1.5rem;">
                    <button id="toggleGalleryBtn" class="px-4 py-2  bg-gradient-brand text-white transition hover:bg-gradient-brand-reverse transition-all duration-300 transform hover:scale-105 font-medium">
                        See More
                    </button>
                </div>
            @endif
        </div>
    </div>
</section>



<div id="lightbox" class="hidden">
  <div class="lightbox-header">
      <span id="close-lightbox">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z"/>
          </svg>
      </span>
      <span id="zoom-in">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
              <path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2z"/>
          </svg>
      </span>
      <span id="zoom-out">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
              <path d="M5 11v2h14v-2z"/>
          </svg>
      </span>
      <span id="image-number"></span>
  </div>
  <div class="lightbox-content">
      <span id="prev-arrow">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
              <path d="M10.828 12l4.95 4.95-1.414 1.414L8 12l6.364-6.364 1.414 1.414z"/>
          </svg>
      </span>
      <div id="lightbox-image-container">
          <img id="lightbox-image" src="" alt="Lightbox Image">
      </div>
      <span id="next-arrow">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
              <path d="M13.172 12l-4.95-4.95 1.414-1.414L16 12l-6.364 6.364-1.414-1.414z"/>
          </svg>
      </span>
  </div>
</div>


<script>


  document.addEventListener('DOMContentLoaded', function() {
    // Progressive image loading
    const images = document.querySelectorAll('.gallery-image');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                const fullSrc = img.getAttribute('data-full');
                
                // Create a new image to preload the full version
                const fullImg = new Image();
                fullImg.onload = function() {
                    img.src = fullSrc;
                };
                fullImg.src = fullSrc;
                
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
    });


    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('toggleGalleryBtn');
        const extraImages = document.querySelectorAll('.extra-image');

        if (!toggleBtn) return;

        let expanded = false;

        toggleBtn.addEventListener('click', () => {
            expanded = !expanded;

            extraImages.forEach(img => {
                img.classList.toggle('hidden');
            });

            toggleBtn.textContent = expanded ? 'See Less' : 'See More';
        });
    });

    

    

</script>


@endsection