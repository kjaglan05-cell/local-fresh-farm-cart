// js/main.js
document.addEventListener("DOMContentLoaded", () => {
  // Mobile nav toggle (jQuery for assignment requirement)
  $(".nav-toggle").on("click", function() {
    $("#main-nav").toggleClass("show");
    const expanded = $(this).attr("aria-expanded") === "true";
    $(this).attr("aria-expanded", !expanded);
  });

  // Add to cart buttons
  document.querySelectorAll(".add-to-cart-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      const card = btn.closest("[data-product-id]");
      const id = card?.getAttribute("data-product-id") ||
                 btn.getAttribute("data-product-id");
      if (!id) return;

      let cart = JSON.parse(localStorage.getItem("cart") || "[]");
      const existing = cart.find(item => item.id === id);
      if (existing) {
        existing.qty += 1;
      } else {
        const name = card.querySelector("h2, h3, h1")?.textContent.trim() || "Item";
        const priceText = card.querySelector(".price")?.textContent.replace("$","") || "0";
        const price = parseFloat(priceText) || 0;
        cart.push({ id, name, price, qty: 1 });
      }
      localStorage.setItem("cart", JSON.stringify(cart));
      alert("Added to cart.");
    });
  });

  // Render cart
  if (document.getElementById("cart-container")) {
    renderCart();
  }

  // Client-side validation for add-product form (basic)
  const form = document.getElementById("add-product-form");
  if (form) {
    form.addEventListener("submit", (e) => {
      const requiredIds = ["name", "farm_id", "category", "price"];
      let hasError = false;

      requiredIds.forEach(id => {
        const field = document.getElementById(id);
        if (!field.value.trim()) {
          field.classList.add("field-error");
          hasError = true;
        } else {
          field.classList.remove("field-error");
        }
      });

      const priceField = document.getElementById("price");
      const priceVal = parseFloat(priceField.value);
      if (isNaN(priceVal) || priceVal <= 0) {
        priceField.classList.add("field-error");
        hasError = true;
      }

      if (hasError) {
        e.preventDefault();
        alert("Please correct the highlighted fields.");
      }
    });
  }
});

function renderCart() {
  const container = document.getElementById("cart-container");
  let cart = JSON.parse(localStorage.getItem("cart") || "[]");

  if (cart.length === 0) {
    container.innerHTML = "<p>Your cart is empty.</p>";
    return;
  }

  let html = `<table class="cart-table">
      <thead>
        <tr><th>Item</th><th>Price</th><th>Qty</th><th>Total</th><th>Remove</th></tr>
      </thead>
      <tbody>
  `;
  let grandTotal = 0;

  cart.forEach((item, index) => {
    const itemTotal = item.price * item.qty;
    grandTotal += itemTotal;
    html += `
      <tr>
        <td>${item.name}</td>
        <td>$${item.price.toFixed(2)}</td>
        <td>
          <button type="button" onclick="updateQty(${index}, -1)">-</button>
          ${item.qty}
          <button type="button" onclick="updateQty(${index}, 1)">+</button>
        </td>
        <td>$${itemTotal.toFixed(2)}</td>
        <td><button type="button" onclick="removeItem(${index})">X</button></td>
      </tr>
    `;
  });

  html += `
      </tbody>
    </table>
    <p><strong>Grand Total:</strong> $${grandTotal.toFixed(2)}</p>
  `;
  container.innerHTML = html;
}

function updateQty(index, delta) {
  let cart = JSON.parse(localStorage.getItem("cart") || "[]");
  if (!cart[index]) return;
  cart[index].qty += delta;
  if (cart[index].qty <= 0) {
    cart.splice(index, 1);
  }
  localStorage.setItem("cart", JSON.stringify(cart));
  renderCart();
}

function removeItem(index) {
  let cart = JSON.parse(localStorage.getItem("cart") || "[]");
  cart.splice(index, 1);
  localStorage.setItem("cart", JSON.stringify(cart));
  renderCart();
}
