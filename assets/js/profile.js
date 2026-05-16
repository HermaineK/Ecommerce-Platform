const editBtn = document.getElementById('editBtn');
const updateBtn = document.getElementById('updateBtn');
const formInputs = document.querySelectorAll('#profileForm input, #profileForm select');
const profilePic = document.getElementById('profilePic');
const profilePicInput = document.getElementById('profilePicInput');

editBtn.addEventListener('click', () => {
  // Enable all input fields
  formInputs.forEach(input => input.removeAttribute('readonly'));
  formInputs.forEach(select => select.removeAttribute('disabled'));

  // Show file input for profile pic
  profilePicInput.style.display = 'block';

  // Swap buttons
  editBtn.style.display = 'none';
  updateBtn.style.display = 'block';
});

// Preview uploaded profile pic
profilePicInput.addEventListener('change', (e) => {
  const file = e.target.files[0];
  if(file) {
    const reader = new FileReader();
    reader.onload = () => profilePic.src = reader.result;
    reader.readAsDataURL(file);
  }
});
