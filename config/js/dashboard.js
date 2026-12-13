const navToggle = document.querySelector(".mobile-nav-toggle");
const primaryNav = document.querySelector(".primary-nav");
const errorDialog = document.querySelector("#error-dialog");
const confirmDialog = document.querySelector("#confirm-dialog");
const confirmMessage = document.querySelector("#confirm-dialog-message");
const confirmTitle = document.querySelector("#confirm-dialog-title");
const confirmItem = document.querySelector("#confirm-dialog-item");
const confirmName = document.querySelector("#confirm-dialog-name");
const confirmMeta = document.querySelector("#confirm-dialog-meta");
const confirmPrice = document.querySelector("#confirm-dialog-price");
const confirmSubmit = document.querySelector("#confirm-dialog-submit");
const confirmClose = document.querySelector(".confirm-dialog__close");
const searchInput = document.querySelector("[data-table-search]");
const rows = document.querySelectorAll("table tbody tr");
let pendingConfirmationUrl = null;

if (document.body.dataset.alertMessage) {
  alert(document.body.dataset.alertMessage);
}

if (errorDialog instanceof HTMLDialogElement) {
  errorDialog.showModal();
}

if (
  confirmDialog instanceof HTMLDialogElement &&
  confirmMessage &&
  confirmTitle &&
  confirmItem &&
  confirmName &&
  confirmMeta &&
  confirmPrice &&
  confirmSubmit &&
  confirmClose
) {
  document.querySelectorAll("[data-confirm]").forEach((link) => {
    link.addEventListener("click", (event) => {
      event.preventDefault();
      pendingConfirmationUrl = link.href;
      confirmMessage.textContent =
        link.getAttribute("data-confirm-message") ??
        link.getAttribute("data-confirm") ??
        "";
      confirmTitle.textContent =
        link.getAttribute("data-confirm-title") ?? "Hapus data?";
      confirmName.textContent = link.getAttribute("data-confirm-name") ?? "";
      confirmMeta.textContent = link.getAttribute("data-confirm-meta") ?? "";
      confirmPrice.textContent = link.getAttribute("data-confirm-price") ?? "";
      confirmItem.hidden = !confirmName.textContent;
      confirmPrice.hidden = !confirmPrice.textContent;
      confirmSubmit.textContent =
        link.getAttribute("data-confirm-action") ?? "Hapus";
      confirmDialog.returnValue = "";
      confirmDialog.showModal();
    });
  });

  confirmDialog.addEventListener("close", () => {
    const shouldProceed = confirmDialog.returnValue === "confirm";
    const targetUrl = pendingConfirmationUrl;
    pendingConfirmationUrl = null;

    if (shouldProceed && targetUrl) {
      window.location.assign(targetUrl);
    }
  });

  confirmClose.addEventListener("click", () => confirmDialog.close("cancel"));
}

if (navToggle && primaryNav) {
  navToggle.addEventListener("click", () => {
    const isExpanded = navToggle.getAttribute("aria-expanded") === "true";
    navToggle.setAttribute("aria-expanded", String(!isExpanded));
    navToggle.setAttribute(
      "aria-label",
      isExpanded ? "Buka navigasi" : "Tutup navigasi",
    );
    primaryNav.classList.toggle("is-open", !isExpanded);
  });
}

document.querySelectorAll("[data-table-search]").forEach((searchInput) => {
  const table = searchInput.closest(".page-card")?.querySelector(".data-table");
  if (!table) return;

  searchInput.addEventListener("input", () => {
    const query = searchInput.value.trim().toLocaleLowerCase("id");
    table.querySelectorAll("tbody tr").forEach((row) => {
      row.hidden = !row.textContent.toLocaleLowerCase("id").includes(query);
    });
  });
});

document.querySelectorAll("[data-password-toggle]").forEach((toggle) => {
  const passwordInput = document.getElementById(
    toggle.getAttribute("aria-controls"),
  );
  const iconUse = toggle.querySelector("use");
  if (!passwordInput || !iconUse) return;

  toggle.addEventListener("click", () => {
    const isPassword = passwordInput.type === "password";
    passwordInput.type = isPassword ? "text" : "password";
    toggle.setAttribute("aria-pressed", String(isPassword));
    toggle.setAttribute(
      "aria-label",
      isPassword ? "Sembunyikan password" : "Tampilkan password",
    );
    iconUse.setAttribute(
      "href",
      isPassword
        ? "config/assets/icons.svg#visibility_off"
        : "config/assets/icons.svg#visibility",
    );
  });
});

document.querySelectorAll("[data-image-preview]").forEach((input) => {
  const preview = document.getElementById(
    input.getAttribute("data-image-preview"),
  );
  if (!preview) return;

  input.addEventListener("change", () => {
    const file = input.files?.[0];
    if (!file || !file.type.startsWith("image/")) return;

    const reader = new FileReader();
    reader.addEventListener("load", () => {
      if (typeof reader.result === "string") {
        preview.src = reader.result;
        preview.classList.remove("unit-image-preview--placeholder");
      }
    });
    reader.readAsDataURL(file);
  });
});

searchInput.addEventListener("input", () => {
  const keywords = searchInput.value
    .toLowerCase()
    .trim()
    .split(/\s+/)
    .filter(Boolean);

  rows.forEach((row) => {
    const text = row.textContent.toLowerCase();
    const match = keywords.every((word) => text.includes(word));
    row.hidden = !match;
  });
});
