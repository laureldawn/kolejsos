// KolejSOS shared JavaScript

document.addEventListener("DOMContentLoaded", function () {

    // Locate filter elements.
    const applyButton = document.getElementById("applyFilters");
    const resetButton = document.getElementById("resetFilters");
    const tableBody = document.getElementById("complaintTableBody");
    const message = document.getElementById("filterMessage");

    const search = document.getElementById("search");
    const status = document.getElementById("statusFilter");
    const category = document.getElementById("categoryFilter");
    const college = document.getElementById("collegeFilter");
    const priority = document.getElementById("priorityFilter");

    if (!applyButton || !resetButton || !tableBody ||
        !message || !search || !status ||
        !category || !college || !priority) {

        return;
    }

    // Fetch matching complaints from PHP.
   async function loadComplaints() {

    const params = new URLSearchParams({
        search: search.value.trim(),
        status: status.value,
        category: category.value,
        college: college.value,
        priority: priority.value
    });

    const url =
        "handlers/filter_complaints_preview.php?" +
        params.toString();

    // NEW: Store original button content.
    const originalButtonContent = applyButton.innerHTML;

    message.textContent = "Loading complaints...";
    message.className = "small text-muted mt-2 mb-0";

    applyButton.disabled = true;
    resetButton.disabled = true;

    // NEW: Display loading spinner.
    applyButton.classList.add("btn-loading");

    applyButton.innerHTML = `
        <span class="spinner-border"
              aria-hidden="true"></span>
        Applying filters...
    `;

    try {

        const response = await fetch(url);

        if (!response.ok) {
            throw new Error("Request failed.");
        }

        const data = await response.json();

        if (!data.success ||
            !Array.isArray(data.complaints)) {
            throw new Error("Invalid response.");
        }

        renderComplaints(data.complaints);

        message.textContent =
            "Showing " + data.complaints.length +
            " complaint(s).";

    } catch (error) {

        console.error("AJAX error:", error);

        message.textContent =
            "Unable to load complaints. Please try again.";

        message.className =
            "small text-danger mt-2 mb-0";

    } finally {

        applyButton.disabled = false;
        resetButton.disabled = false;

        // NEW: Restore original button appearance.
        applyButton.classList.remove("btn-loading");
        applyButton.innerHTML = originalButtonContent;

    }
}

    // Create a table cell safely.
    function addCell(row, value) {

        const cell = document.createElement("td");

        cell.textContent = value;

        row.appendChild(cell);

        return cell;
    }

    // Update the complaint table.
    function renderComplaints(complaints) {

        tableBody.replaceChildren();

        // Handle empty results.
        if (complaints.length === 0) {

            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 8;
            cell.className = "text-center text-muted py-4";
            cell.textContent = "No matching complaints found.";

            row.appendChild(cell);
            tableBody.appendChild(row);

            return;
        }

        const statusClasses = {
            "Pending": "status-pending",
            "In Progress": "status-in-progress",
            "Resolved": "status-resolved",
            "Withdrawn": "status-withdrawn"
        };

        const priorityClasses = {
            "Low": "priority-low",
            "Medium": "priority-medium",
            "High": "priority-high"
        };

        complaints.forEach(function (complaint) {

            const row = document.createElement("tr");

            addCell(row, "#" + complaint.id);
            addCell(row, complaint.title);
            addCell(row, complaint.student);
            addCell(row, complaint.college);
            addCell(row, complaint.category);

            // Status badge.
            const statusCell = document.createElement("td");
            const statusBadge = document.createElement("span");

            statusBadge.className =
                "status-badge " +
                (statusClasses[complaint.status] || "");

            statusBadge.textContent = complaint.status;

            statusCell.appendChild(statusBadge);
            row.appendChild(statusCell);

            // Priority badge.
            const priorityCell = document.createElement("td");
            const priorityBadge = document.createElement("span");

            priorityBadge.className =
                "priority-badge " +
                (priorityClasses[complaint.priority] || "");

            priorityBadge.textContent = complaint.priority;

            priorityCell.appendChild(priorityBadge);
            row.appendChild(priorityCell);

            // Temporary View button.
            const actionCell = document.createElement("td");
            const viewButton = document.createElement("button");

            viewButton.type = "button";
            viewButton.className =
                "btn btn-outline-primary btn-sm";

            viewButton.textContent = "View";
            viewButton.disabled = true;

            actionCell.appendChild(viewButton);
            row.appendChild(actionCell);

            tableBody.appendChild(row);

        });
    }

    // Apply selected filters.
    applyButton.addEventListener("click", loadComplaints);

    // Reset all filters.
    resetButton.addEventListener("click", function () {

        search.value = "";
        status.value = "";
        category.value = "";
        college.value = "";
        priority.value = "";

        loadComplaints();

    });

});

