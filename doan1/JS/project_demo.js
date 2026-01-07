// JS/project_demo.js

// 1. KHỞI TẠO GIỎ HÀNG TỪ LOCAL STORAGE
// Nếu đã có hàng lưu trước đó thì lấy ra, nếu không thì tạo mảng rỗng
let cart = JSON.parse(localStorage.getItem('shoppingCart')) || [];

// Chạy hàm cập nhật icon giỏ hàng ngay khi trang web tải xong
document.addEventListener('DOMContentLoaded', () => {
    updateCartDisplay();
    
    // Nếu đang ở trang giỏ hàng, hãy hiển thị chi tiết
    if (document.getElementById('cart-items-body')) {
        renderCartPage();
    }
});

/**
 * Hàm lưu giỏ hàng vào bộ nhớ trình duyệt
 */
function saveCart() {
    localStorage.setItem('shoppingCart', JSON.stringify(cart));
    updateCartDisplay(); // Cập nhật số lượng trên icon
}

/**
 * Thêm sản phẩm vào giỏ hàng
 * @param {HTMLElement} button - Nút được nhấn
 */
function addToCart(button) {
    const card = button.closest('.product-card');
    
    // Lấy thông tin sản phẩm
    const name = card.dataset.name;
    const price = parseFloat(card.dataset.price);
    const quantityInput = card.querySelector('.quantity span');
    const qty = parseInt(quantityInput.innerText);
    
    // Lấy tên file ảnh (để hiển thị bên trang giỏ hàng)
    const imgTag = card.querySelector('img');
    // Lấy đường dẫn src, sau đó cắt bỏ phần "Images/" để lấy tên file gốc
    const fullSrc = imgTag.src;
    const imageName = fullSrc.substring(fullSrc.lastIndexOf('/') + 1);

    if (!name || isNaN(price)) return;

    // Kiểm tra sản phẩm đã có chưa
    const existingItem = cart.find(item => item.name === name);
    if (existingItem) {
        existingItem.qty += qty;
    } else {
        cart.push({
            name: name,
            price: price,
            qty: qty,
            image: imageName // Lưu thêm ảnh
        });
    }

    // Lưu lại và thông báo
    saveCart();
    quantityInput.innerText = '1'; // Reset số lượng về 1
    alert(`Đã thêm "${name}" vào giỏ hàng!`);
}

/**
 * Thay đổi số lượng ở trang chủ (nút +/-)
 */
function changeQuantity(button, change) {
    const qtySpan = button.parentElement.querySelector('span');
    let currentQty = parseInt(qtySpan.innerText);
    currentQty += change;
    if (currentQty < 1) currentQty = 1;
    qtySpan.innerText = currentQty;
}

/**
 * Cập nhật hiển thị số lượng trên icon giỏ hàng (nếu có)
 * (Dùng cho trang chủ hoặc header)
 */
function updateCartDisplay() {
    const cartCountElements = document.querySelectorAll('.cart-count, .small-cart-icon'); // Tìm các icon giỏ hàng
    
    // Tính tổng số lượng sản phẩm
    const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);

    // Cập nhật title hoặc hiển thị số badge (nếu bạn muốn thêm badge sau này)
    cartCountElements.forEach(el => {
        el.setAttribute('title', `Giỏ hàng (${totalQty} sản phẩm)`);
        // Nếu muốn hiển thị số trên icon, bạn có thể thêm logic innerText tại đây
    });
}

/**
 * Gửi giỏ hàng (khi bấm nút thanh toán)
 */
function sendCart() {
    const jsonInput = document.getElementById('cart_json');
    if (jsonInput) {
        jsonInput.value = JSON.stringify(cart);
        
        // Xóa giỏ hàng sau khi gửi thành công (để tránh mua lại đơn cũ)
        // Lưu ý: Nếu submit form thất bại, dòng này có thể cần xử lý kỹ hơn, 
        // nhưng với demo thì OK.
        setTimeout(() => {
            cart = [];
            saveCart();
        }, 1000);
        
        return true;
    }
    return false;
}

// --- CÁC HÀM DÀNH RIÊNG CHO TRANG GIO_HANG.PHP ---

/**
 * Render (Vẽ) bảng giỏ hàng trên trang gio_hang.php
 */
function renderCartPage() {
    const cartBody = document.getElementById('cart-items-body');
    const totalDisplay = document.getElementById('cart-total-display');
    const checkoutForm = document.querySelector('.checkout-form-container');
    
    if (!cartBody || !totalDisplay) return;

    let total = 0;
    let html = '';

    if (cart.length === 0) {
        html = '<tr><td colspan="5" style="text-align:center; padding: 30px;">Giỏ hàng trống</td></tr>';
        if (checkoutForm) checkoutForm.style.display = 'none';
    } else {
        if (checkoutForm) checkoutForm.style.display = 'block';
        
        cart.forEach((item, index) => {
            const itemTotal = item.price * item.qty;
            total += itemTotal;
            
            html += `
            <tr>
                <td>
                    <div style="display:flex; align-items:center;">
                        <img src="Images/${item.image}" style="width:50px; height:50px; object-fit:contain; margin-right:10px;" onerror="this.src='Images/no-image.png'">
                        <strong>${item.name}</strong>
                    </div>
                </td>
                <td>${item.price.toLocaleString('vi-VN')} đ</td>
                <td>
                    <div class="quantity-controls">
                        <button type="button" onclick="updateCartItem(${index}, -1)">-</button>
                        <span style="margin:0 10px;">${item.qty}</span>
                        <button type="button" onclick="updateCartItem(${index}, 1)">+</button>
                    </div>
                </td>
                <td>${itemTotal.toLocaleString('vi-VN')} đ</td>
                <td>
                    <button type="button" onclick="removeCartItem(${index})" style="color:red; border:none; background:none; cursor:pointer;">Xóa</button>
                </td>
            </tr>
            `;
        });
    }

    cartBody.innerHTML = html;
    totalDisplay.innerText = total.toLocaleString('vi-VN');
}

/**
 * Cập nhật số lượng trực tiếp trong trang giỏ hàng
 */
function updateCartItem(index, change) {
    const newQty = cart[index].qty + change;
    if (newQty > 0) {
        cart[index].qty = newQty;
    } else {
        // Nếu giảm về 0 thì hỏi xóa
        if (confirm('Xóa sản phẩm này?')) {
            cart.splice(index, 1);
        }
    }
    saveCart(); // Lưu lại
    renderCartPage(); // Vẽ lại bảng
}

/**
 * Xóa sản phẩm
 */
function removeCartItem(index) {
    if (confirm('Bạn chắc chắn muốn xóa?')) {
        cart.splice(index, 1);
        saveCart();
        renderCartPage();
    }
}