document.body.addEventListener("submit", function (evt) {
  const form = evt.target;

  if (form.id !== "form_datas") return;

  evt.preventDefault();

  if (!form.checkValidity()) {
    form.classList.add("was-validated");
    showToastAndLog("Perhatikan form yang tidak valid ❗", "warning");
    return;
  }

  const formData = new FormData(form);

  swall(form.dataset.title, form.dataset.text, form.dataset.icon, {
    showCancelButton: true,
    confirmButtonText: form.dataset.confirm,
    cancelButtonText: form.dataset.cancel,
  }).then((result) => {
    if (!result.isConfirmed) return;

    const button = form.querySelector('[type="submit"]');

    // Disable tombol
    button.disabled = true;

    htmx.ajax(form.dataset.method || "POST", form.action, {
      source: form,
      values: Object.fromEntries(formData.entries()),
      target: form.dataset.target || "#respon_htmx",
      swap: "innerHTML",
    });
  });
});

// Aktifkan kembali setelah request selesai
document.body.addEventListener("htmx:afterRequest", function (evt) {
  const form = evt.detail.elt;

  if (form?.id !== "form_datas") return;

  const button = form.querySelector('[type="submit"]');

  if (button) button.disabled = false;
});

document.body.addEventListener("htmx:confirm", function (e) {
  const btn = e.target;

  if (!btn.classList.contains("btn_confirm")) {
    return;
  }
  $("#respon_htmx")
    .html(`<button class="btn btn-secondary" type="button" disabled>
          <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
          Please Wait....!
        </button>`);
  e.preventDefault();
  const title = btn.dataset.title || "Hapus data ?";
  const text =
    btn.dataset.text || "Data yang sudah dihapus tidak dapat dikembalikan.";
  const icon = btn.dataset.icon || "question";
  const confirm =
    btn.dataset.confirm || "Ya, Hapus <i class='bi bi-trash'></i>";
  const cancel =
    btn.dataset.cancel || "<i class='bi bi-arrow-bar-left'></i> Batal";
  Swal.fire({
    title,
    text,
    icon,
    showCancelButton: true,
    confirmButtonText: confirm,
    cancelButtonText: cancel,
    confirmButtonColor: "#dc3545",

    reverseButtons: true,
    focusCancel: true,
  }).then((result) => {
    if (result.isConfirmed) {
      e.detail.issueRequest(true);
    } else {
      hapus_semua_select_table();
    }
  });
});

document.body.addEventListener("htmx:responseError", function (event) {
  const xhr = event.detail.xhr;
  const target = event.detail.target;

  if (!xhr || xhr.status !== 403) {
    return;
  }

  // 1. Modal HTMX
  if (target && target.id === "globalModalBody") {
    target.innerHTML = xhr.responseText;
    const titleEl = document.getElementById("globalModalTitle");
    if (titleEl) {
      titleEl.innerText = "Akses Ditolak";
    }
    return;
  }

  // 2. Target aksi/list seperti #htmx_target1 (lebih aman pakai notifikasi daripada menimpa list)
  let pesan = "Akses ditolak untuk role Anda di room ini.";
  try {
    if (xhr.responseText) {
      const doc = new DOMParser().parseFromString(
        xhr.responseText,
        "text/html",
      );
      const msgEl = doc.querySelector("#message");

      if (msgEl && msgEl.textContent.trim()) {
        pesan = msgEl.textContent.trim();
      }
    }
  } catch (error) {}

  if (typeof Swal !== "undefined") {
    Swal.fire({
      icon: "error",
      title: "Akses Ditolak",
      text: pesan,
      confirmButtonText: "Saya Mengerti",
    }).then((res) => {
      if (res.isConfirmed) {
        // window.location.assign("/home");
      }
    });
    return;
  }

  // Fallback jika tidak pakai Swal
  if (target && target.id === "htmx_target1") {
    target.insertAdjacentHTML(
      "beforebegin",
      `<div class="alert alert-warning alert-dismissible fade show" role="alert">
        ${pesan}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>`,
    );
  }
});

function openHtmxModal(options = {}) {
  let modalEl = document.getElementById("globalModal");
  let dialog = document.getElementById("globalModalDialog");

  // ===== CONFIG DEFAULT =====
  let config = {
    url: options.url || "",
    title: options.title || "Form",
    size: options.size || "", // sm | lg | xl | ''
    static: options.static || false,
    id: options.id || null,
    mode: options.mode || null,
  };

  // ===== SIZE HANDLER =====
  dialog.classList.remove("modal-sm", "modal-lg", "modal-xl");
  if (config.size) {
    dialog.classList.add("modal-" + config.size);
  }

  // ===== TITLE =====
  document.getElementById("globalModalTitle").innerText = config.title;

  // ===== LOAD HTMX CONTENT =====
  document.getElementById("globalModalBody").innerHTML = `
        <div class="text-center p-3">
            <div class="spinner-border"></div>
        </div>
    `;

  htmx.ajax("GET", config.url, {
    target: "#globalModalBody",
    swap: "innerHTML",
    values: {
      param: config.id,
      mode: config.mode,
    },
  });

  // ===== BOOTSTRAP MODAL =====
  let modal = bootstrap.Modal.getOrCreateInstance(modalEl, {
    backdrop: config.static ? "static" : true,
    keyboard: !config.static,
  });

  modal.show();
}
