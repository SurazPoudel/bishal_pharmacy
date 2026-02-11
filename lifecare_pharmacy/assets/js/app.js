async function postJSON(url, data) {
  const res = await fetch(url, {
    method: "POST",
    headers: { "Content-Type": "application/json", "Accept": "application/json" },
    body: JSON.stringify(data)
  });
  const payload = await res.json().catch(() => ({}));
  if (!res.ok) {
    const msg = payload && payload.message ? payload.message : "Request failed";
    throw new Error(msg);
  }
  return payload;
}

function toast(msg) {
  const el = document.createElement("div");
  el.className = "flash info";
  el.style.position = "fixed";
  el.style.right = "16px";
  el.style.bottom = "16px";
  el.style.maxWidth = "360px";
  el.style.zIndex = "999";
  el.textContent = msg;
  document.body.appendChild(el);
  setTimeout(() => el.remove(), 2600);
}

async function addToCart(productId) {
  const qtyEl = document.querySelector("#qty");
  const quantity = qtyEl ? parseInt(qtyEl.value || "1", 10) : 1;
  try {
    const r = await postJSON("api/cart_add.php", { product_id: productId, quantity });
    toast(r.message || "Added to cart");
  } catch (e) {
    toast(e.message);
    if ((e.message || "").toLowerCase().includes("login")) {
      window.location.href = "account.php?next=" + encodeURIComponent(window.location.pathname + window.location.search);
    }
  }
}

async function updateCart(productId, quantity) {
  try {
    const r = await postJSON("api/cart_update.php", { product_id: productId, quantity });
    toast(r.message || "Cart updated");
    window.location.reload();
  } catch (e) {
    toast(e.message);
  }
}

async function removeFromCart(productId) {
  return updateCart(productId, 0);
}
