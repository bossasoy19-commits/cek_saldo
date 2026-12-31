(function () {
  const handlers = (window.AutocompleteHandlers =
    window.AutocompleteHandlers || {});
  let activeMenu = null;
  let activeInput = null;
  let activeItems = [];
  let activeIndex = -1;
  let debounceTimer = null;
  let abortCtrl = null;

  function escapeHtml(str = "") {
    return String(str).replace(
      /[&<>"']/g,
      (m) =>
        ({
          "&": "&amp;",
          "<": "&lt;",
          ">": "&gt;",
          '"': "&quot;",
          "'": "&#39;",
        })[m],
    );
  }

  function highlight(text = "", query = "") {
    const safe = escapeHtml(text);
    const q = query.trim();
    if (!q) return safe;
    const escapedQ = q.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
    return safe.replace(
      new RegExp(`(${escapedQ})`, "gi"),
      '<mark class="my-ac-mark">$1</mark>',
    );
  }

  function destroyMenu() {
    if (activeMenu) {
      activeMenu.remove();
      activeMenu = null;
    }
    activeInput = null;
    activeItems = [];
    activeIndex = -1;
  }

  function positionMenu(input, menu) {
    const rect = input.getBoundingClientRect();
    const width = Math.max(rect.width, 280);
    const left = Math.min(rect.left, window.innerWidth - width - 12);
    const top = rect.bottom + 6;

    menu.style.width = `${width}px`;
    menu.style.left = `${Math.max(12, left)}px`;
    menu.style.top = `${top}px`;
  }

  function ensureMenu(input) {
    if (activeInput !== input || !activeMenu) {
      destroyMenu();
      activeMenu = document.createElement("div");
      activeMenu.className = "my-ac-menu";
      activeMenu.setAttribute("role", "listbox");
      document.body.appendChild(activeMenu);
      activeInput = input;
    }
    positionMenu(input, activeMenu);
    return activeMenu;
  }

  function selectItem(input, item) {
    input.dataset.selected = "true";
    const handlerName = input.dataset.onSelect;
    const clearOnSelect = input.dataset.clearOnSelect === "true";

    if (clearOnSelect) {
      input.value = "";
    } else if (item.value !== undefined) {
      input.value = item.value;
    } else if (item.label !== undefined) {
      input.value = item.label;
    }

    // 1. Callback terdaftar (paling praktis untuk perlakuan berbeda-beda)
    if (handlerName && typeof handlers[handlerName] === "function") {
      handlers[handlerName](item, input);
    }

    // 2. Native/CustomEvent (bisa di-listen pakai addEventListener)
    input.dispatchEvent(
      new CustomEvent("my-autocomplete:select", {
        bubbles: true,
        detail: { item, input },
      }),
    );

    destroyMenu();
  }

  function renderMenu(input, items, query, statusText = null) {
    const menu = ensureMenu(input);
    activeItems = items;
    activeIndex = items.length ? 0 : -1;

    const header = `
                        <div class="my-ac-header">
                            <span><i class="bi bi-search me-1"></i>Hasil Pencarian</span>
                            <span>${statusText ?? items.length + " hasil"}</span>
                        </div>
                    `;

    // Footer otomatis muncul kalau hasil penuh (misal 10 data)
    const footer =
      items.length >= 10
        ? `
                    <div class="my-ac-footer">
                        <i class="bi bi-info-circle me-1"></i>
                        Tidak menemukan? Ketik <b>nama lengkap, email, atau no WA</b> agar lebih akurat.
                    </div>
                `
        : "";

    if (statusText && !items.length) {
      menu.innerHTML = `${header}<div class="my-ac-state">${escapeHtml(statusText)}</div>`;
      return;
    }

    if (!items.length) {
      menu.innerHTML = `${header}<div class="my-ac-state">Tidak ada data cocok</div>`;
      return;
    }

    const html = items
      .map((item, idx) => {
        const title = item.label ?? item.nama ?? "";
        const sub = item.sublabel ?? item.email ?? item.no_wa ?? "";
        const badge = item.badge
          ? `<span class="my-ac-badge">${escapeHtml(item.badge)}</span>`
          : "";

        return `
                    <div class="my-ac-item ${idx === 0 ? "is-active" : ""}" data-idx="${idx}" role="option">
                        <div class="my-ac-title">
                            <span>${highlight(title, query)}</span>
                            ${badge}
                        </div>
                        ${sub ? `<div class="my-ac-meta">${highlight(sub, query)}</div>` : ""}
                    </div>
                `;
      })
      .join("");

    menu.innerHTML = header + html + footer;

    menu.querySelectorAll(".my-ac-item").forEach((el) => {
      el.addEventListener("mousedown", (e) => {
        e.preventDefault(); // cegah blur sebelum select
        const idx = Number(el.dataset.idx);
        if (activeItems[idx]) {
          selectItem(input, activeItems[idx]);
        }
      });
    });
  }

  function setActiveIndex(idx) {
    if (!activeMenu || !activeItems.length) return;
    activeIndex = (idx + activeItems.length) % activeItems.length;
    const nodes = activeMenu.querySelectorAll(".my-ac-item");
    nodes.forEach((n, i) => n.classList.toggle("is-active", i === activeIndex));
    nodes[activeIndex]?.scrollIntoView({ block: "nearest" });
  }

  async function fetchSuggestions(input) {
    const url = input.dataset.url;

    if (!url) return;

    const minChars = Number(input.dataset.minChars || 3);
    const param = input.dataset.param || "q";
    const q = input.value.trim();

    if (q.length < minChars) {
      destroyMenu();
      return;
    }

    if (abortCtrl) abortCtrl.abort();
    abortCtrl = new AbortController();

    renderMenu(input, [], q, "Scanning...");

    const sep = url.includes("?") ? "&" : "?";
    const fullUrl = `${url}${sep}${encodeURIComponent(param)}=${encodeURIComponent(q)}`;

    try {
      const res = await fetch(fullUrl, {
        headers: {
          "X-Requested-With": "XMLHttpRequest",
          Accept: "application/json",
        },
        signal: abortCtrl.signal,
      });
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const json = await res.json();
      const items = Array.isArray(json) ? json : json.data || [];
      if (activeInput === input) {
        renderMenu(input, items, q);
      }
    } catch (err) {
      if (err.name === "AbortError") return;
      if (activeInput === input) {
        renderMenu(input, [], q, "Gagal memuat data");
      }
    }
  }

  document.addEventListener("input", (e) => {
    const input = e.target.closest(".my_autocomplete");
    if (!input) return;

    // Jika sebelumnya sudah pernah select, lalu user ubah/hapus teksnya
    if (input.dataset.selected === "true") {
      input.dataset.selected = "false";

      const clearHandlerName = input.dataset.onClear;
      if (
        clearHandlerName &&
        typeof handlers[clearHandlerName] === "function"
      ) {
        handlers[clearHandlerName](input);
      }

      input.dispatchEvent(
        new CustomEvent("my-autocomplete:clear", {
          bubbles: true,
          detail: { input },
        }),
      );
    }

    const delay = Number(input.dataset.delay || 220);
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => fetchSuggestions(input), delay);
  });

  document.addEventListener("keydown", (e) => {
    const input = e.target.closest(".my_autocomplete");
    if (!input || activeInput !== input || !activeMenu) return;

    if (e.key === "ArrowDown") {
      e.preventDefault();
      setActiveIndex(activeIndex + 1);
    } else if (e.key === "ArrowUp") {
      e.preventDefault();
      setActiveIndex(activeIndex - 1);
    } else if (e.key === "Enter" && activeIndex >= 0) {
      e.preventDefault();
      selectItem(input, activeItems[activeIndex]);
    } else if (e.key === "Escape") {
      destroyMenu();
    }
  });

  document.addEventListener("click", (e) => {
    if (
      activeMenu &&
      !activeMenu.contains(e.target) &&
      e.target !== activeInput
    ) {
      destroyMenu();
    }
  });

  window.addEventListener(
    "scroll",
    () => {
      if (activeInput && activeMenu) positionMenu(activeInput, activeMenu);
    },
    true,
  );

  window.addEventListener("resize", () => {
    if (activeInput && activeMenu) positionMenu(activeInput, activeMenu);
  });
})();
