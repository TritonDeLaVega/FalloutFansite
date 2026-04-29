// Gestion du panier avec sessionStorage
class ShoppingCart {
    constructor() {
        this.storageKey = 'falloutCart';
        this.cart = this.loadCart();
    }

    loadCart() {
        const saved = sessionStorage.getItem(this.storageKey);
        return saved ? JSON.parse(saved) : [];
    }

    saveCart() {
        sessionStorage.setItem(this.storageKey, JSON.stringify(this.cart));
    }

    addItem(item) {
        const existingItem = this.cart.find(i => i.nom === item.nom);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            this.cart.push({
                nom: item.nom,
                prix: parseFloat(item.prix.replace('€', '')),
                quantity: 1
            });
        }
        this.saveCart();
        this.updateUI();
    }

    removeItem(nom) {
        this.cart = this.cart.filter(i => i.nom !== nom);
        this.saveCart();
        this.updateUI();
    }

    updateQuantity(nom, quantity) {
        const item = this.cart.find(i => i.nom === nom);
        if (item) {
            item.quantity = Math.max(1, quantity);
            this.saveCart();
            this.updateUI();
        }
    }

    getTotal() {
        return this.cart.reduce((sum, item) => sum + (item.prix * item.quantity), 0).toFixed(2);
    }

    getItemCount() {
        return this.cart.reduce((sum, item) => sum + item.quantity, 0);
    }

    isEmpty() {
        return this.cart.length === 0;
    }

    clear() {
        this.cart = [];
        this.saveCart();
        this.updateUI();
    }

    updateUI() {
        const cartCount = document.getElementById('cart-count');
        if (cartCount) {
            cartCount.textContent = this.getItemCount();
        }
    }

    getCartData() {
        return {
            items: this.cart,
            total: this.getTotal()
        };
    }
}

// Initialiser le panier
const cart = new ShoppingCart();

// Attacher les event listeners aux boutons "Acheter"
document.addEventListener('DOMContentLoaded', () => {
    const buyButtons = document.querySelectorAll('.buy-btn');
    buyButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const item = e.target.closest('.carousel-item');
            const nom = item.querySelector('h3').textContent;
            const prix = item.querySelector('p').textContent;
            
            cart.addItem({ nom, prix });
            
            // Feedback visuel
            btn.textContent = '✓ Ajouté !';
            setTimeout(() => {
                btn.textContent = 'Acheter';
            }, 1500);
        });
    });

    // Initialiser le compteur du panier
    cart.updateUI();
});

// Afficher/masquer le panier
function toggleCart() {
    const modal = document.getElementById('cart-modal');
    if (modal) {
        modal.style.display = modal.style.display === 'none' ? 'block' : 'none';
        renderCart();
    }
}

// Afficher le contenu du panier
function renderCart() {
    const cartContent = document.getElementById('cart-content');
    if (!cartContent) return;

    if (cart.isEmpty()) {
        cartContent.innerHTML = '<p style="text-align: center; padding: 20px;">Votre panier est vide</p>';
        document.getElementById('checkout-btn').style.display = 'none';
        return;
    }

    let html = '<table style="width: 100%; border-collapse: collapse;">';
    html += '<thead><tr><th>Article</th><th>Prix</th><th>Quantité</th><th>Total</th><th></th></tr></thead><tbody>';
    
    cart.cart.forEach(item => {
        html += `<tr style="border-bottom: 1px solid #ccc;">
            <td style="padding: 10px;">${item.nom}</td>
            <td style="padding: 10px;">${item.prix}€</td>
            <td style="padding: 10px;">
                <input type="number" value="${item.quantity}" min="1" 
                    onchange="cart.updateQuantity('${item.nom}', this.value)" 
                    style="width: 50px;">
            </td>
            <td style="padding: 10px;">${(item.prix * item.quantity).toFixed(2)}€</td>
            <td style="padding: 10px;">
                <button onclick="cart.removeItem('${item.nom}')" style="background: #c41e3a; color: white; border: none; padding: 5px 10px; cursor: pointer;">✕</button>
            </td>
        </tr>`;
    });
    
    html += '</tbody></table>';
    html += `<div style="text-align: right; margin-top: 20px; font-size: 18px;"><strong>Total : ${cart.getTotal()}€</strong></div>`;
    
    cartContent.innerHTML = html;
    document.getElementById('checkout-btn').style.display = 'block';
}

// Rediriger vers le checkout
function goToCheckout() {
    window.location.href = 'checkout.php';
}
