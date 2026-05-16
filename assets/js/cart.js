document.addEventListener("DOMContentLoaded", () => {
  const cartContainer = document.querySelector("#cartContainer");
  const checkoutBtn = document.querySelector("#checkoutBtn");

  // ✅ Fetch Cart
  async function fetchCart() {
    const res = await fetch("api/cart_crud.php?action=read");
    const data = await res.json();

    cartContainer.innerHTML = data.items.map(item => `
      <div class="cart-item">
        <img src="${item.image}" alt="${item.name}">
        <div class="cart-item-details">
          <h4>${item.name}</h4>
          <p>Price: $${item.price}</p>
          <input type="number" class="quantity" data-id="${item.id}" value="${item.quantity}" min="1">
        </div>
        <button class="remove" data-id="${item.id}">Remove</button>
      </div>
    `).join("");
  }

  fetchCart();

  // ✅ Update Quantity
  cartContainer.addEventListener("change", async (e) => {
    if (e.target.classList.contains("quantity")) {
      const id = e.target.dataset.id;
      const qty = e.target.value;

      await fetch(`api/cart_crud.php?action=update&id=${id}&quantity=${qty}`);
    }
  });

  // ✅ Remove Item
  cartContainer.addEventListener("click", async (e) => {
    if (e.target.classList.contains("remove")) {
      const id = e.target.dataset.id;
      await fetch(`api/cart_crud.php?action=delete&id=${id}`);
      fetchCart();
    }
  });

  // ✅ Checkout
  checkoutBtn.addEventListener("click", async () => {
    const res = await fetch("api/cart_crud.php?action=checkout");
    const data = await res.json();

    if (data.success) {
      alert("Order placed successfully!");
      fetchCart();
    } else {
      alert("Checkout failed. Please try again.");
    }
  });
});
