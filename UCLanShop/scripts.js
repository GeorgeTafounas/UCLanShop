document.addEventListener('DOMContentLoaded', function() {
    
    const filterDropdown = document.getElementById('categoryFilter');
    const productGrid = document.getElementById('productGrid');
    const categoryTitle = document.getElementById('category-title');
    const loadingIndicator = document.createElement('div');
    loadingIndicator.className = 'loading-indicator';
    loadingIndicator.innerHTML = '<div class="spinner"></div><p>Loading products...</p>';

      
    let currentCategory = '';
    let currentProducts = [];

    
    function init() {
        setupEventListeners();
        loadProducts();
    }

    function setupEventListeners() {
        filterDropdown.addEventListener('change', handleFilterChange);
    }

    function handleFilterChange(e) {
        const category = e.target.value;
        
        if (category === currentCategory) return;

        currentCategory = category;
        loadProducts(category);
    }

    async function loadProducts(category = '') {
        try {
            productGrid.innerHTML = '';
            productGrid.appendChild(loadingIndicator);
            
            const response = await fetch(`get_products.php?category=${encodeURIComponent(category)}`);
            
            const data = await response.json();
            
            currentProducts = data.products;
            renderProducts();
            updateCategoryTitle(category);
            
        } catch (error) {
            console.error('Error loading products:', error);
            showError(error.message);
        }
    }

    function renderProducts() {
        productGrid.innerHTML = '';
        
        if (currentProducts.length === 0) {
            productGrid.innerHTML = '<p class="no-products">No products found in this category.</p>';
            return;
        }
        
        currentProducts.forEach(product => {
            const productCard = createProductCard(product);
            productGrid.appendChild(productCard);
        });
    }

    function createProductCard(product) {
        const card = document.createElement('div');
        card.className = 'product-card';
        card.innerHTML = `
            <img src="${escapeHtml(product.image)}" alt="${escapeHtml(product.title)}">
            <h3>${escapeHtml(product.title)}</h3>
            <p class="description">${escapeHtml(product.desc)}</p>
            <p class="price">£${parseFloat(product.price).toFixed(2)}</p>
            <button class="add-to-cart" data-id="${escapeHtml(product.id)}">Add to Cart</button>
            <a href="item.php?id=${escapeHtml(product.id)}" class="view-details">Read More</a>
        `;
        return card;
    }

    function updateCategoryTitle(category) {
        if (!categoryTitle) return;
        
        let title = 'All Products';
        if (category) {
            title = category
                .replace('UCLan ', '')
                .replace('Logo ', '')
                .replace('Tshirt', 'T-Shirt');
        }
        categoryTitle.textContent = `${title} (${currentProducts.length})`;
    }

    function showError(message) {
        productGrid.innerHTML = `
            <div class="error-message">
                <p>${escapeHtml(message)}</p>
                <button class="retry-btn">Retry</button>
            </div>
        `;
        
        const retryBtn = productGrid.querySelector('.retry-btn');
        if (retryBtn) {
            retryBtn.addEventListener('click', () => loadProducts(currentCategory));
        }
    }

    function escapeHtml(unsafe) {
        const div = document.createElement('div');
        div.appendChild(document.createTextNode(unsafe));
        return div.innerHTML;
    }
    

    init();
});
