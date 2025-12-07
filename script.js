// ===== Theme Management =====
const themeToggle = document.getElementById('theme-toggle');
const html = document.documentElement;

// Load saved theme or default to light
const savedTheme = localStorage.getItem('theme') || 'light';
html.setAttribute('data-theme', savedTheme);

// Theme toggle handler
if (themeToggle) {
    themeToggle.addEventListener('click', () => {
        const currentTheme = html.getAttribute('data-theme');
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        html.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
    });
}

// ===== Navigation =====
const letsGoBtn = document.getElementById('lets-go-btn');
if (letsGoBtn) {
    letsGoBtn.addEventListener('click', () => {
        window.location.href = 'login.php';
    });
}

const getStartedBtn = document.getElementById('get-started-btn');
if (getStartedBtn) {
    getStartedBtn.addEventListener('click', () => {
        window.location.href = 'login.php';
    });
}

// ===== Tab Management =====
const tabButtons = document.querySelectorAll('.tab-button');
const tabContents = document.querySelectorAll('.tab-content');

tabButtons.forEach(button => {
    button.addEventListener('click', () => {
        const targetTab = button.getAttribute('data-tab');

        // Remove active class from all tabs and contents
        tabButtons.forEach(btn => btn.classList.remove('active'));
        tabContents.forEach(content => content.classList.remove('active'));

        // Add active class to clicked tab and corresponding content
        button.classList.add('active');
        document.getElementById(targetTab).classList.add('active');
    });
});

// ===== Category Filtering =====
const categoryTags = document.querySelectorAll('.category-tag');
let activeCategory = 'all';

categoryTags.forEach(tag => {
    tag.addEventListener('click', () => {
        // Remove active class from all tags
        categoryTags.forEach(t => t.classList.remove('active'));

        // Add active class to clicked tag
        tag.classList.add('active');

        // Update active category
        activeCategory = tag.getAttribute('data-category');

        // Filter cards (will be implemented when cards are loaded)
        filterCards(activeCategory);
    });
});

function filterCards(category) {
    const myCards = document.querySelectorAll('#my-cards-grid .flash-card');
    const publicCards = document.querySelectorAll('#public-cards-grid .flash-card');

    const allCards = [...myCards, ...publicCards];

    allCards.forEach(card => {
        const cardCategory = card.getAttribute('data-category');
        if (category === 'all' || cardCategory === category) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// ===== Modal Management =====
const createCardModal = document.getElementById('create-card-modal');
const createMyCardBtn = document.getElementById('create-my-card');
const closeModalBtn = document.getElementById('close-modal');
const cancelCardBtn = document.getElementById('cancel-card');

if (createMyCardBtn) {
    createMyCardBtn.addEventListener('click', () => {
        createCardModal.classList.add('active');
    });
}

if (closeModalBtn) {
    closeModalBtn.addEventListener('click', () => {
        createCardModal.classList.remove('active');
        resetCardForm();
    });
}

if (cancelCardBtn) {
    cancelCardBtn.addEventListener('click', () => {
        createCardModal.classList.remove('active');
        resetCardForm();
    });
}

// ===== Edit Profile Modal =====
const editProfileModal = document.getElementById('edit-profile-modal');
const editProfileBtns = document.querySelectorAll('.edit-profile-btn');
const closeProfileModalBtn = document.getElementById('close-profile-modal');
const cancelProfileEditBtn = document.getElementById('cancel-profile-edit');

if (editProfileBtns) {
    editProfileBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            if (editProfileModal) editProfileModal.classList.add('active');
        });
    });
}

if (closeProfileModalBtn) {
    closeProfileModalBtn.addEventListener('click', () => {
        editProfileModal.classList.remove('active');
    });
}

if (cancelProfileEditBtn) {
    cancelProfileEditBtn.addEventListener('click', () => {
        editProfileModal.classList.remove('active');
    });
}

