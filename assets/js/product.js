document.addEventListener("DOMContentLoaded", () => {
  const productForm = document.querySelector("#productForm");
  const imageInput = document.querySelector("#productImages");
  const previewContainer = document.querySelector("#imagePreview");

  // ✅ Image Preview
  imageInput.addEventListener("change", (e) => {
    previewContainer.innerHTML = "";
    [...e.target.files].forEach(file => {
      const reader = new FileReader();
      reader.onload = (event) => {
        const img = document.createElement("img");
        img.src = event.target.result;
        previewContainer.appendChild(img);
      };
      reader.readAsDataURL(file);
    });
  });

  // ✅ Submit Product
  productForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const formData = new FormData(productForm);

    try {
      const res = await fetch("api/product_crud.php?action=create", {
        method: "POST",
        body: formData,
      });
      const data = await res.json();

      if (data.success) {
        alert("Product added successfully!");
        productForm.reset();
        previewContainer.innerHTML = "";
      } else {
        alert(data.message || "Error adding product.");
      }
    } catch (error) {
      console.error(error);
      alert("An error occurred. Please try again later.");
    }
  });
});
