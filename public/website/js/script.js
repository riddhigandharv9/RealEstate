const properties = window.properties || [];

// DOM Elements
const propertyGrid = document.getElementById('propertyGrid');
const searchBtn = document.getElementById('searchBtn');
const filterLocation = document.getElementById('filterLocation');
const filterType = document.getElementById('filterType');
const filterPrice = document.getElementById('filterPrice');
const adminLoginBtn = document.getElementById('adminLoginBtn');
const adminModal = document.getElementById('adminModal');
const closeAdminModal = document.getElementById('closeAdminModal');
const adminForm = document.getElementById('adminForm');

const userLoginBtn = document.getElementById('userLoginBtn');
const userLoginModal = document.getElementById('userLoginModal');
const closeUserLoginModal = document.getElementById('closeUserLoginModal');
const userLoginForm = document.getElementById('userLoginForm');
const adminLoginLink = document.getElementById('adminLoginLink');

const userSignUpBtn = document.getElementById('userSignUpBtn');
const userSignUpModal = document.getElementById('userSignUpModal');
const closeUserSignUpModal = document.getElementById('closeUserSignUpModal');
const userSignUpForm = document.getElementById('userSignUpForm');
const switchToSignUp = document.getElementById('switchToSignUp');
const switchToLogin = document.getElementById('switchToLogin');

// Function to update navigation buttons based on login status
function updateNavButtons() {
    const isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';
    const userName = localStorage.getItem('userName') || 'User';
    
    const navActions = document.querySelector('.nav-actions');
    if (navActions) {
        if (isLoggedIn) {
            navActions.innerHTML = `
                <a href="add-property" class="btn btn-outline" style="border: none;">Post Listing</a>
                <span class="user-greeting">Hello, ${userName}</span>
                <a href="#" class="btn btn-outline" id="logoutBtn">Logout</a>
                <a href="wishlist" class="btn btn-primary">Wishlist</a>
            `;
            // Add logout event
            const logoutBtn = document.getElementById('logoutBtn');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    localStorage.removeItem('isLoggedIn');
                    localStorage.removeItem('userName');
                    localStorage.removeItem('favorites');
                    updateNavButtons();
                    alert('Logged out successfully.');
                });
            }
        } else {
            navActions.innerHTML = `
                <a href="/add-property" class="btn btn-outline" style="border: none;">Post Listing</a>
                <a href="#" class="btn btn-outline" id="userLoginBtn">Login</a>
                <a href="#" class="btn btn-primary" id="userSignUpBtn">Sign Up</a>
            `;
            
            // Re-attach listeners for dynamically created buttons
            const loginBtn = document.getElementById('userLoginBtn');
            const signUpBtn = document.getElementById('userSignUpBtn');
            
            if (loginBtn && userLoginModal) {
                loginBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    userLoginModal.classList.add('show');
                });
            }
            if (signUpBtn && userSignUpModal) {
                signUpBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    userSignUpModal.classList.add('show');
                });
            }
        }
    }
}

// Initialize app
function init() {
    // updateNavButtons(); // Disabled: Laravel Blade now handles navigation auth state natively
    // Do not auto-render properties on init since Blade now handles server-side rendering
    // if (propertyGrid) {
    //     renderProperties(properties);
    // }
}

// Function to render property cards
function renderProperties(data) {
    if (!propertyGrid) return;
    propertyGrid.innerHTML = '';
    
    if (data.length === 0) {
        propertyGrid.innerHTML = '<div style="grid-column: 1/-1; text-align:center; padding: 40px; color: var(--text-light);">No properties found matching your criteria. Try adjusting your search.</div>';
        return;
    }

    data.forEach(property => {
        const card = document.createElement('div');
        card.className = 'property-card';
        
        // Bed/Bath/Sqft string
        const featuresHtml = property.type === 'commercial' 
            ? `<div class="feature"><i class="fa-solid fa-vector-square"></i> ${property.sqft} sqft</div>
               <div class="feature"><i class="fa-solid fa-bath"></i> ${property.baths} Bath</div>`
            : `<div class="feature"><i class="fa-solid fa-bed"></i> ${property.beds} Bed</div>
               <div class="feature"><i class="fa-solid fa-bath"></i> ${property.baths} Bath</div>
               <div class="feature"><i class="fa-solid fa-vector-square"></i> ${property.sqft} sqft</div>`;

        card.innerHTML = `
            <div class="property-img">
                <span class="property-tag ${property.rent_or_sale}">For ${property.rent_or_sale}</span>
                <button class="like-btn"><i class="fa-regular fa-heart"></i></button>
                <img src="${property.image}" alt="${property.title}">
            </div>
            <div class="property-content">
                <div class="property-price">₹${Number(property.price).toLocaleString('en-IN')}<span>/month</span></div>
                <h3 class="property-title">${property.title}</h3>
                <div class="property-location"><i class="fa-solid fa-location-dot"></i> ${property.location}</div>
                <div class="property-features">
                    ${featuresHtml}
                </div>
                <div class="property-footer">
                    <div class="owner">
                        <img src="${property.user?.profile_image || '/website/images/default-avatar.png'}" alt="${property.user?.name}">
                        <div class="owner-info">
                            <h4>${property.user?.name}</h4>
                            <p>${property.user?.role}</p>
                        </div>
                    </div>
                    <button class="btn btn-outline view-details-btn" data-id="${property.id}" style="padding: 8px 16px; font-size: 0.875rem;">View</button>
                </div>
            </div>
        `;
        propertyGrid.appendChild(card);

        // Add event listener to view button
        const viewBtn = card.querySelector('.view-details-btn');
        viewBtn.addEventListener('click', () => {
            window.location.href = `/property-details?id=${property.id}`;
        });

        // Add event listener to like button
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
            let favorites = JSON.parse(localStorage.getItem('favorites') || '[]');
            if (favorites.includes(property.id)) {
                favorites = favorites.filter(id => id !== property.id);
                likeBtn.classList.remove('liked');
                likeBtn.innerHTML = '<i class="fa-regular fa-heart"></i>';
            } else {
                favorites.push(property.id);
                likeBtn.classList.add('liked');
                likeBtn.innerHTML = '<i class="fa-solid fa-heart"></i>';
            }
            localStorage.setItem('favorites', JSON.stringify(favorites));
        });
    });
}

