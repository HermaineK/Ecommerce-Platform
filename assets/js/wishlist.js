document.addEventListener("DOMContentLoaded", () => {
  const wishlistContainer = document.querySelector("#wishlistContainer");

  // ✅ Fetch Wishlist
  async function fetchWishlist() {
    const res = await fetch("api/wishlist_crud.php?action=read");
    const data = await res.json();

    wishlistContainer.innerHTML = data.map(item => `
      <div class="wishlist-item">
        <img src="${item.image}" alt="${item.name}">
        <h4>${item.name}</h4>
        <button class="remove" data-id="${item.id}">Remove</button>
      </div>
    `).join("");
  }

  fetchWishlist();

  // ✅ Remove
  wishlistContainer.addEventListener("click", async (e) => {
    if (e.target.classList.contains("remove")) {
      const id = e.target.dataset.id;
      await fetch(`api/wishlist_crud.php?action=delete&id=${id}`);
      fetchWishlist();
    }
  });
});
