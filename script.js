let cart = JSON.parse(localStorage.getItem("cart")) || [];

// Add book to cart
function addToCart(title, author) {
    cart.push({ title, author });
    localStorage.setItem("cart", JSON.stringify(cart));
    alert("✅ Book added to cart!");
    updateCartUI();
}

// Update Cart UI
function updateCartUI() {
    const list = document.getElementById("cartItems");
    if (!list) return;

    if (cart.length === 0) {
        list.innerHTML = "<li>No books in cart</li>";
    } else {
        list.innerHTML = cart.map((book, i) =>
            `<li>${i + 1}. ${book.title} by ${book.author}
               <button onclick="removeFromCart(${i})">❌</button>
            </li>`
        ).join("");
    }
}

// Remove book from cart
function removeFromCart(index) {
    cart.splice(index, 1);
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartUI();
}

// Place order → Save to database
function placeOrder() {
    if (cart.length === 0) {
        alert("⚠ Cart is empty!");
        return;
    }

    const user = localStorage.getItem("studentName") || "AdminUser";
    const email = localStorage.getItem("studentEmail") || "admin@library.com";

    cart.forEach(book => {
        fetch("http://localhost/Smart_Library/save_order.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({
                name: user,
                email: email,
                title: book.title,
                author: book.author
            })
        });
    });

    alert("🎉 Order placed successfully!");
    localStorage.removeItem("cart");
    cart = [];
    updateCartUI();
}

// Auto load Cart when page loads
window.onload = updateCartUI;