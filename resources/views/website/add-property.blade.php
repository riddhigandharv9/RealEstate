
@extends('website.layout.structure')

@section('title', 'Add Property - RentNest')
@section('description', 'List your property for rent or sale on RentNest platform')

@section('content')
    <!-- Form Section -->
    <section class="container">
        <div class="form-container">
            <form id="postListingForm">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Property Title</label>
                        <input type="text" placeholder="e.g. Modern Glass Villa" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" placeholder="City, State" required>
                    </div>

                    <div class="form-group">
                        <label>Property Type</label>
                        <select style="width: 100%; padding: 12px 16px; border: 1px solid var(--border); border-radius: var(--radius-sm); font-size: 1rem; outline: none;">
                            <option value="apartment">Apartment</option>
                            <option value="house">House</option>
                            <option value="commercial">Commercial Space</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Price per Month ($)</label>
                        <input type="number" placeholder="2500" required>
                    </div>

                    <div class="form-group">
                        <label>Square Footage</label>
                        <input type="number" placeholder="1200" required>
                    </div>

                    <div class="form-group">
                        <label>Bedrooms</label>
                        <input type="number" placeholder="2">
                    </div>

                    <div class="form-group">
                        <label>Bathrooms</label>
                        <input type="number" placeholder="2" required>
                    </div>

                    <div class="form-group full-width">
                        <label>Property Images</label>
                        <div class="image-upload">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <p>Drag and drop images here, or click to browse</p>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label>Description</label>
                        <textarea placeholder="Describe your property..."></textarea>
                    </div>

                    <div class="form-group full-width" style="margin-top: 24px;">
                        <button type="submit" class="btn btn-primary btn-full">Submit Listing</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        document.getElementById('postListingForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Your property listing has been submitted for moderation! It will appear on the site once approved by an admin.');
            window.location.href = 'index.html';
        });
    </script>
@endpush
