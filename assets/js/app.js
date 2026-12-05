// KolejSOS shared JavaScript

/* =========================================
   SHARED SIDEBAR
   ========================================= */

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

    try {
        collapsed =
            localStorage.getItem("kolejsos-sidebar-collapsed") === "true";
    } catch (error) {
        // Storage may be unavailable.
    }

    let open = false;

    function updateHeight() {

        if (header) {
            body.style.setProperty(
                "--portal-header-height",
                header.getBoundingClientRect().height + "px"
            );
        }

    }

    function render() {

        body.classList.toggle(
            "sidebar-collapsed",
            !mobile.matches && collapsed
        );

        body.classList.toggle(
            "sidebar-open",
            mobile.matches && open
        );

        sidebar.inert = mobile.matches && !open;

        const expanded = mobile.matches ? open : !collapsed;

        toggle.setAttribute(
            "aria-expanded",
            String(expanded)
        );

        toggle.setAttribute(
            "aria-label",
            expanded ? "Collapse sidebar" : "Expand sidebar"
        );

        updateHeight();

    }

    function closeMobile() {

        open = false;

        render();

        toggle.focus();

    }

    toggle.addEventListener("click", function () {

        if (mobile.matches) {

            open = !open;

        } else {

            collapsed = !collapsed;

            try {

                localStorage.setItem(
                    "kolejsos-sidebar-collapsed",
                    String(collapsed)
                );

            } catch (error) {
                // Continue without persistence.
            }

        }

        render();

    });

    backdrop.addEventListener("click", closeMobile);

    document.addEventListener("keydown", function (event) {

        if (
            event.key === "Escape" &&
            mobile.matches &&
            open
        ) {
            closeMobile();
        }

    });

    mobile.addEventListener("change", function () {

        open = false;

        render();

    });

    window.addEventListener("resize", updateHeight);

    if (
        header &&
        typeof ResizeObserver !== "undefined"
    ) {

        new ResizeObserver(updateHeight).observe(header);

    }

    body.classList.add("sidebar-ready");

    toggle.hidden = false;

    render();

});