if (editProfileModal) {
    editProfileModal.addEventListener('click', (e) => {
        if (e.target === editProfileModal) {
            editProfileModal.classList.remove('active');
        }
    });

    // Handle URL parameters for success/error messages
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('success')) {
        alert(urlParams.get('success'));
        // Clean URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    if (urlParams.has('error')) {
        alert(urlParams.get('error'));
        // Re-open modal if there was an error to correct it (optional, but good UX)
        // editProfileModal.classList.add('active'); 
        window.history.replaceState({}, document.title, window.location.pathname);
    }
}

// Close modal when clicking outside
if (createCardModal) {
    createCardModal.addEventListener('click', (e) => {
        if (e.target === createCardModal) {
            createCardModal.classList.remove('active');
            resetCardForm();
        }
    });
}

// ===== Flash Card Creation =====
const cardForm = document.getElementById('card-form');
let myCards = JSON.parse(localStorage.getItem('myCards')) || [];

if (cardForm) {
    cardForm.addEventListener('submit', (e) => {
        e.preventDefault();

        const category = document.getElementById('card-category').value;
        const question = document.getElementById('card-question').value;
        const answer = document.getElementById('card-answer').value;

        const newCard = {
            id: Date.now(),
            category,
            question,
            answer,
            createdAt: new Date().toISOString()
        };

        myCards.push(newCard);
        localStorage.setItem('myCards', JSON.stringify(myCards));

        renderMyCards();
        createCardModal.classList.remove('active');
        resetCardForm();
    });
}

function resetCardForm() {
    if (cardForm) {
        cardForm.reset();
    }
}

// ===== Render Cards =====
function renderMyCards() {
    const myCardsGrid = document.getElementById('my-cards-grid');

    if (!myCardsGrid) return;

    if (myCards.length === 0) {
        myCardsGrid.innerHTML = `
            <div class="empty-state">
                <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="10" y="20" width="60" height="40" rx="4" stroke="currentColor" stroke-width="2" fill="none"/>
                    <path d="M40 35V45M35 40H45" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <p>No cards yet. Create your first flashcard!</p>
            </div>
        `;
        return;
    }

    myCardsGrid.innerHTML = myCards.map(card => `
        <div class="flash-card" data-category="${card.category}" data-id="${card.id}">
            <div class="flash-card-inner">
                <div class="flash-card-front">
                    <span class="flash-card-category">${capitalizeFirst(card.category)}</span>
                    <div class="flash-card-label">Question</div>
                    <div class="flash-card-question">${escapeHtml(card.question)}</div>
                </div>
                <div class="flash-card-back">
                    <span class="flash-card-category">${capitalizeFirst(card.category)}</span>
                    <div class="flash-card-label">Answer</div>
                    <div class="flash-card-answer">${escapeHtml(card.answer)}</div>
                </div>
            </div>
        </div>
    `).join('');

    // Add click event listeners for flip effect
    addFlipListeners();

    // Apply current filter
    filterCards(activeCategory);
}

// Public cards array (will be populated from database)
let publicCards = [];

async function fetchAndRenderPublicCards() {
    try {
        const response = await fetch('fetch_public_cards.php');
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        publicCards = await response.json();
    } catch (error) {
        console.error('Error fetching public cards:', error);
        // Fallback to empty array or handle error visually if needed
        publicCards = [];
    }

    // Once fetched, render them
    renderPublicCards();
}

function renderPublicCards() {
    const publicCardsGrid = document.getElementById('public-cards-grid');

    if (!publicCardsGrid) return;

    if (publicCards.length === 0) {
        publicCardsGrid.innerHTML = `
            <div class="empty-state">
                <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="10" y="20" width="60" height="40" rx="4" stroke="currentColor" stroke-width="2" fill="none"/>
                    <circle cx="40" cy="40" r="8" stroke="currentColor" stroke-width="2" fill="none"/>
                </svg>
                <p>No public cards available. Check back later!</p>
            </div>
        `;
        return;
    }

    publicCardsGrid.innerHTML = publicCards.map(card => `
        <div class="flash-card" data-category="${card.category}" data-id="${card.id}">
            <div class="flash-card-inner">
                <div class="flash-card-front">
                    <span class="flash-card-category">${capitalizeFirst(card.category || 'General')}</span>
                    <div class="flash-card-label">Question</div>
                    <div class="flash-card-question">${escapeHtml(card.question)}</div>
                </div>
                <div class="flash-card-back">
                    <span class="flash-card-category">${capitalizeFirst(card.category || 'General')}</span>
                    <div class="flash-card-label">Answer</div>
                    <div class="flash-card-answer">${escapeHtml(card.answer)}</div>
                </div>
            </div>
        </div>
    `).join('');

    // Add click event listeners for flip effect
    addFlipListeners();

    // Apply current filter
    filterCards(activeCategory);
}