// Shared sidebar: independent of the AJAX filter initialization.
document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.getElementById("sidebarToggle");
    const sidebar = document.getElementById("portalSidebar");
    if (!toggle || !sidebar) return;
    const body = document.body;
    const mobile = window.matchMedia("(max-width: 767.98px)");
    const header = toggle.closest(".main-navbar");
    const backdrop = document.createElement("div");
    backdrop.className = "sidebar-backdrop";
    backdrop.setAttribute("aria-hidden", "true");
    body.appendChild(backdrop);
    let collapsed = false;
    try { collapsed = localStorage.getItem("kolejsos-sidebar-collapsed") === "true"; } catch (error) { /* Storage may be unavailable. */ }
    let open = false;
    function updateHeight() {
        if (header) body.style.setProperty("--portal-header-height", header.getBoundingClientRect().height + "px");
    }
    function render() {
        body.classList.toggle("sidebar-collapsed", !mobile.matches && collapsed);
        body.classList.toggle("sidebar-open", mobile.matches && open);
        sidebar.inert = mobile.matches && !open;
        const expanded = mobile.matches ? open : !collapsed;
        toggle.setAttribute("aria-expanded", String(expanded));
        toggle.setAttribute("aria-label", expanded ? "Collapse sidebar" : "Expand sidebar");
        updateHeight();
    }
    function closeMobile() { open = false; render(); toggle.focus(); }
    toggle.addEventListener("click", function () {
        if (mobile.matches) { open = !open; }
        else {
            collapsed = !collapsed;
            try { localStorage.setItem("kolejsos-sidebar-collapsed", String(collapsed)); } catch (error) { /* Continue without persistence. */ }
        }
        render();
    });
    backdrop.addEventListener("click", closeMobile);
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && mobile.matches && open) closeMobile();
    });
    mobile.addEventListener("change", function () { open = false; render(); });
    window.addEventListener("resize", updateHeight);
    if (header && typeof ResizeObserver !== "undefined") new ResizeObserver(updateHeight).observe(header);
    body.classList.add("sidebar-ready");
    toggle.hidden = false;
    render();
});

/* ==============================
   REUSABLE CONFIRMATION MODAL
============================== */

document.addEventListener("DOMContentLoaded", function () {

    const modal = document.getElementById("confirmationModal");
    const title = document.getElementById("confirmationTitle");
    const message = document.getElementById("confirmationMessage");
    const confirmButton = document.getElementById("confirmationButton");

    if (!modal || !title || !message || !confirmButton) {
        return;
    }

    modal.addEventListener("show.bs.modal", function (event) {

        const trigger = event.relatedTarget;

        title.textContent =
            trigger?.dataset.confirmTitle || "Confirm action";

        message.textContent =
            trigger?.dataset.confirmMessage ||
            "Are you sure you want to continue?";

        confirmButton.textContent =
            trigger?.dataset.confirmButton || "Confirm";

    });

    // Preview only: dismiss the modal without changing any data.
    confirmButton.addEventListener("click", function () {

        const modalInstance = bootstrap.Modal.getInstance(modal);

        if (modalInstance) {
            modalInstance.hide();
        }

    });

});

