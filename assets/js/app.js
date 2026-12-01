// KolejSOS shared JavaScript

document.addEventListener("DOMContentLoaded", function () {

    console.log("KolejSOS JavaScript loaded successfully.");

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

        console.log("Checking filter elements:");

        console.log("Apply button:", applyButton);
        console.log("Reset button:", resetButton);
        console.log("Table body:", tableBody);
        console.log("Message:", message);
        console.log("Search:", search);
        console.log("Status:", status);
        console.log("Category:", category);
        console.log("College:", college);
        console.log("Priority:", priority);

        return;
    }

    console.log("All filter elements found.");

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