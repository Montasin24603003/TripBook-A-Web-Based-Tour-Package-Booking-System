// TripBook AJAX & JSON Operations (XMLHttpRequest + JSON.parse)
(function () {
    "use strict";

    function escapeHtml(str) {
        return String(str == null ? "" : str)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");
    }

    function capitalize(str) {
        if (!str) return "";
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    function showStatus(containerId, ok, text) {
        var box = document.getElementById(containerId);
        if (!box) return;
        box.innerHTML = '<p class="' + (ok ? "success-message" : "error-message") + '">' + escapeHtml(text) + "</p>";
    }

    // ==================== 1. USERS AJAX (Search, Create, Delete) ====================
    var userSearchInput = document.getElementById("userSearchInput");
    var userRoleFilter = document.getElementById("userRoleFilter");
    var usersTableBody = document.getElementById("usersTableBody");

    function renderUsers(rows) {
        if (!usersTableBody) return;
        if (!rows.length) {
            usersTableBody.innerHTML = '<tr><td colspan="7">No users found.</td></tr>';
            return;
        }
        usersTableBody.innerHTML = rows.map(function (u) {
            return (
                "<tr>" +
                "<td>" + escapeHtml(u.id) + "</td>" +
                "<td>" + escapeHtml(u.full_name) + "</td>" +
                "<td>" + escapeHtml(u.email) + "</td>" +
                "<td>" + escapeHtml(u.phone) + "</td>" +
                "<td>" + escapeHtml(capitalize(u.role)) + "</td>" +
                '<td><span class="badge badge-' + escapeHtml(u.status) + '">' + escapeHtml(capitalize(u.status)) + "</span></td>" +
                '<td class="action-cell">' +
                '<a class="btn-sm btn-edit" href="index.php?page=users&edit_id=' + encodeURIComponent(u.id) + '">Edit</a> ' +
                '<button type="button" class="btn-sm btn-delete ajax-delete-user" data-id="' + escapeHtml(u.id) + '">Delete</button>' +
                "</td>" +
                "</tr>"
            );
        }).join("");
    }

    function fetchUsersAjax() {
        if (!usersTableBody) return;
        var q = userSearchInput ? userSearchInput.value.trim() : "";
        var role = userRoleFilter ? userRoleFilter.value : "";

        var xhr = new XMLHttpRequest();
        xhr.open("GET", "api/users.php?search=" + encodeURIComponent(q) + "&role=" + encodeURIComponent(role), true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                var res = JSON.parse(xhr.responseText);
                if (res.ok) {
                    renderUsers(res.data);
                }
            }
        };
        xhr.send();
    }

    if (userSearchInput) {
        userSearchInput.addEventListener("input", fetchUsersAjax);
    }
    if (userRoleFilter) {
        userRoleFilter.addEventListener("change", fetchUsersAjax);
    }

    // Add User via AJAX without page reload
    var ajaxAddUserBtn = document.getElementById("ajaxAddUserBtn");
    if (ajaxAddUserBtn) {
        ajaxAddUserBtn.addEventListener("click", function () {
            var form = document.getElementById("createUserForm");
            if (!form) return;
            var formData = new FormData(form);
            formData.set("action", "create");

            var xhr = new XMLHttpRequest();
            xhr.open("POST", "api/users.php", true);
            xhr.onload = function () {
                var res = JSON.parse(xhr.responseText);
                if (xhr.status === 200 && res.ok) {
                    showStatus("userAjaxStatus", true, res.message);
                    form.reset();
                    fetchUsersAjax();
                } else {
                    showStatus("userAjaxStatus", false, res.error || "Failed to add user.");
                }
            };
            xhr.send(formData);
        });
    }

    // Delete User via AJAX (event delegation)
    if (usersTableBody) {
        usersTableBody.addEventListener("click", function (e) {
            var btn = e.target.closest(".ajax-delete-user");
            if (!btn) return;
            var id = btn.getAttribute("data-id");
            if (!confirm("Delete User #" + id + "?")) return;

            var formData = new FormData();
            formData.append("action", "delete");
            formData.append("id", id);

            var xhr = new XMLHttpRequest();
            xhr.open("POST", "api/users.php", true);
            xhr.onload = function () {
                var res = JSON.parse(xhr.responseText);
                if (xhr.status === 200 && res.ok) {
                    showStatus("userAjaxStatus", true, res.message);
                    fetchUsersAjax();
                } else {
                    showStatus("userAjaxStatus", false, res.error || "Failed to delete user.");
                }
            };
            xhr.send(formData);
        });
    }

    // ==================== 2. BOOKINGS AJAX (Search, Filter, Delete) ====================
    var bookingSearchInput = document.getElementById("bookingSearchInput");
    var bookingTypeFilter = document.getElementById("bookingTypeFilter");
    var bookingStatusFilter = document.getElementById("bookingStatusFilter");
    var bookingsTableBody = document.getElementById("bookingsTableBody");

    function renderBookings(rows) {
        if (!bookingsTableBody) return;
        if (!rows.length) {
            bookingsTableBody.innerHTML = '<tr><td colspan="8">No bookings found.</td></tr>';
            return;
        }
        bookingsTableBody.innerHTML = rows.map(function (b) {
            return (
                "<tr>" +
                "<td><strong>" + escapeHtml(b.booking_code) + "</strong></td>" +
                "<td>" + escapeHtml(b.customer_name) + "<br><small>" + escapeHtml(b.customer_email) + "</small></td>" +
                "<td>" + escapeHtml(capitalize(b.travel_type)) + "</td>" +
                "<td>" + escapeHtml(b.route_destination) + "</td>" +
                "<td>" + escapeHtml(b.travel_date) + "</td>" +
                "<td>" + Number(b.fare).toFixed(2) + "</td>" +
                '<td><span class="badge badge-' + escapeHtml(b.status) + '">' + escapeHtml(capitalize(b.status)) + "</span></td>" +
                '<td class="action-cell">' +
                '<a class="btn-sm btn-edit" href="index.php?page=bookings&edit_id=' + encodeURIComponent(b.id) + '">Edit</a> ' +
                '<button type="button" class="btn-sm btn-delete ajax-delete-booking" data-id="' + escapeHtml(b.id) + '">Delete</button>' +
                "</td>" +
                "</tr>"
            );
        }).join("");
    }

    function fetchBookingsAjax() {
        if (!bookingsTableBody) return;
        var q = bookingSearchInput ? bookingSearchInput.value.trim() : "";
        var t = bookingTypeFilter ? bookingTypeFilter.value : "";
        var s = bookingStatusFilter ? bookingStatusFilter.value : "";

        var xhr = new XMLHttpRequest();
        xhr.open(
            "GET",
            "api/bookings.php?search=" + encodeURIComponent(q) +
            "&travel_type=" + encodeURIComponent(t) +
            "&status=" + encodeURIComponent(s),
            true
        );
        xhr.onload = function () {
            if (xhr.status === 200) {
                var res = JSON.parse(xhr.responseText);
                if (res.ok) {
                    renderBookings(res.data);
                }
            }
        };
        xhr.send();
    }

    if (bookingSearchInput) bookingSearchInput.addEventListener("input", fetchBookingsAjax);
    if (bookingTypeFilter) bookingTypeFilter.addEventListener("change", fetchBookingsAjax);
    if (bookingStatusFilter) bookingStatusFilter.addEventListener("change", fetchBookingsAjax);

    if (bookingsTableBody) {
        bookingsTableBody.addEventListener("click", function (e) {
            var btn = e.target.closest(".ajax-delete-booking");
            if (!btn) return;
            var id = btn.getAttribute("data-id");
            if (!confirm("Delete this booking?")) return;

            var formData = new FormData();
            formData.append("action", "delete");
            formData.append("id", id);

            var xhr = new XMLHttpRequest();
            xhr.open("POST", "api/bookings.php", true);
            xhr.onload = function () {
                var res = JSON.parse(xhr.responseText);
                if (xhr.status === 200 && res.ok) {
                    showStatus("bookingAjaxStatus", true, res.message);
                    fetchBookingsAjax();
                } else {
                    showStatus("bookingAjaxStatus", false, res.error || "Failed to delete booking.");
                }
            };
            xhr.send(formData);
        });
    }

    // ==================== 3. REPORTS AJAX (JSON) ====================
    var ajaxReportBtn = document.getElementById("ajaxReportBtn");
    var reportAjaxContainer = document.getElementById("reportAjaxContainer");

    if (ajaxReportBtn && reportAjaxContainer) {
        ajaxReportBtn.addEventListener("click", function () {
            var type = document.getElementById("reporttype").value;
            var start = document.getElementById("startdate").value;
            var end = document.getElementById("enddate").value;

            var xhr = new XMLHttpRequest();
            xhr.open(
                "GET",
                "api/reports.php?reporttype=" + encodeURIComponent(type) +
                "&startdate=" + encodeURIComponent(start) +
                "&enddate=" + encodeURIComponent(end),
                true
            );
            xhr.onload = function () {
                if (xhr.status !== 200) return;
                var res = JSON.parse(xhr.responseText);
                if (!res.ok) return;

                var html = "<h3>AJAX JSON Report (" + escapeHtml(capitalize(res.reporttype)) + ")</h3><div class='table-container'><table>";
                if (res.reporttype === "user") {
                    html += "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr>";
                    res.rows.forEach(function (r) {
                        html += "<tr><td>" + escapeHtml(r.id) + "</td><td>" + escapeHtml(r.full_name) + "</td><td>" + escapeHtml(r.email) + "</td><td>" + escapeHtml(capitalize(r.role)) + "</td><td>" + escapeHtml(capitalize(r.status)) + "</td></tr>";
                    });
                } else if (res.reporttype === "travel") {
                    html += "<tr><th>Code</th><th>Service</th><th>Type</th><th>Route</th><th>Price</th><th>Seats</th></tr>";
                    res.rows.forEach(function (r) {
                        html += "<tr><td>" + escapeHtml(r.service_code) + "</td><td>" + escapeHtml(r.service_name) + "</td><td>" + escapeHtml(capitalize(r.travel_type)) + "</td><td>" + escapeHtml(r.route) + "</td><td>" + Number(r.price).toFixed(2) + "</td><td>" + escapeHtml(r.seats_available) + "</td></tr>";
                    });
                } else {
                    html += "<tr><th>Code</th><th>Customer</th><th>Type</th><th>Route</th><th>Date</th><th>Fare</th><th>Status</th></tr>";
                    if (!res.rows.length) {
                        html += "<tr><td colspan='7'>No bookings in selected date range.</td></tr>";
                    } else {
                        res.rows.forEach(function (r) {
                            html += "<tr><td>" + escapeHtml(r.booking_code) + "</td><td>" + escapeHtml(r.customer_name) + "</td><td>" + escapeHtml(capitalize(r.travel_type)) + "</td><td>" + escapeHtml(r.route_destination) + "</td><td>" + escapeHtml(r.travel_date) + "</td><td>" + Number(r.fare).toFixed(2) + "</td><td>" + escapeHtml(capitalize(r.status)) + "</td></tr>";
                        });
                    }
                }
                html += "</table></div>";
                reportAjaxContainer.innerHTML = html;
            };
            xhr.send();
        });
    }
})();
