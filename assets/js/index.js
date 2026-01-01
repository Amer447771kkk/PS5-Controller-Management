(() => {
  "use strict";
  const API_URL = "backend/controllers_api.php";

  const tbody = document.getElementById("controllersTbody");
  const alertBox = document.getElementById("alertBox");
  const btnRefresh = document.getElementById("btnRefresh");

  const formAdd = document.getElementById("formAdd");
  const modalAddEl = document.getElementById("modalAdd");
  const modalAdd = modalAddEl
    ? bootstrap.Modal.getOrCreateInstance(modalAddEl)
    : null;

  const modalEdit = createEditModal();
  const modalDelete = createDeleteModal();

  document.addEventListener("DOMContentLoaded", () => {
    loadControllers();

    if (btnRefresh)
      btnRefresh.addEventListener("click", () => loadControllers());
    if (formAdd) formAdd.addEventListener("submit", onAddSubmit);
    if (tbody) tbody.addEventListener("click", onTableClick);
  });

  async function apiRequest(action, data = null, method = "POST") {
    if (method === "GET") {
      const url = new URL(API_URL, window.location.href);
      url.searchParams.set("action", action);
      if (data && typeof data === "object") {
        Object.keys(data).forEach((k) => url.searchParams.set(k, data[k]));
      }
      const res = await fetch(url.toString(), { cache: "no-store" });
      return await res.json();
    }

    const fd = new FormData();
    fd.append("action", action);

    if (data && typeof data === "object") {
      Object.entries(data).forEach(([k, v]) => fd.append(k, v));
    }

    const res = await fetch(API_URL, { method: "POST", body: fd });
    return await res.json();
  }

  function showAlert(message, type = "success") {
    if (!alertBox) return;
    alertBox.className = `alert alert-${type}`;
    alertBox.textContent = message;
    alertBox.classList.remove("d-none");
    clearTimeout(showAlert._t);
    showAlert._t = setTimeout(() => alertBox.classList.add("d-none"), 2500);
  }

  function escapeHTML(str) {
    return String(str ?? "")
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;");
  }

  function setLoading() {
    if (!tbody) return;
    tbody.innerHTML = `
      <tr>
        <td colspan="7" class="text-center text-muted py-4">
          Loading data...
        </td>
      </tr>
    `;
  }

  function renderTable(list) {
    if (!tbody) return;

    if (!Array.isArray(list) || list.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="7" class="text-center text-muted py-4">
            No controllers found.
          </td>
        </tr>
      `;
      return;
    }

    tbody.innerHTML = list.map(renderRow).join("");
  }

  function renderRow(item) {
    const id = escapeHTML(item.id);
    const name = escapeHTML(item.controller_name);
    const color = escapeHTML(item.color);
    const condition = escapeHTML(item.condition);
    const price = escapeHTML(item.price);
    const status = escapeHTML(item.status);

    return `
      <tr data-id="${id}">
        <td>${id}</td>
        <td>${name}</td>
        <td>${color}</td>
        <td>${condition}</td>
        <td>${price}</td>
        <td>${status}</td>
        <td class="text-center">
          <button class="btn btn-sm btn-outline-primary me-1 js-edit"
                  data-id="${id}"
                  data-name="${name}"
                  data-color="${color}"
                  data-condition="${condition}"
                  data-price="${price}"
                  data-status="${status}">
            <i class="fa-solid fa-pen-to-square"></i>
          </button>

          <button class="btn btn-sm btn-outline-danger js-delete"
                  data-id="${id}"
                  data-name="${name}">
            <i class="fa-solid fa-trash"></i>
          </button>
        </td>
      </tr>
    `;
  }

  async function loadControllers() {
    try {
      setLoading();
      const res = await apiRequest("list", null, "GET");

      if (!res || res.success !== true) {
        renderTable([]);
        showAlert(res?.message || "Failed to load data.", "danger");
        return;
      }

      renderTable(res.data || []);
    } catch (err) {
      console.error(err);
      renderTable([]);
      showAlert("Server error while loading data.", "danger");
    }
  }

  async function onAddSubmit(e) {
    e.preventDefault();

    try {
      const fd = new FormData(formAdd);
      const payload = Object.fromEntries(fd.entries());

      const res = await apiRequest("add", payload, "POST");

      if (!res || res.success !== true) {
        showAlert(res?.message || "Add failed.", "danger");
        return;
      }

      showAlert("Controller added successfully", "success");
      formAdd.reset();
      modalAdd?.hide();
      loadControllers();
    } catch (err) {
      console.error(err);
      showAlert("Server error while adding.", "danger");
    }
  }

  function onTableClick(e) {
    const editBtn = e.target.closest(".js-edit");
    const delBtn = e.target.closest(".js-delete");

    if (editBtn) {
      openEditModal({
        id: editBtn.dataset.id,
        controller_name: editBtn.dataset.name,
        color: editBtn.dataset.color,
        condition: editBtn.dataset.condition,
        price: editBtn.dataset.price,
        status: editBtn.dataset.status,
      });
      return;
    }

    if (delBtn) {
      openDeleteModal({
        id: delBtn.dataset.id,
        name: delBtn.dataset.name || "",
      });
    }
  }

  async function onUpdateSubmit(e) {
    e.preventDefault();

    const form = e.currentTarget;
    const fd = new FormData(form);
    const payload = Object.fromEntries(fd.entries());

    try {
      const res = await apiRequest("update", payload, "POST");

      if (!res || res.success !== true) {
        showAlert(res?.message || "Update failed.", "danger");
        return;
      }

      showAlert("Updated successfully", "success");
      modalEdit.instance.hide();
      loadControllers();
    } catch (err) {
      console.error(err);
      showAlert("Server error while updating.", "danger");
    }
  }

  async function onDeleteConfirm() {
    const id = modalDelete.getId();
    if (!id) return;

    try {
      const res = await apiRequest("delete", { id }, "POST");

      if (!res || res.success !== true) {
        showAlert(res?.message || "Delete failed.", "danger");
        return;
      }

      showAlert("Deleted successfully", "success");
      modalDelete.hide();
      loadControllers();
    } catch (err) {
      console.error(err);
      showAlert("Server error while deleting.", "danger");
    }
  }

  function createEditModal() {
    const wrap = document.createElement("div");
    wrap.innerHTML = `
      <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <form id="formEdit" class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title fw-bold">Edit Controller</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
              <input type="hidden" name="id" />

              <label class="form-label small text-muted">Controller Name</label>
              <input class="form-control mb-3" name="controller_name" required />

              <label class="form-label small text-muted">Color</label>
              <input class="form-control mb-3" name="color" required />

              <label class="form-label small text-muted">Condition</label>
              <select class="form-select mb-3" name="condition" required>
                <option>New</option>
                <option>Used</option>
              </select>

              <label class="form-label small text-muted">Price</label>
              <input class="form-control mb-3" type="number" step="0.01" min="0" name="price" required />

              <label class="form-label small text-muted">Status</label>
              <select class="form-select" name="status" required>
                <option>Available</option>
                <option>Reserved</option>
                <option>Damaged</option>
              </select>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">Cancel</button>
              <button class="btn btn-primary" type="submit">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    `;

    document.body.appendChild(wrap.firstElementChild);

    const el = document.getElementById("modalEdit");
    const instance = bootstrap.Modal.getOrCreateInstance(el);
    const form = document.getElementById("formEdit");
    form.addEventListener("submit", onUpdateSubmit);

    return { el, instance, form };
  }

  function openEditModal(item) {
    const form = modalEdit.form;
    if (!form) return;

    form.elements["id"].value = item.id ?? "";
    form.elements["controller_name"].value = item.controller_name ?? "";
    form.elements["color"].value = item.color ?? "";
    form.elements["condition"].value = item.condition ?? "New";
    form.elements["price"].value = item.price ?? "";
    form.elements["status"].value = item.status ?? "Available";

    modalEdit.instance.show();
  }

  function createDeleteModal() {
    const wrap = document.createElement("div");
    wrap.innerHTML = `
      <div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title fw-bold text-danger">Delete Controller</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
              <input type="hidden" id="delete_id" />
              <p class="mb-1">Are you sure you want to delete this controller?</p>
              <div class="text-muted small" id="delete_name"></div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-danger" id="btnDeleteConfirm">
                Delete
              </button>
            </div>
          </div>
        </div>
      </div>
    `;

    document.body.appendChild(wrap.firstElementChild);

    const el = document.getElementById("modalDelete");
    const instance = bootstrap.Modal.getOrCreateInstance(el);
    const btn = document.getElementById("btnDeleteConfirm");
    const idInput = document.getElementById("delete_id");
    const nameEl = document.getElementById("delete_name");

    btn.addEventListener("click", onDeleteConfirm);

    return {
      el,
      instance,
      set(id, name) {
        idInput.value = id || "";
        nameEl.textContent = name ? `Controller: ${name}` : "";
      },
      getId() {
        return idInput.value;
      },
      show() {
        instance.show();
      },
      hide() {
        instance.hide();
      },
    };
  }

  function openDeleteModal(item) {
    modalDelete.set(item.id, item.name);
    modalDelete.show();
  }
})();
