// JavaScript được tách ra từ edit_san_pham.php
const inputFile = document.getElementById('anh_san_pham');
const previewImg = document.getElementById('previewImg');

if (inputFile && previewImg) { // Kiểm tra phần tử tồn tại trước khi thêm listener
  inputFile.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        previewImg.src = e.target.result;
        previewImg.style.display = "block";
      }
      reader.readAsDataURL(file);
    }
  });
}