/* =========================================
   ADMIN COMPLAINT FILTERING — DATABASE AJAX
   ========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("adminComplaintFilters");
    const applyButton = document.getElementById("adminApplyFilters");
    const resetButton = document.getElementById("adminResetFilters");
    const message = document.getElementById("adminFilterMessage");
    const tableBody = document.getElementById("adminComplaintTableBody");
    const pagination = document.getElementById("adminComplaintPagination");

    // Only initialize on the actual admin complaint page.
    if (!form || !applyButton || !resetButton ||
        !message || !tableBody || !pagination) {
        return;
    }

    const endpoint = form.dataset.endpoint;
    const originalButtonContent = applyButton.innerHTML;
    let activeRequest = null;

    // Create table cells safely using textContent.
    function addCell(row, value, className = "") {
        const cell = document.createElement("td");

        cell.textContent = value ?? "";
        cell.className = className;

        row.appendChild(cell);

        return cell;
    }

    // Display matching database records.
    function renderComplaints(complaints) {

        const fragment = document.createDocumentFragment();

        if (complaints.length === 0) {

            const row = document.createElement("tr");
            const cell = addCell(
                row,
                "No complaints match your search.",
                "text-center text-muted py-4"
            );

            cell.colSpan = 9;

            fragment.appendChild(row);

        } else {

            complaints.forEach(function (complaint) {

                const row = document.createElement("tr");

                addCell(row, "#" + complaint.Complaint_ID);

                // Complaint title and location.
                const titleCell = addCell(
                    row,
                    complaint.Complaint_title
                );

                const location = document.createElement("div");
                location.className = "small text-muted";
                location.textContent =
                    complaint.Complaint_location_detail ?? "";

                titleCell.appendChild(location);

                // Student name and matric number.
                const studentCell = addCell(
                    row,
                    complaint.User_full_name
                );

                const matric = document.createElement("div");
                matric.className = "small text-muted";
                matric.textContent = complaint.User_matric_no ?? "";

                studentCell.appendChild(matric);

                addCell(row, complaint.Kolej_name);
                addCell(row, complaint.Category_name);
                addCell(row, complaint.Priority_level);
                addCell(row, complaint.Status_name);

                addCell(
                    row,
                    complaint.Complaint_submitted_at,
                    "small"
                );

                // Working complaint details link.
                const actionCell = document.createElement("td");
                const viewLink = document.createElement("a");

                viewLink.className = "btn btn-outline-primary btn-sm";
                viewLink.textContent = "View";

                viewLink.href =
                    "complaint_details.php?id=" +
                    encodeURIComponent(complaint.Complaint_ID);

                actionCell.appendChild(viewLink);
                row.appendChild(actionCell);

                fragment.appendChild(row);

            });
        }

        tableBody.replaceChildren(fragment);
    }

    // Rebuild pagination using the current filters.
    function renderPagination(info, params) {

        pagination.replaceChildren();

        if (info.pages <= 1) {
            return;
        }

        const nav = document.createElement("nav");
        nav.className = "mt-3";
        nav.setAttribute("aria-label", "Complaint pages");

        const list = document.createElement("ul");
        list.className =
            "pagination pagination-sm justify-content-center";

        for (let i = 1; i <= info.pages; i++) {

            const item = document.createElement("li");
            item.className = "page-item";

            const link = document.createElement("a");
            link.className = "page-link";
            link.textContent = i;

            const pageParams = new URLSearchParams(params);
            pageParams.set("page", i);

            link.href = "?" + pageParams.toString();

            if (i === info.page) {
                item.classList.add("active");
                link.setAttribute("aria-current", "page");
            }

            item.appendChild(link);
            list.appendChild(item);
        }

        nav.appendChild(list);
        pagination.appendChild(nav);
    }

    // Retrieve matching complaints from the PHP endpoint.
    async function loadComplaints(params, updateUrl = true) {

        // Cancel an older request to prevent outdated results.
        if (activeRequest) {
            activeRequest.abort();
        }

        const controller = new AbortController();
        activeRequest = controller;

        message.textContent = "Loading complaints...";
        message.classList.remove("text-danger");
        message.classList.add("text-muted");

        applyButton.disabled = true;
        applyButton.classList.add("btn-loading");

        applyButton.innerHTML = `
            <span class="spinner-border spinner-border-sm"
                  aria-hidden="true"></span>
            Searching...
        `;

        tableBody.setAttribute("aria-busy", "true");

        try {

            const response = await fetch(
                endpoint + "?" + params.toString(),
                {
                    method: "GET",
                    credentials: "same-origin",
                    cache: "no-store",
                    signal: controller.signal,
                    headers: {
                        "Accept": "application/json"
                    }
                }
            );

            if (response.status === 401) {
                throw new Error(
                    "Your session has expired. Please log in again."
                );
            }

            if (response.status === 403) {
                throw new Error("Access denied.");
            }

            if (!response.ok) {
                throw new Error(
                    "Unable to load complaints. Please try again."
                );
            }

            const data = await response.json();

            if (!data.success ||
                !Array.isArray(data.complaints) ||
                !data.pagination) {

                throw new Error("Invalid server response.");
            }

            // Ignore responses from superseded requests.
            if (activeRequest !== controller) {
                return;
            }

            renderComplaints(data.complaints);

            params.set("page", data.pagination.page);

            renderPagination(data.pagination, params);

            message.textContent = data.count + " result(s)";

            // Keep the browser URL consistent with displayed results.
            if (updateUrl) {

                const url = new URL(window.location.href);
                url.search = params.toString();

                window.history.pushState({}, "", url);
            }

        } catch (error) {

            if (error.name === "AbortError" ||
                activeRequest !== controller) {
                return;
            }

            message.textContent =
                error.message + " Displayed results were not refreshed.";

            message.classList.remove("text-muted");
            message.classList.add("text-danger");

        } finally {

            if (activeRequest === controller) {

                applyButton.disabled = false;
                applyButton.classList.remove("btn-loading");
                applyButton.innerHTML = originalButtonContent;

                tableBody.removeAttribute("aria-busy");

                activeRequest = null;
            }
        }
    }

    // Collect selected search and filter values.
    function getFilterParams() {

        const params = new URLSearchParams(new FormData(form));

        params.set("page", "1");

        return params;
    }

    // Intercept normal form submission.
    form.addEventListener("submit", function (event) {

        event.preventDefault();

        loadComplaints(getFilterParams());
    });

    // Reset all filters without reloading the page.
    resetButton.addEventListener("click", function (event) {

        event.preventDefault();

        form.querySelectorAll("input[type='search']")
            .forEach(input => input.value = "");

        form.querySelectorAll("select")
            .forEach(select => select.value = "");

        loadComplaints(getFilterParams());
    });

    // Handle both existing and dynamically generated page links.
    pagination.addEventListener("click", function (event) {

        const link = event.target.closest("a.page-link");

        if (!link || event.ctrlKey || event.metaKey ||
            event.shiftKey || event.altKey) {
            return;
        }

        event.preventDefault();

        const url = new URL(link.href);

        loadComplaints(url.searchParams);
    });

    // Restore filters when using browser Back or Forward.
    window.addEventListener("popstate", function () {

        const params = new URLSearchParams(window.location.search);

        const status = form.elements.namedItem("status");

        // Status names from dashboard links require PHP normalization.
        if (params.get("status") &&
            !Array.from(status.options).some(
                option => option.value === params.get("status")
            )) {

            window.location.reload();
            return;
        }

        ["q", "status", "category", "kolej", "priority"]
            .forEach(function (name) {

                const field = form.elements.namedItem(name);

                if (field) {
                    field.value = params.get(name) ?? "";
                }
            });

        loadComplaints(params, false);
    });

});