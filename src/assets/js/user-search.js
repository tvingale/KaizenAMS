/**
 * Reusable User Search Component for KaizenAuth Integration
 * Can be used in any form that needs to select a KaizenAuth user
 */

class UserSearchComponent {
    constructor(options = {}) {
        this.targetFieldId = options.targetFieldId || 'user_id';
        this.displayFieldId = options.displayFieldId || 'user_display';
        this.searchFieldId = options.searchFieldId || 'user_search';
        this.resultsContainerId = options.resultsContainerId || 'user_search_results';
        this.modalId = options.modalId || null;
        this.onSelect = options.onSelect || null;
        this.placeholder = options.placeholder || 'Search for user by name, email, or username...';
        this.searchTimeout = null;
        this.required = options.required || false;
        this.apiPath = options.apiPath || 'api/user_search.php'; // Configurable API path
    }

    /**
     * Initialize the user search component in the DOM
     */
    init() {
        const targetField = document.getElementById(this.targetFieldId);
        if (!targetField) {
            console.error('Target field not found:', this.targetFieldId);
            return;
        }

        // Hide the original numeric input
        targetField.type = 'hidden';

        // Create search container
        const container = document.createElement('div');
        container.className = 'user-search-container';

        // Create search input
        const searchInput = document.createElement('input');
        searchInput.type = 'text';
        searchInput.id = this.searchFieldId;
        searchInput.className = 'form-control';
        searchInput.placeholder = this.placeholder;
        if (this.required) {
            searchInput.required = true;
        }

        // Create results container
        const resultsContainer = document.createElement('div');
        resultsContainer.id = this.resultsContainerId;
        resultsContainer.className = 'user-search-results list-group position-absolute w-100 shadow-sm';
        resultsContainer.style.display = 'none';
        resultsContainer.style.maxHeight = '250px';
        resultsContainer.style.overflowY = 'auto';
        resultsContainer.style.zIndex = '1050';
        resultsContainer.style.backgroundColor = 'white';
        resultsContainer.style.border = '1px solid #dee2e6';
        resultsContainer.style.borderRadius = '0.25rem';
        resultsContainer.style.marginTop = '2px';

        // Create display field for selected user
        const displayField = document.createElement('div');
        displayField.id = this.displayFieldId;
        displayField.className = 'selected-user-display alert alert-success mt-2';
        displayField.style.display = 'none';

        // Assemble the component
        container.appendChild(searchInput);
        container.appendChild(resultsContainer);
        targetField.parentNode.insertBefore(container, targetField.nextSibling);
        targetField.parentNode.insertBefore(displayField, container.nextSibling);

        // Attach event listeners
        this.attachEventListeners();

        // If there's an existing value, load user info
        if (targetField.value) {
            this.loadExistingUser(targetField.value);
        }
    }