// ===== Flip Card Functionality =====
function addFlipListeners() {
    const flashCards = document.querySelectorAll('.flash-card');
    flashCards.forEach(card => {
        card.addEventListener('click', function () {
            this.classList.toggle('flipped');
        });
    });
}

// ===== Utility Functions =====
function capitalizeFirst(str) {
    if (!str) return '';
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ===== Initialize on Page Load =====
document.addEventListener('DOMContentLoaded', () => {
    // Render local cards locally
    renderMyCards();

    // Fetch and render public cards from DB
    fetchAndRenderPublicCards();

    // Check user login status (Dynamic)
    updateUserStatus();

    // Setup dropdown for static pages (like dashboard.php)
    setupUserDropdown();
});

// ===== User Status Management =====
async function updateUserStatus() {
    const userProfileContainer = document.getElementById('user-profile');
    if (!userProfileContainer) return;

    try {
        const response = await fetch('get_user_status.php');
        const data = await response.json();

        if (data.loggedIn) {
            userProfileContainer.innerHTML = `
                <div class="user-dropdown-container">
                    <div class="avatar-small" id="user-avatar-btn" title="${data.firstName} ${data.lastName}">
                        ${data.initials}
                    </div>
                    <div class="dropdown-menu" id="user-dropdown-menu">
                        <a href="dashboard.php" class="dropdown-item">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="3" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                                <rect x="14" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                                <rect x="14" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                                <rect x="3" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                            </svg>
                            Dashboard
                        </a>
                        <a href="logout.php" class="dropdown-item">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16 17L21 12L16 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Logout
                        </a>
                    </div>
                </div>
            `;

            // Dropdown Toggle Logic
            setupUserDropdown();

            // Optionally redirect "Get Started" buttons to dashboard or hide them if needed
            const getStartedBtn = document.getElementById('get-started-btn');
            if (getStartedBtn) {
                getStartedBtn.textContent = 'GO TO DASHBOARD';
                getStartedBtn.onclick = () => window.location.href = 'dashboard.php';
            }
        } else {
            userProfileContainer.innerHTML = `
                <a href="login.php" class="auth-link-nav" style="text-decoration: none; color: var(--text-color); font-weight: 600; margin-right: 10px;">Login</a>
            `;
        }
    } catch (error) {
        console.error('Error fetching user status:', error);
    }
}

function setupUserDropdown() {
    const avatarBtn = document.getElementById('user-avatar-btn');
    const dropdownMenu = document.getElementById('user-dropdown-menu');

    if (avatarBtn && dropdownMenu) {
        // Remove existing listeners to prevent duplicates if called multiple times
        // actually easier to just clone and replace or just ensure we don't bind twice.
        // For simplicity in this context, we'll assume simple re-binding is fine or use a flag,
        // but replacing the element is a quick way to clear listeners.
        // However, cloning removes the reference.
        // Let's just add the listener. If it's the same function reference it won't duplicate, 
        // but here it's an anonymous function.
        // Better: check if it already has a custom attribute or just be careful.
        // Since we call it once on load and once on injection, there's no overlap for a single element 
        // because the element is either static OR injected.

        // Clean up old listener if possible? No easy way without named functions.
        // But for this use case: static dashboard calls it once. Dynamic home calls it once.
        // They don't overlap on the same element.

        avatarBtn.onclick = (e) => {
            e.stopPropagation();
            dropdownMenu.classList.toggle('active');
        };

        document.onclick = (e) => {
            if (!dropdownMenu.contains(e.target) && !avatarBtn.contains(e.target)) {
                dropdownMenu.classList.remove('active');
            }
        };
    }
}
