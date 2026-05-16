function previewLogo(event) {
  const preview = document.getElementById('previewImage');
  preview.src = URL.createObjectURL(event.target.files[0]);
}
