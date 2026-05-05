
@extends('website.layout.structure')

@section('title', 'Agent Profile - RentNest')
@section('description', 'View agent profile and their property listings on RentNest')


@section('content')
    <!-- Agent Header -->
    <header class="agent-profile-header">
        <div class="container header-grid">
            <div class="agent-primary-info">
                <div class="agent-photo-wrapper">
                    <img src="" alt="" id="agentImage" class="agent-profile-photo">
                </div>
                <div class="agent-meta">
                    <h1 id="agentName" class="agent-profile-name">Loading...</h1>
                    <span id="agentRole" class="agent-profile-role">Real Estate Expert</span>
                    <div class="agent-stats">
                        <div class="stat-item">
                            <span id="propertyCount" class="stat-value">0</span>
                            <span class="stat-label">Properties</span>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="stat-item">
                            <span class="stat-value">4.9</span>
                            <span class="stat-label">Rating</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="agent-contact-sidebar">
                <div class="contact-card">
                    <h3>Contact Information</h3>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <span class="label">Phone</span>
                            <span id="agentPhone" class="value">Loading...</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <span class="label">Email</span>
                            <span id="agentEmail" class="value">Loading...</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-certificate"></i>
                        <div>
                            <span class="label">Experience</span>
                            <span id="agentExperience" class="value">Loading...</span>
                        </div>
                    </div>
                    <button class="btn btn-primary btn-full mt-4">Send Message</button>
                </div>
            </div>
        </div>
    </header>

    <!-- Agent Properties Section -->
    <section class="properties-section">
        <div class="container">
            <h2 class="section-title" id="propertiesTitle">Active Listings</h2>
            <div class="property-grid" id="agentPropertiesGrid">
                <!-- Properties will be loaded here -->
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .agent-profile-header {
            padding: 160px 0 80px;
            background: linear-gradient(135deg, #4F46E5 0%, #1E1B4B 100%);
            color: white;
            clip-path: ellipse(150% 100% at 50% 0%);
        }

        .header-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .agent-primary-info {
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .agent-photo-wrapper {
            position: relative;
        }

        .agent-profile-photo {
            width: 220px;
            height: 220px;
            border-radius: 40px;
            object-fit: cover;
            border: 8px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            background: white;
        }

        .agent-profile-name {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 10px;
            letter-spacing: -2px;
        }

        .agent-profile-role {
            display: inline-block;
            padding: 6px 16px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 100px;
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .agent-stats {
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .stat-item {
            display: flex;
            flex-direction: column;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
        }

        .stat-label {
            font-size: 0.875rem;
            opacity: 0.7;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-divider {
            width: 1px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
        }

        /* Sidebar Contact Card */
        .contact-card {
            background: white;
            border-radius: 30px;
            padding: 40px;
            color: #1F2937;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
        }

        .contact-card h3 {
            font-size: 1.5rem;
            margin-bottom: 30px;
            font-weight: 700;
            color: #111827;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 25px;
        }

        .contact-item i {
            width: 44px;
            height: 44px;
            background: #EEF2FF;
            color: #4F46E5;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .contact-item .label {
            display: block;
            font-size: 0.75rem;
            color: #6B7280;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .contact-item .value {
            font-size: 1.125rem;
            font-weight: 600;
            color: #111827;
        }

        .mt-4 { margin-top: 20px; }

        .properties-section {
            padding: 100px 0;
            background: #F9FAFB;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 50px;
            color: #111827;
        }

        /* Property Cards Styling from Index */
        .property-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }

        .property-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.4s ease;
        }

        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .property-img {
            position: relative;
            height: 240px;
        }

        .property-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .property-tag {
            position: absolute;
            top: 20px;
            left: 20px;
            padding: 6px 16px;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            z-index: 2;
        }

        .property-tag.rent { background: #4F46E5; color: white; }
        .property-tag.sale { background: #10B981; color: white; }

        .like-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 2;
            transition: all 0.3s ease;
        }

        .like-btn:hover { background: #FEE2E2; color: #EF4444; }
        .like-btn.liked { background: #FEE2E2; color: #EF4444; }

        .property-content { padding: 25px; }

        .property-price {
            font-size: 1.5rem;
            font-weight: 800;
            color: #4F46E5;
            margin-bottom: 10px;
        }

        .property-price span {
            font-size: 0.875rem;
            color: #6B7280;
            font-weight: 400;
        }

        .property-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #111827;
        }

        .property-location {
            color: #6B7280;
            font-size: 0.875rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .property-features {
            display: flex;
            gap: 20px;
            padding: 20px 0;
            border-top: 1px solid #F3F4F6;
            margin-top: 20px;
        }

        .feature {
            font-size: 0.875rem;
            color: #4B5563;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .feature i { color: #4F46E5; }

        .property-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 20px;
        }

        .owner {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .owner img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .owner-info h4 {
            font-size: 0.875rem;
            font-weight: 600;
            margin: 0;
        }

        .owner-info p {
            font-size: 0.75rem;
            color: #6B7280;
            margin: 0;
        }

        @media (max-width: 1024px) {
            .header-grid { grid-template-columns: 1fr; gap: 40px; }
            .agent-primary-info { flex-direction: column; text-align: center; }
            .agent-stats { justify-content: center; }
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Get agent name from URL
        const urlParamsDetail = new URLSearchParams(window.location.search);
        const currentAgentName = urlParamsDetail.get('name');

        // Function to render agent profile and properties
        function loadAgentProfile() {
            const grid = document.getElementById('agentPropertiesGrid');
            
            if (!currentAgentName) {
                if (grid) grid.innerHTML = '<div style="text-align:center; padding: 40px; grid-column: 1/-1;"><h3>Agent Not Found</h3><p>Please select an agent from our <a href="/agents">Agents Page</a>.</p></div>';
                return;
            }

            // properties is globally available from script.js
            const agentProperties = properties.filter(prop => prop.owner.name === currentAgentName);
            
            if (agentProperties.length === 0) {
                 if (grid) grid.innerHTML = '<div style="text-align:center; padding: 40px; grid-column: 1/-1;"><h3>No Listings Found</h3><p>We couldn\'t find any properties for this agent. Please return to the <a href="/agents">Agents Page</a>.</p></div>';
                 document.getElementById('agentName').textContent = currentAgentName;
                 return;
            }

            const agent = agentProperties[0].owner;
            const extraData = {
                phone: "+91 98765 43210",
                email: `${agent.name.toLowerCase().replace(' ', '.')}@rentnest.com`,
                experience: "10+ years in Real Estate"
            };

            // Populate agent header
            const agentImageEl = document.getElementById('agentImage');
            agentImageEl.src = agent.avatar; 
            
            document.getElementById('agentName').textContent = agent.name;
            document.getElementById('agentRole').textContent = agent.role;
            document.getElementById('propertyCount').textContent = agentProperties.length;
            document.getElementById('agentPhone').textContent = extraData.phone;
            document.getElementById('agentEmail').textContent = extraData.email;
            document.getElementById('agentExperience').textContent = extraData.experience;

            // Render properties
            grid.innerHTML = '';

            agentProperties.forEach(property => {
                const card = document.createElement('div');
                card.className = 'property-card';
                
                const featuresHtml = property.type === 'commercial' 
                    ? `<div class="feature"><i class="fa-solid fa-vector-square"></i> ${property.sqft} sqft</div>
                       <div class="feature"><i class="fa-solid fa-bath"></i> ${property.baths} Bath</div>`
                    : `<div class="feature"><i class="fa-solid fa-bed"></i> ${property.beds} Bed</div>
                       <div class="feature"><i class="fa-solid fa-bath"></i> ${property.baths} Bath</div>
                       <div class="feature"><i class="fa-solid fa-vector-square"></i> ${property.sqft} sqft</div>`;

                card.innerHTML = `
                    <div class="property-img">
                        <span class="property-tag ${property.rentOrSale}">For ${property.rentOrSale}</span>
                        <button class="like-btn" data-id="${property.id}"><i class="fa-regular fa-heart"></i></button>
                        <img src="${property.image}" alt="${property.title}">
                    </div>
                    <div class="property-content">
                        <div class="property-price">₹${property.price.toLocaleString('en-IN')}<span>/month</span></div>
                        <h3 class="property-title">${property.title}</h3>
                        <div class="property-location"><i class="fa-solid fa-location-dot"></i> ${property.location}</div>
                        <div class="property-features">
                            ${featuresHtml}
                        </div>
                        <div class="property-footer">
                            <div class="owner">
                                <img src="${property.owner.avatar}" alt="${property.owner.name}">
                                <div class="owner-info">
                                    <h4>${property.owner.name}</h4>
                                    <p>${property.owner.role}</p>
                                </div>
                            </div>
                            <button class="btn btn-outline view-details-btn" data-id="${property.id}" style="padding: 8px 16px; font-size: 0.875rem;">View</button>
                        </div>
                    </div>
                `;
                grid.appendChild(card);

                // Add view button event
                const viewBtn = card.querySelector('.view-details-btn');
                viewBtn.addEventListener('click', () => {
                    window.location.href = `/property-details?id=${property.id}`;
                });

                // Add like button event
                const likeBtn = card.querySelector('.like-btn');
                const favorites = JSON.parse(localStorage.getItem('favorites') || '[]');
                if (favorites.includes(property.id)) {
                    likeBtn.classList.add('liked');
                    likeBtn.innerHTML = '<i class="fa-solid fa-heart"></i>';
                }
                likeBtn.addEventListener('click', () => {
                    if (localStorage.getItem('isLoggedIn') !== 'true') {
                        alert('Please login to add properties to favorites.');
                        return;
                    }
                    let currentFavorites = JSON.parse(localStorage.getItem('favorites') || '[]');
                    if (currentFavorites.includes(property.id)) {
                        currentFavorites = currentFavorites.filter(id => id !== property.id);
                        likeBtn.classList.remove('liked');
                        likeBtn.innerHTML = '<i class="fa-regular fa-heart"></i>';
                    } else {
                        currentFavorites.push(property.id);
                        likeBtn.classList.add('liked');
                        likeBtn.innerHTML = '<i class="fa-solid fa-heart"></i>';
                    }
                    localStorage.setItem('favorites', JSON.stringify(currentFavorites));
                });
            });
        }

        // Initialize Agent Profile
        // We use a small timeout to ensure script.js has finished running
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(loadAgentProfile, 100);
        });
    </script>
@endpush