    /**
     * Attach event listeners to the search input
     */
    attachEventListeners() {
        const searchInput = document.getElementById(this.searchFieldId);
        const resultsContainer = document.getElementById(this.resultsContainerId);

        // Search on keyup
        searchInput.addEventListener('keyup', (e) => {
            const query = e.target.value.trim();

            if (this.searchTimeout) {
                clearTimeout(this.searchTimeout);
            }

            if (query.length < 2) {
                resultsContainer.style.display = 'none';
                return;
            }

            // Debounce search
            this.searchTimeout = setTimeout(() => {
                this.performSearch(query);
            }, 500);
        });

        // Clear button functionality
        searchInput.addEventListener('input', (e) => {
            if (!e.target.value) {
                this.clearSelection();
            }
        });

        // Hide results when clicking outside
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !resultsContainer.contains(e.target)) {
                resultsContainer.style.display = 'none';
            }
        });

        // Show results when focusing on non-empty input
        searchInput.addEventListener('focus', (e) => {
            if (e.target.value.trim().length >= 2 && resultsContainer.innerHTML) {
                resultsContainer.style.display = 'block';
            }
        });
    }

    /**
     * Perform user search via API
     */
    performSearch(query) {
        const resultsContainer = document.getElementById(this.resultsContainerId);

        // Show loading
        resultsContainer.innerHTML = '<div class="list-group-item"><i class="fas fa-spinner fa-spin"></i> Searching...</div>';
        resultsContainer.style.display = 'block';

        // Make API call
        fetch(this.apiPath + '?query=' + encodeURIComponent(query) + '&limit=10', {
            method: 'GET',
            credentials: 'same-origin'
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Search failed');
            }
            return response.json();
        })
        .then(data => {
            this.displayResults(data);
        })
        .catch(error => {
            console.error('Search error:', error);
            resultsContainer.innerHTML = '<div class="list-group-item text-danger"><i class="fas fa-exclamation-triangle"></i> Search failed</div>';
        });
    }

    /**
     * Display search results
     */
    displayResults(data) {
        const resultsContainer = document.getElementById(this.resultsContainerId);

        if (!data.success || !data.data || !data.data.users || data.data.users.length === 0) {
            resultsContainer.innerHTML = '<div class="list-group-item text-muted">No users found</div>';
            return;
        }

        let html = '';
        data.data.users.forEach(user => {
            const displayName = user.name || user.username || 'User #' + user.id;
            const email = user.email || 'No email';

            html += `
                <a href="#" class="list-group-item list-group-item-action user-search-result"
                   data-user-id="${user.id}"
                   data-username="${this.escapeHtml(user.username || '')}"
                   data-email="${this.escapeHtml(email)}"
                   data-name="${this.escapeHtml(displayName)}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="fw-bold">${this.escapeHtml(displayName)}</div>
                            <small class="text-muted">${this.escapeHtml(email)}</small><br>
                            <small class="text-muted">ID: ${user.id}</small>
                        </div>
                        <i class="fas fa-user-check text-primary"></i>
                    </div>
                </a>
            `;
        });

        resultsContainer.innerHTML = html;

        // Attach click handlers to results
        resultsContainer.querySelectorAll('.user-search-result').forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                this.selectUser(
                    item.dataset.userId,
                    item.dataset.username,
                    item.dataset.email,
                    item.dataset.name
                );
            });
        });
    }

    /**
     * Select a user from search results
     */
    selectUser(id, username, email, name) {
        const targetField = document.getElementById(this.targetFieldId);
        const searchInput = document.getElementById(this.searchFieldId);
        const displayField = document.getElementById(this.displayFieldId);
        const resultsContainer = document.getElementById(this.resultsContainerId);

        // Set the value
        targetField.value = id;

        // Update search input
        searchInput.value = name;
        searchInput.readOnly = true;
        searchInput.style.backgroundColor = '#d4edda';
        searchInput.style.borderColor = '#c3e6cb';

        // Show selected user display
        displayField.innerHTML = `
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-user-check text-success"></i>
                    <strong>Selected:</strong> ${this.escapeHtml(name)}
                    <span class="text-muted">(ID: ${id})</span>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="userSearch_${this.targetFieldId}.clearSelection()">
                    <i class="fas fa-times"></i> Clear
                </button>
            </div>
        `;
        displayField.style.display = 'block';

        // Hide results
        resultsContainer.style.display = 'none';

        // Call custom callback if provided
        if (this.onSelect) {
            this.onSelect(id, username, email, name);
        }
    }

    /**
     * Clear the current selection
     */
    clearSelection() {
        const targetField = document.getElementById(this.targetFieldId);
        const searchInput = document.getElementById(this.searchFieldId);
        const displayField = document.getElementById(this.displayFieldId);
        const resultsContainer = document.getElementById(this.resultsContainerId);

        // Clear values
        targetField.value = '';
        searchInput.value = '';
        searchInput.readOnly = false;
        searchInput.style.backgroundColor = '';
        searchInput.style.borderColor = '';

        // Hide displays
        displayField.style.display = 'none';
        resultsContainer.style.display = 'none';
    }

    /**
     * Load existing user info (for edit forms)
     */
    loadExistingUser(userId) {
        if (!userId || userId === '0') return;

        // For now, just show the ID
        // In a real implementation, you might want to fetch user details
        const searchInput = document.getElementById(this.searchFieldId);
        const displayField = document.getElementById(this.displayFieldId);

        searchInput.value = 'User #' + userId;
        searchInput.readOnly = true;
        searchInput.style.backgroundColor = '#d4edda';
        searchInput.style.borderColor = '#c3e6cb';

        displayField.innerHTML = `
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-user-check text-success"></i>
                    <strong>Selected:</strong> User ID: ${userId}
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="userSearch_${this.targetFieldId}.clearSelection()">
                    <i class="fas fa-times"></i> Clear
                </button>
            </div>
        `;
        displayField.style.display = 'block';
    }

    /**
     * Escape HTML to prevent XSS
     */
    escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return (text || '').toString().replace(/[&<>"']/g, m => map[m]);
    }
}

// Make it globally available for inline event handlers
window.UserSearchComponent = UserSearchComponent;