/* =========================================
   REUSABLE CONFIRMATION MODAL
   ========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const modal =
        document.getElementById("confirmationModal");

    const title =
        document.getElementById("confirmationTitle");

    const message =
        document.getElementById("confirmationMessage");

    const confirmButton =
        document.getElementById("confirmationButton");

    if (!modal || !title || !message || !confirmButton) {
        return;
    }

    modal.addEventListener("show.bs.modal", function (event) {

        const trigger = event.relatedTarget;

        title.textContent =
            trigger?.dataset.confirmTitle ||
            "Confirm action";

        message.textContent =
            trigger?.dataset.confirmMessage ||
            "Are you sure you want to continue?";

        confirmButton.textContent =
            trigger?.dataset.confirmButton ||
            "Confirm";

    });

    // Dismiss the reusable modal without changing any data.
    confirmButton.addEventListener("click", function () {

        const modalInstance =
            bootstrap.Modal.getInstance(modal);

        if (modalInstance) {

            modalInstance.hide();

        }

    });

});


/* =========================================
   ADMIN COMPLAINT FILTERING — DATABASE AJAX
   ========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const form =
        document.getElementById("adminComplaintFilters");

    const applyButton =
        document.getElementById("adminApplyFilters");

    const resetButton =
        document.getElementById("adminResetFilters");

    const message =
        document.getElementById("adminFilterMessage");

    const tableBody =
        document.getElementById("adminComplaintTableBody");

    const pagination =
        document.getElementById("adminComplaintPagination");

    // Only initialize on the actual admin complaint page.
    if (
        !form ||
        !applyButton ||
        !resetButton ||
        !message ||
        !tableBody ||
        !pagination
    ) {
        return;
    }

    const endpoint = form.dataset.endpoint;

    const originalButtonContent = applyButton.innerHTML;

    let activeRequest = null;


    /* -----------------------------------------
       CREATE TABLE CELLS SAFELY
       ----------------------------------------- */

    function addCell(row, value, className = "") {

        const cell = document.createElement("td");

        cell.textContent = value ?? "";

        cell.className = className;

        row.appendChild(cell);

        return cell;

    }


    /* -----------------------------------------
       DISPLAY MATCHING DATABASE RECORDS
       ----------------------------------------- */

    function addBadge(row, value, kind) {
        const cell = addCell(row, "");
        const badge = document.createElement("span");
        const allowed = kind === "status"
            ? {"Pending":"pending", "In Progress":"in-progress", "Resolved":"resolved", "Withdrawn":"withdrawn"}
            : {"Low":"low", "Medium":"medium", "High":"high"};
        badge.className = "admin-badge";
        if (Object.prototype.hasOwnProperty.call(allowed, value)) {
            badge.classList.add(kind + "-" + allowed[value]);
        }
        badge.textContent = value ?? "";
        cell.appendChild(badge);
    }

    // Format database wall-clock timestamps without browser timezone conversion.
    function formatAdminDate(value) {
        if (!value) return "-";
        const match = /^(\d{4})-(\d{2})-(\d{2}) (\d{2}):(\d{2}):\d{2}$/.exec(value);
        if (!match) return value;
        const [, year, month, day, hour, minute] = match;
        const h = Number(hour);
        return `${day}/${month}/${year} ${String(h % 12 || 12).padStart(2, "0")}:${minute} ${h < 12 ? "AM" : "PM"}`;
    }

    function renderComplaints(complaints) {

        const fragment = document.createDocumentFragment();

        // Display an empty state when no records match.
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

                // Complaint ID.
                addCell(
                    row,
                    "#" + complaint.Complaint_ID
                );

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

                matric.textContent =
                    complaint.User_matric_no ?? "";

                studentCell.appendChild(matric);

                // College.
                addCell(
                    row,
                    complaint.Kolej_name
                );

                // Category.
                addCell(
                    row,
                    complaint.Category_name
                );

                // Priority.
                addBadge(row, complaint.Priority_level, "priority");

                // Status.
                addBadge(row, complaint.Status_name, "status");

                // Submission date.
                addCell(
                    row,
                    formatAdminDate(complaint.Complaint_submitted_at),
                    "small"
                );

                // Working complaint details link.
                const actionCell =
                    document.createElement("td");

                const viewLink =
                    document.createElement("a");

                viewLink.className =
                    "btn btn-outline-primary btn-sm";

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


    /* -----------------------------------------
       REBUILD PAGINATION
       ----------------------------------------- */

    function renderPagination(info, params) {

        pagination.replaceChildren();

        // Pagination is unnecessary for one page.
        if (info.pages <= 1) {
            return;
        }

        const nav = document.createElement("nav");

        nav.className = "mt-3";

        nav.setAttribute(
            "aria-label",
            "Complaint pages"
        );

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

            // Highlight the current page.
            if (i === info.page) {

                item.classList.add("active");

                link.setAttribute(
                    "aria-current",
                    "page"
                );

            }

            item.appendChild(link);

            list.appendChild(item);

        }

        nav.appendChild(list);

        pagination.appendChild(nav);

    }


    /* -----------------------------------------
       FETCH MATCHING COMPLAINTS FROM PHP
       ----------------------------------------- */

    async function loadComplaints(params, updateUrl = true) {

        // Cancel an older request to prevent outdated results.
        if (activeRequest) {

            activeRequest.abort();

        }

        const controller = new AbortController();

        activeRequest = controller;

        // Display the loading state.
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

            // Send the current filters to the PHP endpoint.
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

            // Handle expired authentication sessions.
            if (response.status === 401) {

                throw new Error(
                    "Your session has expired. Please log in again."
                );

            }

            // Handle unauthorized access.
            if (response.status === 403) {

                throw new Error("Access denied.");

            }

            // Handle other unsuccessful requests.
            if (!response.ok) {

                throw new Error(
                    "Unable to load complaints. Please try again."
                );

            }

            const data = await response.json();

            // Validate the server response.
            if (
                !data.success ||
                !Array.isArray(data.complaints) ||
                !data.pagination
            ) {

                throw new Error("Invalid server response.");

            }

            // Ignore responses from superseded requests.
            if (activeRequest !== controller) {
                return;
            }

            // Update the complaint table.
            renderComplaints(data.complaints);

            // Update pagination.
            params.set("page", data.pagination.page);

            renderPagination(data.pagination, params);

            // Update the result counter.
            message.textContent =
                data.count + " result(s)";

            // Keep the browser URL consistent with displayed results.
            if (updateUrl) {

                const url = new URL(window.location.href);

                url.search = params.toString();

                window.history.pushState({}, "", url);

            }

        } catch (error) {

            // Ignore intentionally cancelled requests.
            if (
                error.name === "AbortError" ||
                activeRequest !== controller
            ) {
                return;
            }

            // Preserve existing records when a request fails.
            message.textContent =
                error.message +
                " Displayed results were not refreshed.";

            message.classList.remove("text-muted");

            message.classList.add("text-danger");

        } finally {

            // Restore the interface after the active request.
            if (activeRequest === controller) {

                applyButton.disabled = false;

                applyButton.classList.remove("btn-loading");

                applyButton.innerHTML =
                    originalButtonContent;

                tableBody.removeAttribute("aria-busy");

                activeRequest = null;

            }

        }

    }


    /* -----------------------------------------
       COLLECT SEARCH AND FILTER VALUES
       ----------------------------------------- */

    function getFilterParams() {

        const params = new URLSearchParams(
            new FormData(form)
        );

        // New searches always begin on page 1.
        params.set("page", "1");

        return params;

    }


    /* -----------------------------------------
       HANDLE SEARCH FORM SUBMISSION
       ----------------------------------------- */

    form.addEventListener("submit", function (event) {

        event.preventDefault();

        loadComplaints(getFilterParams());

    });


    /* -----------------------------------------
       RESET ALL FILTERS
       ----------------------------------------- */

    resetButton.addEventListener("click", function (event) {

        event.preventDefault();

        form.querySelectorAll("input[type='search']")
            .forEach(input => input.value = "");

        form.querySelectorAll("select")
            .forEach(select => select.value = "");

        loadComplaints(getFilterParams());

    });


    /* -----------------------------------------
       HANDLE PAGINATION LINKS
       ----------------------------------------- */

    pagination.addEventListener("click", function (event) {

        const link = event.target.closest("a.page-link");

        if (
            !link ||
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        event.preventDefault();

        const url = new URL(link.href);

        loadComplaints(url.searchParams);

    });


    /* -----------------------------------------
       HANDLE BROWSER BACK AND FORWARD
       ----------------------------------------- */

    window.addEventListener("popstate", function () {

        const params = new URLSearchParams(
            window.location.search
        );

        const status = form.elements.namedItem("status");

        // Status names from dashboard links require PHP normalization.
        if (
            params.get("status") &&
            !Array.from(status.options).some(
                option => option.value === params.get("status")
            )
        ) {

            window.location.reload();

            return;

        }

        // Restore the filter values from the browser URL.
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