// Search / Filter Logic
if (searchBtn) {
    searchBtn.addEventListener('click', () => {
        const term = filterLocation ? filterLocation.value.toLowerCase() : '';
        const type = filterType ? filterType.value : 'all';
        const priceStr = filterPrice ? filterPrice.value : 'any';

        const filtered = properties.filter(prop => {
            // Location Match
            const matchLocation = prop.location.toLowerCase().includes(term) || prop.title.toLowerCase().includes(term);
            // Type Match
            const matchType = type === 'all' || prop.type === type;
            // Price Match
            let matchPrice = true;
            if (priceStr !== 'any') {
                matchPrice = prop.price <= parseInt(priceStr);
            }
            
            return matchLocation && matchType && matchPrice;
        });

        renderProperties(filtered);
        
        // Smooth scroll to results
        const resultsSection = document.getElementById('propertyGrid') || document.getElementById('properties');
        if (resultsSection) {
            resultsSection.scrollIntoView({ behavior: 'smooth' });
        }
    });
}

// User Modal Logic
if (userLoginModal) {
    if (userLoginBtn) {
        userLoginBtn.addEventListener('click', (e) => {
            e.preventDefault();
            userLoginModal.classList.add('show');
        });
    }
    if (closeUserLoginModal) {
        closeUserLoginModal.addEventListener('click', () => {
            userLoginModal.classList.remove('show');
        });
    }
    if (userLoginForm) {
        userLoginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            localStorage.setItem('isLoggedIn', 'true');
            localStorage.setItem('userName', document.getElementById('userLoginEmail').value.split('@')[0] || 'User');
            alert('Welcome back! You are now securely logged in.');
            userLoginModal.classList.remove('show');
            updateNavButtons();
        });
    }
}

// Sign Up Modal Logic
if (userSignUpModal) {
    if (userSignUpBtn) {
        userSignUpBtn.addEventListener('click', (e) => {
            e.preventDefault();
            userSignUpModal.classList.add('show');
        });
    }
    if (closeUserSignUpModal) {
        closeUserSignUpModal.addEventListener('click', () => {
            userSignUpModal.classList.remove('show');
        });
    }
    if (userSignUpForm) {
        userSignUpForm.addEventListener('submit', (e) => {
            e.preventDefault();
            localStorage.setItem('isLoggedIn', 'true');
            localStorage.setItem('userName', document.getElementById('userSignUpName').value || 'User');
            alert('Account created successfully! Welcome to RentNest.');
            userSignUpModal.classList.remove('show');
            updateNavButtons();
        });
    }
}

// Modal Switching Logic
if (switchToSignUp) {
    switchToSignUp.addEventListener('click', (e) => {
        e.preventDefault();
        if (userLoginModal) userLoginModal.classList.remove('show');
        if (userSignUpModal) userSignUpModal.classList.add('show');
    });
}
if (switchToLogin) {
    switchToLogin.addEventListener('click', (e) => {
        e.preventDefault();
        if (userSignUpModal) userSignUpModal.classList.remove('show');
        if (userLoginModal) userLoginModal.classList.add('show');
    });
}

// Admin Modal Logic
const adminTrigger = adminLoginLink || adminLoginBtn;
if (adminTrigger && adminModal) {
    adminTrigger.addEventListener('click', (e) => {
        e.preventDefault();
        adminModal.classList.add('show');
    });
}
if (closeAdminModal && adminModal) {
    closeAdminModal.addEventListener('click', () => {
        adminModal.classList.remove('show');
    });
}
if (adminForm && adminModal) {
    adminForm.addEventListener('submit', (e) => {
        e.preventDefault();
        adminModal.classList.remove('show');
        window.location.href = 'admin-dashboard.html';
    });
}

// Close modals when clicking outside
window.addEventListener('click', (e) => {
    if (adminModal && e.target === adminModal) adminModal.classList.remove('show');
    if (userLoginModal && e.target === userLoginModal) userLoginModal.classList.remove('show');
    if (userSignUpModal && e.target === userSignUpModal) userSignUpModal.classList.remove('show');
});

// Run Init
document.addEventListener('DOMContentLoaded', init);
